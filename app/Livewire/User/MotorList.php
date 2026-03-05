<?php

namespace App\Livewire\User;

use Livewire\Component;
use App\Models\Motor;

class MotorList extends Component
{
    public $motors;

    public function mount()
    {
        $this->motors = Motor::all();
    }

    public function render()
    {
        return view('livewire.user.motor-list')
            ->extends('layouts.app')
            ->section('content');
    }
}
