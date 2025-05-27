<?php

namespace App\Livewire\Admin\Logistic\DeadStock;

use Livewire\Component;

class AdminLogisticDeadStockIndex extends Component
{
    public function render()
    {
        return view('livewire.admin.logistic.dead-stock.admin-logistic-dead-stock-index')
        ->extends('layout.app')
        ->section('content');
    }
}
