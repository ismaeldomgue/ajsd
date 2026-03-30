<?php

namespace App\Livewire\users;

use App\Models\User;
use Livewire\Component;

class UsersSearch extends Component
{
    public $query = '';
    public $users = [];

    public function search()
    {
        $this->users = User::select('id')
            ->where('name', 'like', '%' . $this->query . '%')
            ->orWhere('telephone', 'like', '%' . $this->query . '%')
            ->get();

        $this->query = '';

        if (!$this->users->isEmpty()) {
            session()->flash('find_user_id', $this->users);
            $this->redirect(route('users.index', absolute: false), navigate: true);
            //dd($this->users);
        }
    }

    public function render()
    {
        return view('livewire.users.users-search');
    }
}
