<?php

namespace App\Livewire\BS;

use App\Models\Compte;
use App\Models\histories;
use App\Models\Operation;
use App\Models\Seance;
use App\Models\User;
use Illuminate\Support\Carbon;
use Illuminate\Support\Collection;
use Illuminate\Support\Str;
use Livewire\Component;

class BanqueScolaire extends Component
{
    public ?Seance $seance = null;
    public Collection $users;
    public array $montants = [];

    public function mount(): void
    {
        $this->seance = Seance::where('statut', true)->first();
        $this->users = User::orderBy('name')
            ->with(['comptes.type'])
            ->get();
    }

    public function render()
    {
        return view('livewire.BS.banque-scolaire');
    }

    public function enregistrerCotisations(): void
    {
        if (!$this->seance) {
            session()->flash('danger', 'Aucune séance ouverte.');
            return;
        }

        $this->validate([
            'montants.*' => ['nullable', 'numeric'], // plus de min:0 → négatif autorisé
        ]);

        $enregistres = 0;
        $totalNet = 0; // cumul net à crediter au compte AJSD

        foreach ($this->montants as $userId => $montant) {
            $montant = (float)$montant;
            if ($montant === 0.0) continue;

            // ── Compte BS du membre ──
            $compteMembre = $this->getComptBS((int)$userId);
            if (!$compteMembre) continue;

            $pie = 'BS-' . $userId . '-' . Carbon::now()->format('Ymd') . '-' . strtoupper(Str::random(6));

            // ── Historique du membre ──
            histories::create([
                'seance_id' => $this->seance->id,
                'compte_id' => $compteMembre->id,
                'operation_id' => $this->getOperationId('BS-C'), // même opération pour cotis et retrait, le montant différencie
                'montant' => $montant, // stocké avec son signe
                'lib' => ($montant > 0 ? 'Cotisation BS ' : 'Retrait BS ')
                    . $userId . ' ' . Carbon::now()->format('d/m/Y'),
                'pie' => $pie,
            ]);

            // ── Mise à jour solde membre (increment accepte les négatifs) ──
            $compteMembre->increment('sde', $montant);
            $compteMembre->increment('coti', $montant);

            $totalNet += $montant;
            $enregistres++;
        }

        // ── Mise à jour du compte interne AJSD ──
        if ($totalNet !== 0.0) {
            $compteAjsd = $this->getCompteAjsd();

            if ($compteAjsd) {
                $pieAjsd = 'BS-AJSD-' . Carbon::now()->format('Ymd') . '-' . strtoupper(Str::random(6));

                histories::create([
                    'seance_id' => $this->seance->id,
                    'compte_id' => $compteAjsd->id,
                    'operation_id' => $this->getOperationId('BS-C'), // même opération pour cotis et retrait, le montant différencie
                    'montant' => $totalNet,
                    'lib' => 'Cumul cotisations BS séance ' . Carbon::now()->format('d/m/Y'),
                    'pie' => $pieAjsd,
                ]);

                $compteAjsd->increment('sde', $totalNet);
            }
        }

        session()->flash(
            $enregistres > 0 ? 'success' : 'warning',
            $enregistres > 0
                ? $enregistres . ' opération(s) enregistrée(s) avec succès ! (Total net : '
                . number_format($totalNet, 0, ',', ' ') . ' FCFA)'
                : 'Aucun montant saisi.'
        );

        $this->montants = [];
        $this->redirect(route('banque-scolaire.cotisations', absolute: false), navigate: false);
    }

    /**
     * Compte BS d'un membre (type name = 'BS').
     */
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

    /**
     * Compte interne AJSD : compte sans user_id (ou user_id de l'utilisateur AJSD)
     * dont le ncp commence par 'AJSD' ou dont le libellé correspond.
     * À adapter selon votre convention de nommage.
     */
    protected function getCompteAjsd(): ?Compte
    {
        return Compte::where('lib', 'like', '%AJSD%')
            ->whereHas('type', fn($q) => $q->where('name', 'BS'))
            ->first();
    }
}
