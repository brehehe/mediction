<?php

namespace App\Livewire\Admin\Sale\Pos;

use Livewire\Component;

class AdminSalePosIndex extends Component
{
    public function render()
    {
        return view('livewire.admin.sale.pos.admin-sale-pos-index')
        ->extends('layout.pos.app')
        ->section('content');
    }
}
