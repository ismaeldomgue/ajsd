<?php

namespace App\View\Components;

use Illuminate\Contracts\View\View;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\View\Component;

class ModalEditUser extends Component
{
    public function __construct(public $user, public Collection $parrains)
    {
    }

    public function render(): View
    {
        return view('components.modal-edit-user');
    }
}
