<?php

namespace App\Livewire;

use App\Models\Footers;
use Livewire\Component;

class Footer extends Component
{
    public $footer;

    public function mount()
    {
        $this->footer = Footers::first();
    }

    public function render()
    {
        return view('livewire.footer')
            ->extends('layouts.app')
            ->section('content');
    }
}
