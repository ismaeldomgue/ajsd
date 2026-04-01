<?php

namespace App\Livewire\BA;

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

        // ── Compte interne AJSD BA — à exclure des tableaux membres ──
        $compteAjsd = Compte::where('lib', 'like', '%AJSD%')
            ->whereHas('type', fn($q) => $q->where('name', 'BA'))
            ->first();

        $compteAjsdId = $compteAjsd?->id;

        // ── Membres ayant un compte BA (hors compte interne AJSD) ──
        $users = User::with(['comptes' => fn($q) => $q
                ->whereHas('type', fn($q2) => $q2->where('name', 'BA'))
                ->when($compteAjsdId, fn($q2) => $q2->where('id', '!=', $compteAjsdId))
            ])
            ->orderBy('name')
            ->get()
            ->filter(fn($u) => $u->comptes->isNotEmpty());

        $compteIdToUserId = [];
        foreach ($users as $user) {
            foreach ($user->comptes as $compte) {
                $compteIdToUserId[$compte->id] = $user->id;
            }
        }

        // IDs des comptes BA (pour filtrer les prêts)
        $baCompteIds = Compte::whereHas('type', fn($q) => $q->where('name', 'BA'))->pluck('id');

        // ── Pivot cotisations ──
        $operationBAC = Operation::where('ope', 'BA-C')->first();
        $cotisationsPivot        = [];
        $cotisationsTotauxSeance = [];

        if ($operationBAC && count($compteIdToUserId)) {
            $cotisationsRaw = histories::where('operation_id', $operationBAC->id)
                ->whereIn('compte_id', array_keys($compteIdToUserId))
                ->selectRaw('seance_id, compte_id, SUM(montant) as total')
                ->groupBy('seance_id', 'compte_id')
                ->get();

            foreach ($cotisationsRaw as $row) {
                $userId = $compteIdToUserId[$row->compte_id] ?? null;
                if ($userId) {
                    $cotisationsPivot[$userId][$row->seance_id] = (float) $row->total;
                    $cotisationsTotauxSeance[$row->seance_id] =
                        ($cotisationsTotauxSeance[$row->seance_id] ?? 0) + (float) $row->total;
                }
            }
        }

        // ── Pivot prêts ──
        $pretsPivot        = [];
        $pretsTotauxSeance = [];

        $pretsRaw = Pret::whereIn('compte_id', $baCompteIds)
            ->whereNull('pret_origine_id')
            ->selectRaw('user_id, seance_id, SUM(montant) as total')
            ->groupBy('user_id', 'seance_id')
            ->get();

        foreach ($pretsRaw as $row) {
            $pretsPivot[$row->user_id][$row->seance_id] = (float) $row->total;
            $pretsTotauxSeance[$row->seance_id] =
                ($pretsTotauxSeance[$row->seance_id] ?? 0) + (float) $row->total;
        }

        // ── KPIs ──
        $totalCotisations = $operationBAC && count($compteIdToUserId)
            ? histories::where('operation_id', $operationBAC->id)
                ->whereIn('compte_id', array_keys($compteIdToUserId))
                ->sum('montant')
            : 0;

        $totalSoldePretsEnCours = Pret::whereIn('compte_id', $baCompteIds)
            ->whereIn('statut', ['en_cours', 'en_retard'])->sum('solde_restant');
        $nbPretsEnRetard        = Pret::whereIn('compte_id', $baCompteIds)
            ->where('statut', 'en_retard')->count();
        $totalInteretPrets      = Pret::whereIn('compte_id', $baCompteIds)->sum('interets');
        $nbDerogations          = Pret::whereIn('compte_id', $baCompteIds)->where('derogation', true)->count();
        $nbMembres              = $users->count();

        // ── Données graphe : cotisations par membre ──
        $chartCotiLabels = [];
        $chartCotiData   = [];
        foreach ($users as $user) {
            $total = array_sum($cotisationsPivot[$user->id] ?? []);
            if ($total > 0) {
                $chartCotiLabels[] = $user->name;
                $chartCotiData[]   = $total;
            }
        }

        // ── Données graphe : statuts des prêts ──
        $statutsPrets = [
            'En cours'  => Pret::whereIn('compte_id', $baCompteIds)->where('statut', 'en_cours')->count(),
            'En retard' => Pret::whereIn('compte_id', $baCompteIds)->where('statut', 'en_retard')->count(),
            'Soldé'     => Pret::whereIn('compte_id', $baCompteIds)->where('statut', 'solde')->count(),
        ];

        return view('livewire.BA.dashboard', compact(
            'seances', 'users',
            'cotisationsPivot', 'cotisationsTotauxSeance',
            'pretsPivot', 'pretsTotauxSeance',
            'compteAjsd', 'totalCotisations', 'totalSoldePretsEnCours',
            'nbPretsEnRetard', 'nbDerogations', 'nbMembres',
            'chartCotiLabels', 'chartCotiData', 'statutsPrets',
            'totalInteretPrets'
        ));
    }
}