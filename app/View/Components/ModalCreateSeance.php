<?php

namespace App\View\Components;

use Illuminate\Contracts\View\View;
use Illuminate\Support\Collection;
use Illuminate\View\Component;

class ModalCreateSeance extends Component
{
    public function __construct(
        public Collection $users
    )
    {
    }

    public function render(): View
    {
        return view('components.modal-create-seance');
    }
}
