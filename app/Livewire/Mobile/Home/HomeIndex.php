<?php

namespace App\Livewire\Mobile\Home;

use Livewire\Component;

class HomeIndex extends Component
{
    public function render()
    {
        return view('livewire.mobile.home.home-index')->layout('layout.mobile.app-mobile', [
            'title' => 'Home',
            'showHeader' => false, // login tanpa topbar
            'showBottom' => true,

        ]);
    }
}
