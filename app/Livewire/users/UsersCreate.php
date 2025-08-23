<?php

namespace App\Livewire\users;

use App\Models\User;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Support\Facades\Hash;
use Livewire\Attributes\Title;
use Livewire\Component;

class UsersCreate extends Component
{
    public Collection $users;

    public string $name = '';
    public string $telephone = '';
    public string $sexe = '';
    public string $cni = '';
    public ?string $parrain = null;

    public function mount(): void
    {
        $this->users = User::all();
    }

    /**
     * Handle an incoming registration request.
     */
    public function register(): void
    {
        $validated = $this->validate([
            'name' => ['required', 'string', 'max:255'],
            'parrain' => ['max:255'],
            'telephone' => ['required', 'string', 'max:9', 'unique:'.User::class],
            'cni' => ['required', 'string', 'max:11', 'unique:'.User::class],
            'sexe' => ['required', 'string'],
        ]);

        $validated['password'] = Hash::make('ajsd');
        $user = User::create($validated);
        //dd($validated);
        //event(new Registered(($user = User::create($validated))));
        //Auth::login($user);
        session()->flash('success', 'Création du membre '. $user->name .' effectuée avec succès !');
        $this->redirect(route('users.index', absolute: false), navigate: true);
    }

    #[Title('Creation d\'un nouveau membre')]
    public function render()
    {
        return view('livewire.users.users-create');
    }
}
