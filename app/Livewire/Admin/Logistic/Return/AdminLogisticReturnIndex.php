<?php

namespace App\Livewire\Admin\Logistic\Return;

use Livewire\Component;

class AdminLogisticReturnIndex extends Component
{
    public function render()
    {
        return view('livewire.admin.logistic.return.admin-logistic-return-index')
            ->extends('layout.app')
            ->section('content');
    }
}
