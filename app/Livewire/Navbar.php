<?php

namespace App\Livewire;

use App\Models\Footers;
use Illuminate\Support\Facades\Auth;
use Livewire\Component;

class Navbar extends Component
{
    public $footer;
    public $login;

    public function mount()
    {
        $this->footer = Footers::first();
        $this->login = Auth::check();
    }

    public function render()
    {
        return view('livewire.navbar')
            ->extends('layouts.app')
            ->section('content');;
    }
}
