<?php

namespace App\Livewire\BS;

use App\Models\Compte;
use App\Models\Configuration;
use App\Models\histories;
use App\Models\Operation;
use App\Models\Pret;
use App\Models\Seance;
use App\Models\User;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Support\Carbon;
use Illuminate\Support\Str;
use Livewire\Attributes\Title;
use Livewire\Component;

class Prets extends Component
{
    // ── Données générales ──
    public ?Seance $seance = null;
    public Collection $users;
    public Collection $prets;
    public float $tauxConfig = 10;
    public float $plafondEligibilite = 50000;

    // ── Formulaire octroi ──
    public ?int $user_id = null;
    public string $montant = '';
    public string $date_octroi = '';
    public string $date_echeance = '';
    public string $garanties = '';
    public string $observations = '';

    // ── Formulaire modification prêt ──
    public ?int $edit_pret_id = null;
    public string $edit_montant = '';
    public string $edit_date_octroi = '';
    public string $edit_date_echeance = '';
    public string $edit_garanties = '';
    public string $edit_observations = '';
    public float $edit_interetsPreview = 0;
    public float $edit_montantDuPreview = 0;

    // ── Formulaire remboursement / avance ──
    public ?int $pret_id_action = null;
    public string $montant_action = '';
    public string $type_action = 'BS-AV'; // BS-AV ou BS-R

    // ── Computed côté formulaire ──
    public float $interetsPreview = 0;
    public float $montantDuPreview = 0;
    public ?string $eligibiliteMsg = null;
    public bool $eligible = false;
    public ?string $nomMembre = null;

    // ── Dérogation ──
    public bool $derogationPossible = false;
    public bool $derogation = false;
    public string $motif_derogation = '';

    public function mount(): void
    {
        $this->seance = Seance::where('statut', true)->first();
        $this->users = User::orderBy('name')->with('comptes.type')->get();
        $this->tauxConfig = (float)Configuration::get('bs_taux_interet', 5);
        $this->date_octroi = (!$this->seance) ? Carbon::today()->format('Y-m-d') : Carbon::parse($this->seance->date_seance)->format('Y-m-d');
        $this->date_echeance = $this->prochainDimancheValide(Carbon::parse($this->date_octroi)->addMonth())->format('Y-m-d');
        $this->plafondEligibilite = (float)Configuration::get('plafond_eligibilite', 50000);
        $this->chargerPrets();
    }

    /**
     * Retourne le 1er ou 3ème dimanche du mois survenant à partir de $from.
     * 1er dimanche  : jour du mois compris entre 1 et 7.
     * 3ème dimanche : jour du mois compris entre 15 et 21.
     */
    protected function prochainDimancheValide(Carbon $from): Carbon
    {
        $date = $from->copy();

        if ($date->dayOfWeek !== Carbon::SUNDAY) {
            $date->next(Carbon::SUNDAY);
        }

        while (!($date->day <= 7 || ($date->day >= 15 && $date->day <= 21))) {
            $date->addWeek();
        }

        return $date;
    }

    protected function chargerPrets(): void
    {
        $this->prets = Pret::with(['user', 'seance'])
            ->orderByDesc('date_octroi')
            ->get()
            ->each(function (Pret $p) {
                // Marquer en retard automatiquement
                if (in_array($p->statut, ['en_cours']) && $p->date_echeance->isPast()) {
                    $p->update(['statut' => 'en_retard']);
                    $p->statut = 'en_retard';
                }
            });
    }

    // ── Recalcul preview quand user_id ou montant change ──

    #[Title('Prêts Banque Scolaire')]
    public function render()
    {
        return view('livewire.BS.prets');
    }

    public function updatedUserId(): void
    {
        $this->calculerPreview();
    }

