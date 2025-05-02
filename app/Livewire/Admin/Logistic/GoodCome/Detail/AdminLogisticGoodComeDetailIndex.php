<?php

namespace App\Livewire\Admin\Logistic\GoodCome\Detail;

use App\Traits\Purchase\PurchaseOrderTrait;
use Illuminate\Support\Facades\Session;
use Livewire\Component;

class AdminLogisticGoodComeDetailIndex extends Component
{
    use PurchaseOrderTrait;

    public $purchase_order_id, $purchase_order_item_id, $purchase_order_item;

    public function mount() {
        $this->purchase_order_id = Session::get('purchase_order_id');
    }

    public function detail($id) {
        $this->purchase_order_item_id = $id;
        $this->purchase_order_item = $this->getPurchaseOrderItem($this->purchase_order_id, $this->purchase_order_item_id);
        $this->dispatch('open-modal',['id' => 'modalAccepted']);
    }

    public function closeModal()  {
        $this->reset(['purchase_order_item_id','purchase_order_item']);
        $this->dispatch('close-modal',['id' => 'modalAccepted']);
    }

    public function render()
    {
        return view('livewire.admin.logistic.good-come.detail.admin-logistic-good-come-detail-index',
        [
            'purchaseOrder' => $this->getPurchaseOrder($this->purchase_order_id)
        ])
        ->extends('layout.app')
        ->section('content');
    }
}
