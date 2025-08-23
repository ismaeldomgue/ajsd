<?php

namespace App\Livewire\users;

use App\Models\User;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;
use Livewire\Component;

class UsersEdit extends Component
{
    public User $user;
    public Collection $users;

    public string $name = '';
    public string $telephone = '';
    public string $sexe = '';
    public string $cni = '';
    public ?string $parrain = null;

    public function mount(User $user): void
    {
        $this->user = $user;
        $this->fill($user);
        $this->users = User::all()->except($this->user->toArray());
    }

    public function register(): void
    {
        $validated = $this->validate([
            'name' => ['required', 'string', 'max:255'],
            'parrain' => ['max:255'],
            'telephone' => ['required', 'string', 'max:9',
                Rule::unique('users', 'telephone')->ignore($this->user->id)],
            'cni' => ['required', 'string', 'max:11',
                Rule::unique('users', 'cni')->ignore($this->user->id)],
            'sexe' => ['required', 'string']
        ]);

        $this->user->update($validated);

        session()->flash('success', 'Mise à jour effectuée avec succès !');
        $this->redirect(route('users.index', absolute: false), navigate: true);
    }
    public function render()
    {
        return view('livewire.users.users-edit');
    }
}
