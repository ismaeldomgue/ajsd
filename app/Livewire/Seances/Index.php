<?php

namespace App\Livewire\Seances;

use App\Models\Seance;
use App\Models\User;
use App\Rules\DimancheSeance;
use Illuminate\Support\Carbon;
use Illuminate\Support\Collection;
use Illuminate\Validation\Rule;
use Livewire\Component;

class Index extends Component
{
    public Collection $seances;
    public Collection $users;

    public $lieu = '';
    public $user_id = '';
    public $date_seance = '';
    public $statut = 1;
    public $ordre = "Prière,\nsituation des membres,\nrappel derniere seance,\ncotisations diverses,\ndivers";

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
            'user_id' => ['nullable', 'integer', 'exists:users,id'],
            'date_seance' => ['required', 'date', 'after_or_equal:today',
                Rule::unique('seances', 'date_seance'),
                new DimancheSeance()],
        ]);


        // Vérifie s'il existe une séance à la même date
        if (Seance::where('date_seance', $this->date_seance)->exists()) {
            $this->addError('statut', 'Il existe une séance à la même date. Veuillez renseigner une autre date.');
            return; // Arrête l'exécution de la méthode si une séance est déjà à la même date
        }

        $seance = Seance::create($validated);
        $this->resetFields();
        $this->dispatch('close-modal');
        session()->flash('success', 'Création de la seance du ' . $seance->date_seance . ' effectuée avec succès !');
        $this->redirect(route('seances.index', absolute: false), navigate: true);
    }

    public function resetFields()
    {
        $this->reset(['lieu', 'user_id', 'date_seance', 'ordre', 'statut']);
    }

    public function updateSeance(Seance $seance): void
    {
        //dd($seance);
        $validated = $this->validate([
            'lieu' => ['required', 'string', 'max:255'],
            'ordre' => ['required', 'string'],
            'statut' => ['boolean',
                // Vérifie s'il existe une séance activée (en excluant la séance actuelle)
                Rule::unique('seances', 'statut')->where(function ($query) use ($seance) {
                    return $query->where('statut', true)->where('id', '!=', $seance->id);
                })
            ],
            'user_id' => ['nullable', 'integer', 'exists:users,id'],
            'date_seance' => ['required', 'date',
                // Vérifie s'il existe une séance à la même date (en excluant la séance actuelle)
                Rule::unique('seances', 'date_seance')->ignore($seance->id),
                new DimancheSeance()],
        ]);

        $seance->update($validated);
        $this->resetFields();
        $this->dispatch('close-modal-update');
        if ($seance->statut) {
            session()->flash('success', 'Ouverture de la seance du ' . Carbon::parse($seance->date_seance)->format('d-m-Y') . ' effectuée avec succès !');
        } else {
            session()->flash('success', 'Fermeture de la seance du ' . Carbon::parse($seance->date_seance)->format('d-m-Y') . ' effectuée avec succès !');
        }
        $this->redirect(route('seances.index', absolute: false), navigate: true);
    }

    public function editSeance(Seance $seance): void
    {
        $this->resetErrorBag();
        $this->resetValidation();
        $this->resetFields();
        $this->fill($seance->toArray());
        $this->statut = $seance->statut;
        $this->date_seance = Carbon::parse($seance->date_seance)->format('Y-m-d');
    }

    public function render()
    {
        return view('livewire.seances.index');
    }

    protected function validationAttributes(): array
    {
        return [
            'date_seance' => 'date de la séance',
            'user_id' => 'membre accueillant',
            'lieu' => 'lieu',
            'ordre' => 'ordre du jour',
        ];
    }

    protected function messages(): array
    {
        return [
            'lieu.required' => 'Le lieu est obligatoire.',
            'ordre.required' => 'L’ordre du jour est obligatoire.',
            'date_seance.required' => 'La date est obligatoire.',
            'date_seance.after_or_equal' => 'La date doit être aujourd’hui ou dans le futur.',
            'date_seance.unique' => 'Une séance existe déjà à cette date.',
            'user_id.exists' => 'Le membre sélectionné est invalide.',
            'statut.unique' => 'Il ne peut y avoir qu’une seule séance active à la fois.',
        ];
    }
}
