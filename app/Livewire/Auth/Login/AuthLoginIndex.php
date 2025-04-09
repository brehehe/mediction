<?php

namespace App\Livewire\Auth\Login;

use Livewire\Component;

class AuthLoginIndex extends Component
{
    public function render()
    {
        return view('livewire.auth.login.auth-login-index')
            ->extends('layouts.auth.app')
            ->section('content');
    }
}
