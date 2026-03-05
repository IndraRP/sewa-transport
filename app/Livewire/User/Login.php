<?php

namespace App\Livewire\User;

use Illuminate\Support\Facades\Auth;
use Livewire\Component;

class Login extends Component
{
    public $email;
    public $password;
    public $remember = false;

    public function login()
    {
        $this->validate([
            'email' => 'required|email',
            'password' => 'required|min:4',
        ]);

        if (Auth::attempt([
            'email' => $this->email,
            'password' => $this->password
        ], $this->remember)) {

            session()->regenerate();

            session()->flash('success', 'Login berhasil, selamat datang kembali!');

            return redirect()->route('landingpage');
        }

        session()->flash('error', 'Email atau Password salah.');
    }


    public function render()
    {
        return view('livewire.user.login')
            ->extends('layouts.app')
            ->section('content');
    }
}
