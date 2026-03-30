<?php

namespace App\Livewire\Operations;

use App\Models\Operation;
use Illuminate\Support\Collection;
use Livewire\Component;

class Index extends Component
{
    public Collection $operations;

    public function mount(): void
    {
        $this->operations = Operation::all();
    }

    public function render()
    {
        return view('livewire.operations.index');
    }
}