    protected function calculerPreview(): void
    {
        $this->interetsPreview = 0;
        $this->montantDuPreview = 0;
        $this->eligibiliteMsg = null;
        $this->eligible = false;
        $this->derogationPossible = false;

        if (!$this->seance) {
            $this->eligibiliteMsg = 'Aucune séance ouverte.';
            return;
        }

        if (!$this->user_id || !$this->montant) return;

        $montant = (float)$this->montant;
        if ($montant <= 0) return;

        $user = User::with('comptes')->find($this->user_id);
        if (!$user) return;

        // ── 1. Calcul intérêts et montant dû ──
        $this->interetsPreview = round($montant * $this->tauxConfig / 100, 2);
        $this->montantDuPreview = $montant + $this->interetsPreview;

        // ── 2. Vérification éligibilité membre (dérogeable) ──
        $avoirsMembre = $user->comptes->sum('sde') + $this->plafondEligibilite;
        if ($avoirsMembre < $montant) {
            $this->eligibiliteMsg = 'Avoirs insuffisants : '
                . number_format($avoirsMembre, 0, ',', ' ')
                . ' FCFA (min requis : ' . number_format($montant, 0, ',', ' ') . ' FCFA)';
            $this->derogationPossible = true;
            // La dérogation déjà saisie est préservée
            return;
        }

        // Le membre est éligible sur les avoirs : on efface toute dérogation en cours
        $this->derogation = false;
        $this->motif_derogation = '';

        // ── 3. Vérification solde compte AJSD (non dérogeable) ──
        $compteAjsd = $this->getCompteAjsd();
        if (!$compteAjsd || $compteAjsd->sde < $montant) {
            $this->eligibiliteMsg = 'Solde AJSD insuffisant : '
                . number_format($compteAjsd?->sde ?? 0, 0, ',', ' ')
                . ' FCFA disponibles.';
            return;
        }

        // ── 4. Vérifier prêt en retard (non dérogeable) ──
        $pretEnRetard = Pret::where('user_id', $this->user_id)
            ->where('statut', 'en_retard')
            ->first();

        if ($pretEnRetard) {
            $this->eligibiliteMsg = 'Ce membre a déjà un prêt en retard (solde restant : '
                . number_format($pretEnRetard->solde_restant, 0, ',', ' ') . ' FCFA).';
            return;
        }

        $this->eligible = true;
        $this->eligibiliteMsg = 'Membre éligible ✓';
    }

    // ────────────────────────────────────────────
    // ACTION : Octroyer un prêt
    // ────────────────────────────────────────────

    protected function getCompteAjsd(): ?Compte
    {
        return Compte::where('lib', 'like', '%AJSD%')
            ->whereHas('type', fn($q) => $q->where('name', 'BS'))
            ->first();
    }

    public function updatedDateOctroi(): void
    {
        if ($this->date_octroi) {
            $this->date_echeance = $this->prochainDimancheValide(
                Carbon::parse($this->date_octroi)->addMonth()
            )->format('Y-m-d');
        }
    }

    public function updatedMontant(): void
    {
        $this->calculerPreview();
    }

    public function updatedEditMontant(): void
    {
        $this->recalculerEdit();
    }

    // ────────────────────────────────────────────
    // ACTION : Avance ou Remboursement
    // ────────────────────────────────────────────

    protected function recalculerEdit(): void
    {
        $montant = (float)$this->edit_montant;
        if ($montant > 0) {
            $this->edit_interetsPreview = round($montant * $this->tauxConfig / 100, 2);
            $this->edit_montantDuPreview = $montant + $this->edit_interetsPreview;
        } else {
            $this->edit_interetsPreview = 0;
            $this->edit_montantDuPreview = 0;
        }
    }

    // ────────────────────────────────────────────
    // ACTION : Renouveler un prêt échu
    // ────────────────────────────────────────────

