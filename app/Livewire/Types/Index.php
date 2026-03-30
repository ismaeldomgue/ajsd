<?php

namespace App\Livewire\Types;

use App\Models\Type;
use Illuminate\Database\Eloquent\Collection;
use Livewire\Attributes\Title;
use Livewire\Component;

class Index extends Component
{

    public Collection $types;
    public string $name = '';
    public string $lib = '';

    /**
     * Initialise la liste des types/rubriques en les triant par nom.
     */
    public function mount()
    {
        $this->types = Type::Orderby('name', 'asc')->get();
    }

    /**
     * Retourne la vue associée au composant avec le titre défini.
     */
    #[Title('Liste des rubriques')]
    public function render()
    {
        return view('livewire.types.index');
    }

    /**
     * Valide et enregistre un nouveau type/rubrique, réinitialise les champs,
     * ferme le modal et affiche un message de succès avant de rediriger.
     */
    public function register(): void
    {
        $validated = $this->validate([
            'name' => ['required', 'string', 'max:2'],
            'lib' => ['required', 'string', 'max:255'],
        ]);

        $type = Type::create($validated);
        $this->reset(['name', 'lib']);
        // Fermer le modal côté client
        $this->dispatch('close-modal');
        session()->flash('success', 'Création de la rubrique ' . $type->name . ' effectuée avec succès !');
        $this->redirect(route('types.index', absolute: false), navigate: true);
    }

    /**
     * Valide et met à jour le libellé d'un type/rubrique existant,
     * réinitialise le champ, ferme le modal et affiche un message de succès avant de rediriger.
     */
    public function updateType(Type $type): void
    {
        $validated = $this->validate([
            'lib' => ['required', 'string', 'max:255'],
        ]);
        $type->update($validated);

        $this->reset('lib');
        // Fermer le modal côté client
        $this->dispatch('close-modal-update');
        session()->flash('success', 'Mise à jour de la rubrique ' . $type->name . ' effectuée avec succès !');
        $this->redirect(route('types.index', absolute: false), navigate: true);
    }
}
