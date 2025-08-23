<?php

namespace App\View\Components;

use Illuminate\Contracts\View\View;
use Illuminate\View\Component;

class FlashMessage extends Component
{

    public $message;
    public $type;

    public function __construct()
    {
        $this->checksession();
    }
    public function render(): View
    {
        return view('components.flash-message');
    }

    protected function checksession()
    {
        if (session()->has('success')) {
            $this->message = session('success');
            $this->type = 'success';
        } elseif (session()->has('warning')) {
            $this->message = session('warning');
            $this->type = 'warning';
        } elseif (session()->has('info')) {
            $this->message = session('info');
            $this->type = 'info';
        } elseif (session()->has('danger')) {
            $this->message = session('danger');
            $this->type = 'danger';
        }
    }
}
