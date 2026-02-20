<?php

namespace App\Livewire\Mobile\Authenticate;

use Livewire\Component;

class AuthenticateLoginIndex extends Component
{
    public function render()
    {
        return view('livewire.mobile.authenticate.authenticate-login-index')->layout('layout.mobile.app-mobile', [
            'title' => 'Masuk',
            'showHeader' => false, // login tanpa topbar
            'showBottom' => false,
        ]);
    }
}