    public function octroyer(): void
    {
        if (!$this->seance) {
            session()->flash('danger', 'Aucune séance ouverte.');
            return;
        }

        $rules = [
            'user_id' => ['required', 'integer', 'exists:users,id'],
            'montant' => ['required', 'numeric', 'min:1'],
            'date_octroi' => ['required', 'date'],
            'date_echeance' => ['required', 'date', 'after:date_octroi'],
            'garanties' => ['nullable', 'string', 'max:500'],
            'observations' => ['nullable', 'string', 'max:500'],
        ];
        if ($this->derogation) {
            $rules['motif_derogation'] = ['required', 'string', 'min:5', 'max:500'];
        }
        $this->validate($rules);

        // ── Re-vérification serveur (sécurité) ──
        if ($this->derogation) {
            // Contrôles non dérogeables uniquement : AJSD + prêt en retard
            $compteAjsdCheck = $this->getCompteAjsd();
            if (!$compteAjsdCheck || $compteAjsdCheck->sde < (float)$this->montant) {
                $this->addError('user_id', 'Solde AJSD insuffisant, dérogation impossible.');
                return;
            }
            if (Pret::where('user_id', $this->user_id)->where('statut', 'en_retard')->exists()) {
                $this->addError('user_id', 'Prêt en retard existant, dérogation impossible.');
                return;
            }
        } else {
            $this->calculerPreview();
            if (!$this->eligible) {
                $this->addError('user_id', $this->eligibiliteMsg);
                return;
            }
        }

        $montant = (float)$this->montant;
        $interets = round($montant * $this->tauxConfig / 100, 2);
        $montantDu = $montant + $interets;

        $compteMembre = $this->getComptBS((int)$this->user_id);
        $compteAjsd = $this->getCompteAjsd();
        $pie = 'BS-V-' . $this->user_id . '-' . Carbon::now()->format('Ymd') . '-' . strtoupper(Str::random(6));

        // ── 1. Créer le prêt ──
        $pret = Pret::create([
            'user_id' => $this->user_id,
            'seance_id' => $this->seance->id,
            'compte_id' => $compteMembre->id,
            'montant' => $montant,
            'interets' => $interets,
            'montant_du' => $montantDu,
            'montant_rembourse' => 0,
            'solde_restant' => $montantDu,
            'taux' => $this->tauxConfig,
            'date_octroi' => $this->date_octroi,
            'date_echeance' => $this->date_echeance,
            'garanties' => $this->garanties,
            'observations' => $this->observations,
            'statut' => 'en_cours',
            'derogation' => $this->derogation,
            'motif_derogation' => $this->derogation ? $this->motif_derogation : null,
        ]);

        // ── 2. Mouvement histories membre (BS-V : vendu/prêté) ──
        histories::create([
            'seance_id' => $this->seance->id,
            'compte_id' => $compteMembre->id,
            'operation_id' => $this->getOperationId('BS-V'),
            'montant' => $montant,
            'lib' => 'Prêt BS octroyé — échéance ' . Carbon::parse($this->date_echeance)->format('d/m/Y'),
            'pie' => $pie,
            'pret_id' => $pret->id,
        ]);

        // ── 3. Débiter le compte AJSD ──
        histories::create([
            'seance_id' => $this->seance->id,
            'compte_id' => $compteAjsd->id,
            'operation_id' => $this->getOperationId('BS-V'),
            'montant' => -$montant, // débit
            'lib' => 'Prêt BS octroyé à membre #' . $this->user_id,
            'pie' => $pie,
            'pret_id' => $pret->id,
        ]);

        $compteMembre->decrement('sde', $montantDu);
        $compteAjsd->decrement('sde', $montant);

        $this->resetFormOctroi();
        $this->dispatch('close-modal');
        session()->flash('success', 'Prêt de ' . number_format($montant, 0, ',', ' ') . ' FCFA octroyé avec succès.');
        $this->chargerPrets();
        $this->redirect(route('prets-bs.index', absolute: false), navigate: false);
    }

    // ── Helpers ──

    protected function getComptBS(int $userId): ?Compte
    {
        return Compte::where('user_id', $userId)
            ->whereHas('type', fn($q) => $q->where('name', 'BS'))
            ->first();
    }

    private function getOperationId(string $ope): int
    {
        return Operation::where('ope', $ope)->firstOrFail()->id;
    }

