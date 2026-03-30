<?php

namespace App\View\Components;

use Illuminate\Contracts\View\View;
use Illuminate\View\Component;

class ModalDeleteUser extends Component
{
    public function __construct(
        public $user
    )
    {
    }

    public function render(): View
    {
        return view('components.modal-delete-user');
    }
}
