<?php

namespace App\Livewire\User;

use App\Models\Motor;
use App\Models\Section1;
use App\Models\Section2;
use Livewire\Component;

class LandingPage extends Component
{
    public $section1;
    public $section2;
    public $motors;

    public function mount()
    {
        $this->section1 = Section1::first();
        $this->section2 = Section2::first();
        $this->motors = Motor::limit(3)->get();
        // dd($this->motors);
    }

    public function render()
    {
        return view('livewire.user.landing-page')
            ->extends('layouts.app')
            ->section('content');
    }
}