    protected function resetFormOctroi(): void
    {
        $this->reset(['user_id', 'montant', 'date_echeance', 'garanties', 'observations',
            'derogation', 'motif_derogation']);
        $this->derogationPossible = false;
        $this->interetsPreview = $this->montantDuPreview = 0;
        $this->eligibiliteMsg = null;
        $this->eligible = false;
        $this->date_octroi = (!$this->seance) ? Carbon::today()->format('Y-m-d') : Carbon::parse($this->seance->date_seance)->format('Y-m-d');
    }

    public function enregistrerMouvement(): void
    {
        if (!$this->seance) {
            session()->flash('danger', 'Aucune séance ouverte.');
            return;
        }

        $this->validate([
            'pret_id_action' => ['required', 'integer', 'exists:prets,id'],
            'montant_action' => ['required', 'numeric', 'min:1'],
            'type_action' => ['required', 'in:BS-AV,BS-R'],
        ]);

        $pret = Pret::findOrFail($this->pret_id_action);
        $montant = (float)$this->montant_action;

        if ($montant > $pret->solde_restant) {
            $this->addError('montant_action', 'Le montant dépasse le solde restant ('
                . number_format($pret->solde_restant, 0, ',', ' ') . ' FCFA).');
            return;
        }

        $pie = 'BS-' . $this->type_action . '-' . $pret->user_id . '-'
            . Carbon::now()->format('Ymd') . '-' . strtoupper(Str::random(6));

        $nouveauRembourse = $pret->montant_rembourse + $montant;
        $nouveauSolde = $pret->solde_restant - $montant;
        $newStatut = $nouveauSolde <= 0 ? 'solde' : $pret->statut;

        // ── Mouvement histories membre ──
        histories::create([
            'seance_id' => $this->seance->id,
            'compte_id' => $pret->compte_id,
            'operation_id' => $this->getOperationId($this->type_action),
            'montant' => -$montant, // remboursement = débit compte membre
            'lib' => ($nouveauSolde > 0 ? 'Avance' : 'Remboursement')
                . ' prêt BS — reste ' . number_format($nouveauSolde, 0, ',', ' ') . ' FCFA',
            'pie' => $pie,
            'pret_id' => $pret->id,
        ]);
        $compteMembre = $this->getComptBS((int)$pret->user_id);
        $compteMembre->increment('sde', $montant);

        // ── Créditer le compte AJSD ──
        $compteAjsd = $this->getCompteAjsd();
        histories::create([
            'seance_id' => $this->seance->id,
            'compte_id' => $compteAjsd->id,
            'operation_id' => $this->getOperationId($this->type_action),
            'montant' => $montant,
            'lib' => ($nouveauSolde > 0 ? 'Avance' : 'Remboursement')
                . ' prêt BS membre #' . $pret->user_id,
            'pie' => $pie,
            'pret_id' => $pret->id,
        ]);
        $compteAjsd->increment('sde', $montant);

        // ── Mettre à jour le prêt ──
        $pret->update([
            'montant_rembourse' => $nouveauRembourse,
            'solde_restant' => $nouveauSolde,
            'statut' => $newStatut,
        ]);

        $this->resetFormAction();
        $this->dispatch('close-modal-action');
        session()->flash('success', ($nouveauSolde > 0 ? 'Avance' : 'Remboursement')
            . ' de ' . number_format($montant, 0, ',', ' ') . ' FCFA enregistré.');
        $this->chargerPrets();
        $this->redirect(route('prets-bs.index', absolute: false), navigate: false);
    }

    protected function resetFormAction(): void
    {
        $this->reset(['pret_id_action', 'montant_action', 'type_action']);
    }

