<?php

namespace App\Livewire\Admin\Purchase\Draft\MailOrder;

use Livewire\Component;

class AdminPurchaseDraftMailOrderIndex extends Component
{
    public function render()
    {
        return view('livewire.admin.purchase.draft.mail-order.admin-purchase-draft-mail-order-index')
            ->extends('layout.app')
            ->section('content');
    }
}
