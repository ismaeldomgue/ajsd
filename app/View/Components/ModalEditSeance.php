<?php

namespace App\View\Components;

use Illuminate\Contracts\View\View;
use Illuminate\Support\Collection;
use Illuminate\View\Component;

class ModalEditSeance extends Component
{
    public function __construct(
        public            $seance,
        public Collection $users
    )
    {
    }

    public function render(): View
    {
        return view('components.modal-edit-seance');
    }
}
