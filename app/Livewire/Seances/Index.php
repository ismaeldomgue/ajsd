<?php

namespace App\Livewire\Seances;

use App\Models\Seance;
use App\Models\User;
use Illuminate\Support\Carbon;
use Illuminate\Support\Collection;
use Livewire\Component;

class Index extends Component
{
    public Collection $seances;
    public Collection $users;

    public $lieu = '';
    public $user_id = '';
    public $ordre = "Prière,\nsituation sanitaire,\nrappel derniere seance,\ncotisations diverses,\ndivers";

    public function mount(): void
    {
        $this->seances = Seance::all();
        $this->users = User::all();
    }


    public function register()
    {
        $validated = $this->validate([
            'lieu' => ['required', 'string', 'max:255'],
            'ordre' => ['required', 'string'],
            'user_id' => ['required'],
        ]);

        // vérifie que c'est dimanche
        if ($this->dimanche()) {
            $this->addError('jour', 'Cette action est autorisée uniquement le 1er ou 3e dimanche du mois.');
            return;
        }

        // vérifie qu'aucune autre seance n'est activée ou crée ce jour
        if(Seance::where('statut', true)->count()) {
            $this->addError('statut', 'Une séance est déjà ouverte. Merci de la fermée et de réessayer.');
        }

        $seance = Seance::create($validated);
        session()->flash('success', 'Création de la seance du '. $seance->created_at .' effectuée avec succès !');
        $this->redirect(route('seances.index', absolute: false), navigate: true);
    }


    // vérifie si la journée en cours est le premeier ou troisieme dimanche du mois.
    protected function dimanche()
    {
        $today = Carbon::today();

        // Étape 1 : Vérifier si c’est un dimanche
        if (!$today->isSunday()) {
            return false;
        }

        // Étape 2 : Trouver tous les dimanches du mois
        $sundays = collect();

        $firstDay = $today->copy()->startOfMonth();
        $lastDay = $today->copy()->endOfMonth();

        for ($date = $firstDay->copy(); $date->lte($lastDay); $date->addDay()) {
            if ($date->isSunday()) {
                $sundays->push($date->copy());
            }
        }

        // Étape 3 : Vérifier si aujourd’hui est le 1er ou 3e dimanche
        $isAllowed = $today->equalTo($sundays->get(0)) || $today->equalTo($sundays->get(2));

        if (!$isAllowed) {
            return false;
        }

        return  true;

    }
    public function render()
    {
        return view('livewire.seances.index');
    }
}
