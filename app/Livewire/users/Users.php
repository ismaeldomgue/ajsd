<?php

namespace App\Livewire\users;

use App\Events\UserRegisteredEvent;
use App\Models\User;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;
use Livewire\Attributes\Title;
use Livewire\Component;


class Users extends Component
{
    const DEFAULT_PASSWORD = 'ajsd';
    public Collection $users;
    public Collection $parrains;

    public string $name = '';
    public string $telephone = '';
    public string $sexe = '';
    public string $cni = '';
    public ?string $parrain = null;

    public function mount(): void
    {
        $this->getUsers();
        $this->parrains = User::orderBy('name')->get();
    }

    protected function getUsers(): Collection
    {
        $this->users = User::orderBy('name')->get();

        if (session()->has('find_user_id')) {
            $users_id = session('find_user_id');
            $this->users = User::whereIn('id', $users_id)->orderBy('name')->get();
        }
        return $this->users;
    }

    #[Title('Liste des membres')]
    public function render()
    {
        return view('livewire.users.users');
    }

    public function register(): void
    {
        $validated = $this->validate([
            'name' => ['required', 'string', 'max:255'],
            'parrain' => ['max:255'],
            'telephone' => ['required', 'string', 'size:9', 'unique:users,telephone'],
            'cni' => ['required', 'string', 'max:11', 'unique:users,cni'],
            'sexe' => ['required', 'string'],
        ]);

        $validated['password'] = Hash::make(self::DEFAULT_PASSWORD);
        $user = User::create($validated);
        $this->resetFields();
        $this->dispatch('close-modal');
        // evenement pour la création des comptes associés à l'utilisateur
        event(new UserRegisteredEvent(($user)));

        session()->flash('success', 'Création du membre ' . $user->name . ' effectuée avec succès !');
        $this->redirect(route('users.index', absolute: false), navigate: true);
    }

    public function resetFields(): void
    {
        $this->reset(['name', 'parrain', 'telephone', 'cni', 'sexe']);
    }

    public function editUser($id): void
    {
        $user = User::findOrFail($id);
        $this->fill($user->toArray());
        // Optionnel: ouvrir le modal via un événement JS
        //$this->dispatch('open-modal-edituser', ['id' => $id]);
    }

    public function update(User $user): void
    {
        $validated = $this->validate([
            'name' => ['required', 'string', 'max:255'],
            'parrain' => ['max:255'],
            'telephone' => ['required', 'string', 'size:9',
                Rule::unique('users', 'telephone')->ignore($user->id)],
            'cni' => ['required', 'string', 'max:11',
                Rule::unique('users', 'cni')->ignore($user->id)],
            'sexe' => ['required', 'string']
        ]);

        $user->update($validated);
        $this->resetFields();
        $this->dispatch('close-modal-edituser');

        session()->flash('success', 'Mise à jour effectuée avec succès !');
        $this->redirect(route('users.index', absolute: false), navigate: true);
    }

    public function deleteUser($userId): void
    {
        User::findOrFail($userId)->delete();
        session()->flash('success', 'Utilisateur supprimé avec succès.');
        $this->redirect(route('users.index', absolute: false), navigate: true);
    }

}
