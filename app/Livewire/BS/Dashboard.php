<?php

namespace App\Livewire\BS;

use App\Models\Compte;
use App\Models\histories;
use App\Models\Operation;
use App\Models\Pret;
use App\Models\Seance;
use App\Models\User;
use Livewire\Component;

class Dashboard extends Component
{
    public function render()
    {
        // ── Séances (colonnes des tableaux croisés) ──
        $seances = Seance::orderBy('date_seance')->get();

        // ── Compte interne AJSD — à exclure des tableaux membres ──
        $compteAjsd = Compte::where('lib', 'like', '%AJSD%')
            ->whereHas('type', fn($q) => $q->where('name', 'BS'))
            ->first();

        $compteAjsdId = $compteAjsd?->id;

        // ── Membres ayant un compte BS (hors compte interne AJSD) ──
        $users = User::with(['comptes' => fn($q) => $q
            ->whereHas('type', fn($q2) => $q2->where('name', 'BS'))
            ->when($compteAjsdId, fn($q2) => $q2->where('id', '!=', $compteAjsdId))
        ])
            ->orderBy('name')
            ->get()
            ->filter(fn($u) => $u->comptes->isNotEmpty());

        // compte_id → user_id (membres uniquement)
        $compteIdToUserId = [];
        foreach ($users as $user) {
            foreach ($user->comptes as $compte) {
                $compteIdToUserId[$compte->id] = $user->id;
            }
        }

        // ── Pivot cotisations : $cotisationsPivot[$userId][$seanceId] = montant ──
        $operationBSC = Operation::where('ope', 'BS-C')->first();
        $cotisationsPivot = [];
        $cotisationsTotauxSeance = [];

        if ($operationBSC && count($compteIdToUserId)) {
            $cotisationsRaw = histories::where('operation_id', $operationBSC->id)
                ->whereIn('compte_id', array_keys($compteIdToUserId))
                ->selectRaw('seance_id, compte_id, SUM(montant) as total')
                ->groupBy('seance_id', 'compte_id')
                ->get();

            foreach ($cotisationsRaw as $row) {
                $userId = $compteIdToUserId[$row->compte_id] ?? null;
                if ($userId) {
                    $cotisationsPivot[$userId][$row->seance_id] = (float)$row->total;
                    $cotisationsTotauxSeance[$row->seance_id] =
                        ($cotisationsTotauxSeance[$row->seance_id] ?? 0) + (float)$row->total;
                }
            }
        }

        // ── Pivot prêts : $pretsPivot[$userId][$seanceId] = montant octroyé ──
        $pretsPivot = [];
        $pretsTotauxSeance = [];

        $pretsRaw = Pret::selectRaw('user_id, seance_id, SUM(montant) as total')
            ->whereNull('pret_origine_id') // A retirer si apres analyse, il faille tenir comte des renouvelements
            ->groupBy('user_id', 'seance_id')
            ->get();

        foreach ($pretsRaw as $row) {
            $pretsPivot[$row->user_id][$row->seance_id] = (float)$row->total;
            $pretsTotauxSeance[$row->seance_id] =
                ($pretsTotauxSeance[$row->seance_id] ?? 0) + (float)$row->total;
        }

        // ── KPIs ──
        $totalCotisations = $operationBSC && count($compteIdToUserId)
            ? histories::where('operation_id', $operationBSC->id)
                ->whereIn('compte_id', array_keys($compteIdToUserId))
                ->sum('montant')
            : 0;

        $totalSoldePretsEnCours = Pret::whereIn('statut', ['en_cours', 'en_retard'])->sum('solde_restant');
        $totalInteretPrets = Pret::sum('interets');
        $nbPretsEnRetard = Pret::where('statut', 'en_retard')->count();

        // ── Données graphe : cotisations par membre (pour camembert) ──
        $chartCotiLabels = [];
        $chartCotiData = [];
        foreach ($users as $user) {
            $total = array_sum($cotisationsPivot[$user->id] ?? []);
            if ($total > 0) {
                $chartCotiLabels[] = $user->name;
                $chartCotiData[] = $total;
            }
        }

        // ── Données graphe : statuts des prêts ──
        $statutsPrets = [
            'En cours' => Pret::where('statut', 'en_cours')->count(),
            'En retard' => Pret::where('statut', 'en_retard')->count(),
            'Soldé' => Pret::where('statut', 'solde')->count(),
        ];

        return view('livewire.BS.dashboard', compact(
            'seances', 'users',
            'cotisationsPivot', 'cotisationsTotauxSeance',
            'pretsPivot', 'pretsTotauxSeance',
            'compteAjsd', 'totalCotisations', 'totalSoldePretsEnCours',
            'nbPretsEnRetard',
            'chartCotiLabels', 'chartCotiData', 'statutsPrets',
            'totalInteretPrets'
        ));
    }
}
