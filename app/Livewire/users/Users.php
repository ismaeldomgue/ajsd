<?php

namespace App\Livewire\users;

use App\Models\User;
use Illuminate\Database\Eloquent\Collection;
use Livewire\Attributes\Title;
use Livewire\Component;


class Users extends Component
{

    public Collection $users;

    public function mount(): void
    {
        $this->getUsers();
    }

    #[Title('Liste des membres')]
    public function render()
    {
        return view('livewire.users.users');
    }

    public function deleteUser($userId): void
    {
        User::findOrFail($userId)->delete();
        session()->flash('success', 'Utilisateur supprimé avec succès.');
        $this->redirect(route('users.index', absolute: false), navigate: true);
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


}
