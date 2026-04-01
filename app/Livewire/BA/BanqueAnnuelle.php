<?php

namespace App\Livewire\BA;

use App\Models\Compte;
use App\Models\histories;
use App\Models\Operation;
use App\Models\Seance;
use App\Models\User;
use Illuminate\Support\Carbon;
use Illuminate\Support\Collection;
use Illuminate\Support\Str;
use Livewire\Component;

class BanqueAnnuelle extends Component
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
        return view('livewire.BA.banque-annuelle');
    }

    public function enregistrerCotisations(): void
    {
        if (!$this->seance) {
            session()->flash('danger', 'Aucune séance ouverte.');
            return;
        }

        $this->validate([
            'montants.*' => ['nullable', 'numeric'],
        ]);

        $enregistres = 0;
        $totalNet = 0;

        foreach ($this->montants as $userId => $montant) {
            $montant = (float)$montant;
            if ($montant === 0.0) continue;

            $compteMembre = $this->getComptBA((int)$userId);
            if (!$compteMembre) continue;

            $pie = 'BA-' . $userId . '-' . Carbon::now()->format('Ymd') . '-' . strtoupper(Str::random(6));

            histories::create([
                'seance_id'    => $this->seance->id,
                'compte_id'    => $compteMembre->id,
                'operation_id' => $this->getOperationId('BA-C'),
                'montant'      => $montant,
                'lib'          => ($montant > 0 ? 'Cotisation BA ' : 'Retrait BA ')
                    . $userId . ' ' . Carbon::now()->format('d/m/Y'),
                'pie'          => $pie,
            ]);

            $compteMembre->increment('sde', $montant);
            $compteMembre->increment('coti', $montant);

            $totalNet += $montant;
            $enregistres++;
        }

        if ($totalNet !== 0.0) {
            $compteAjsd = $this->getCompteAjsd();

            if ($compteAjsd) {
                $pieAjsd = 'BA-AJSD-' . Carbon::now()->format('Ymd') . '-' . strtoupper(Str::random(6));

                histories::create([
                    'seance_id'    => $this->seance->id,
                    'compte_id'    => $compteAjsd->id,
                    'operation_id' => $this->getOperationId('BA-C'),
                    'montant'      => $totalNet,
                    'lib'          => 'Cumul cotisations BA séance ' . Carbon::now()->format('d/m/Y'),
                    'pie'          => $pieAjsd,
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
        $this->redirect(route('banque-annuelle.cotisations', absolute: false), navigate: false);
    }

    protected function getComptBA(int $userId): ?Compte
    {
        return Compte::where('user_id', $userId)
            ->whereHas('type', fn($q) => $q->where('name', 'BA'))
            ->first();
    }

    private function getOperationId(string $ope): int
    {
        return Operation::where('ope', $ope)->firstOrFail()->id;
    }

    protected function getCompteAjsd(): ?Compte
    {
        return Compte::where('lib', 'like', '%AJSD%')
            ->whereHas('type', fn($q) => $q->where('name', 'BA'))
            ->first();
    }
}