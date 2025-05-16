<?php

namespace App\Livewire\Admin\Logistic\Adjusment;

use Livewire\Component;

class AdminLogisticAdjusmentIndex extends Component
{
    public function render()
    {
        return view('livewire.admin.logistic.adjusment.admin-logistic-adjusment-index')
        ->extends('layout.app')
        ->section('content');
    }
}
