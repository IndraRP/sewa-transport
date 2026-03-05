<?php

namespace App\Livewire\User;

use App\Models\Motor;
use App\Models\Section2;
use Livewire\Component;

class DetailMotor extends Component
{
    public $section2;
    public $motor;
    public $motors;

    public function mount($id)
    {
        $this->motor = Motor::findOrFail($id);
        $this->section2 = Section2::first();
        $this->motors = Motor::limit(10)->get();
    }

    public function render()
    {
        return view('livewire.user.detail-motor')
            ->extends('layouts.app')
            ->section('content');
    }
}
