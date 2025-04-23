<?php

namespace App\Livewire\Admin\Purchase\Defecta;

use Livewire\Component;

class AdminPurchaseDefectaIndex extends Component
{
    protected $queryString = [
        'search' => ['except' => ''],
    ];
    public $search = '';

    public function render()
    {
        return view('livewire.admin.purchase.defecta.admin-purchase-defecta-index')
        ->extends('layout.app')
        ->section('content');
    }
}
