<?php

namespace App\Livewire\Admin\Purchase\MailOrder;

use Livewire\Component;

class AdminPurchaseMailOrderIndex extends Component
{
    public function render()
    {
        return view('livewire.admin.purchase.mail-order.admin-purchase-mail-order-index')
            ->extends('layout.app')
            ->section('content');
    }
}