    public function renouveler(Pret $pret): void
    {
        if (!$this->seance) {
            session()->flash('danger', 'Aucune séance ouverte.');
            return;
        }

        if ($pret->statut !== 'en_retard') {
            session()->flash('warning', 'Seul un prêt en retard peut être renouvelé.');
            return;
        }

        // Le solde restant devient le nouveau montant emprunté
        $nouveauMontant = $pret->solde_restant;
        $interets = round($nouveauMontant * $this->tauxConfig / 100, 2);
        $nouveauMontantDu = $nouveauMontant + $interets;

        // Clôturer l'ancien prêt
        $pret->update(['statut' => 'renouvele']);

        $pie = 'BS-RNV-' . $pret->user_id . '-' . Carbon::now()->format('Ymd') . '-' . strtoupper(Str::random(6));

        // Créer le nouveau prêt
        $nouveauPret = Pret::create([
            'user_id' => $pret->user_id,
            'seance_id' => $this->seance->id,
            'compte_id' => $pret->compte_id,
            'pret_origine_id' => $pret->id,
            'montant' => $nouveauMontant,
            'interets' => $interets,
            'montant_du' => $nouveauMontantDu,
            'montant_rembourse' => 0,
            'solde_restant' => $nouveauMontantDu,
            'taux' => $this->tauxConfig,
            'date_octroi' => Carbon::parse($this->seance->date_seance)->format('Y-m-d'),
            'date_echeance' => $this->prochainDimancheValide(Carbon::parse($this->seance->date_seance)->addMonth())->format('Y-m-d'),
            'observations' => 'Renouvellement du prêt #' . $pret->id,
            'statut' => 'en_cours',
        ]);

        histories::create([
            'seance_id' => $this->seance->id,
            'compte_id' => $pret->compte_id,
            'operation_id' => $this->getOperationId('BS-V'),
            'montant' => $nouveauMontant,
            'lib' => 'Renouvellement prêt BS #' . $pret->id,
            'pie' => $pie,
            'pret_id' => $nouveauPret->id,
        ]);
        $compteMembre = $this->getComptBS((int)$pret->user_id);
        $compteMembre->update([
            'sde' => $compteMembre->sde + $pret->solde_restant - $nouveauMontantDu,
        ]);

        session()->flash('success', 'Prêt renouvelé avec succès (nouveau montant dû : '
            . number_format($nouveauMontantDu, 0, ',', ' ') . ' FCFA).');
        $this->chargerPrets();
        $this->redirect(route('prets-bs.index', absolute: false), navigate: false);
    }

    public function preparerAction(int $pretId, string $type): void
    {
        $this->pret_id_action = $pretId;
        $this->type_action = $type;
        $this->montant_action = '';
        $this->nomMembre = $this->getNomMembre(Pret::find($pretId));
        $this->resetErrorBag();
    }

    // ────────────────────────────────────────────
    // ACTION : Modifier un prêt (sans versement)
    // ────────────────────────────────────────────

    private function getNomMembre(Pret $pret): string
    {
        $user = User::where('id', $pret->user_id)->first();
        return Str::afterLast($user->name, ' ');
    }

    public function preparerModification(Pret $pret): void
    {
        if ($pret->montant_rembourse > 0) {
            session()->flash('danger', 'Ce prêt ne peut plus être modifié : un versement a déjà été enregistré.');
            return;
        }
        $this->edit_pret_id = $pret->id;
        $this->edit_montant = (string)(float)$pret->montant;
        $this->edit_date_octroi = $pret->date_octroi->format('Y-m-d');
        $this->edit_date_echeance = $pret->date_echeance->format('Y-m-d');
        $this->edit_garanties = $pret->garanties ?? '';
        $this->edit_observations = $pret->observations ?? '';
        $this->nomMembre = $this->getNomMembre($pret);
        $this->recalculerEdit();
        $this->resetErrorBag();
    }

