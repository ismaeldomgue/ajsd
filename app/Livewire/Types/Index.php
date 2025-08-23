<?php

namespace App\Livewire\Types;

use App\Models\Type;
use Illuminate\Database\Eloquent\Collection;
use Livewire\Attributes\Title;
use Livewire\Component;
use Livewire\Livewire;

class Index extends Component
{

    public Collection $types;
    public string $name = '';
    public string $lib = '';

    public function mount()
    {
        $this->types = Type::Orderby('name', 'asc')->get();
    }

    #[Title('Liste des rubriques')]
    public function render()
    {
        return view('livewire.types.index');
    }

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
        session()->flash('success', 'Création de la rubrique '. $type->name .' effectuée avec succès !');
        $this->redirect(route('types.index', absolute: false), navigate: true);
    }

    public function updateType(Type $type): void
    {
        $validated = $this->validate([
            'lib' => ['required', 'string', 'max:255'],
        ]);
        $type->update($validated);

        $this->reset('lib');
        // Fermer le modal côté client
        $this->dispatch('close-modal-update');
        session()->flash('success', 'Mise à jour de la rubrique '. $type->name .' effectuée avec succès !');
        $this->redirect(route('types.index', absolute: false), navigate: true);
    }
}
