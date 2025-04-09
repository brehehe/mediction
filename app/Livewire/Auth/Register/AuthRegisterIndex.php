<?php

namespace App\Livewire\Auth\Register;

use Livewire\Component;
use Livewire\WithFileUploads;

class AuthRegisterIndex extends Component
{
    use WithFileUploads;

    public $step = 1;

    public $logo;

    // Method untuk pindah langkah
    public function nextStep()
    {
        $this->step++;
    }

    public function prevStep()
    {
        $this->step--;
    }

    public function render()
    {
        return view('livewire.auth.register.auth-register-index')
            ->extends('layouts.auth.app')
            ->section('content');
    }
}