    public function modifierPret(): void
    {
        if (!$this->edit_pret_id) return;

        $pret = Pret::findOrFail($this->edit_pret_id);

        if ($pret->montant_rembourse > 0) {
            $this->addError('edit_montant', 'Un versement a déjà été effectué, modification impossible.');
            return;
        }

        $this->validate([
            'edit_montant' => ['required', 'numeric', 'min:1'],
            'edit_date_octroi' => ['required', 'date'],
            'edit_date_echeance' => ['required', 'date', 'after:edit_date_octroi'],
            'edit_garanties' => ['nullable', 'string', 'max:500'],
            'edit_observations' => ['nullable', 'string', 'max:500'],
        ]);

        $ancienMontant = (float)$pret->montant;
        $anciensInterets = (float)$pret->interets;
        $ancienMontantDu = (float)$pret->montant_du;

        $nouveauMontant = (float)$this->edit_montant;
        $nouveauxInterets = round($nouveauMontant * $this->tauxConfig / 100, 2);
        $nouveauMontantDu = $nouveauMontant + $nouveauxInterets;

        // Vérifier le solde AJSD (on lui rend l'ancien montant avant de débiter le nouveau)
        $compteAjsd = $this->getCompteAjsd();
        $soldeDisponible = ($compteAjsd->sde ?? 0) + $ancienMontant;
        if ($soldeDisponible < $nouveauMontant) {
            $this->addError('edit_montant', 'Solde AJSD insuffisant : '
                . number_format($soldeDisponible, 0, ',', ' ') . ' FCFA disponibles.');
            return;
        }

        $compteMembre = $this->getComptBS((int)$pret->user_id);

        // ── Annulation des impacts d'origine ──
        $compteMembre->increment('sde', $ancienMontantDu);
        $compteAjsd->increment('sde', $ancienMontant);

        // ── Application des nouveaux impacts ──
        $compteMembre->decrement('sde', $nouveauMontantDu);
        $compteAjsd->decrement('sde', $nouveauMontant);

        // ── Mise à jour des lignes histories d'octroi ──
        histories::where('pret_id', $pret->id)
            ->where('compte_id', $compteMembre->id)
            ->update([
                'montant' => $nouveauMontant,
                'lib' => 'Prêt BS octroyé — échéance '
                    . Carbon::parse($this->edit_date_echeance)->format('d/m/Y'),
            ]);

        histories::where('pret_id', $pret->id)
            ->where('compte_id', $compteAjsd->id)
            ->update(['montant' => -$nouveauMontant]);

        // ── Mise à jour du prêt ──
        $pret->update([
            'montant' => $nouveauMontant,
            'interets' => $nouveauxInterets,
            'montant_du' => $nouveauMontantDu,
            'solde_restant' => $nouveauMontantDu,
            'taux' => $this->tauxConfig,
            'date_octroi' => $this->edit_date_octroi,
            'date_echeance' => $this->edit_date_echeance,
            'garanties' => $this->edit_garanties,
            'observations' => $this->edit_observations,
        ]);

        $this->resetFormEdit();
        $this->dispatch('close-modal-edit');
        session()->flash('success', 'Prêt #' . $pret->id . ' modifié avec succès.');
        $this->redirect(route('prets-bs.index', absolute: false), navigate: false);
    }

    protected function resetFormEdit(): void
    {
        $this->reset([
            'edit_pret_id', 'edit_montant', 'edit_date_octroi',
            'edit_date_echeance', 'edit_garanties', 'edit_observations',
        ]);
        $this->edit_interetsPreview = 0;
        $this->edit_montantDuPreview = 0;
    }

    // ────────────────────────────────────────────
    // ACTION : Supprimer un prêt (sans versement)
    // ────────────────────────────────────────────

    public function supprimerPret(Pret $pret): void
    {
        if ($pret->statut !== 'en_cours' || $pret->montant_rembourse > 0 || $pret->pret_origine_id !== null) {
            session()->flash('danger', 'Ce prêt ne peut pas être supprimé.');
            return;
        }

        $ancienMontant = (float)$pret->montant;
        $anciensInterets = (float)$pret->interets;
        $ancienMontantDu = (float)$pret->montant_du;

        $compteMembre = $this->getComptBS((int)$pret->user_id);
        $compteAjsd = $this->getCompteAjsd();

        // ── Annulation des impacts comptables ──
        $compteMembre->increment('sde', $ancienMontantDu);
        $compteAjsd->increment('sde', $ancienMontant);

        // ── Suppression des lignes histories liées ──
        $pret->histories()->delete();

        // ── Suppression du prêt (soft delete) ──
        $pret->delete();

        session()->flash('success', 'Prêt #' . $pret->id . ' supprimé avec succès.');
        $this->redirect(route('prets-bs.index', absolute: false), navigate: false);
    }
}
