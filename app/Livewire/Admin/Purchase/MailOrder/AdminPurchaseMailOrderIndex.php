<?php

namespace App\Livewire\Admin\Purchase\MailOrder;

use App\Traits\Purchase\PurchaseRequisitionTrait;
use App\Traits\Supplier\SupplierTrait;
use Illuminate\Support\Facades\Session;
use Livewire\Component;
use Livewire\WithPagination;

class AdminPurchaseMailOrderIndex extends Component
{
    use PurchaseRequisitionTrait, SupplierTrait, WithPagination;

    protected $queryString = [
        'page' => ['except' => 1], // Ini akan menghapus ?page=1 dari URL
        'search' => ['except' => ''],
    ];

    public $search = '';

    public $perPage = 5;

    // Supplier
    public $suppliers;

    public $supplier_id;

    // Tanggal
    public $start_date;

    public $end_date;

    public function mount()
    {
        Session::forget('purchase_requisition_id');

        $this->suppliers = $this->getSuppliers();
    }

    public function detail($id)
    {
        Session::put('purchase_requisition_id', $id);

        return redirect()->route('user.purchase.mail-order.detail');
    }

    public function render()
    {
        $query = $this->getPurchaseRequisitionPaginates();

        return view('livewire.admin.purchase.mail-order.admin-purchase-mail-order-index', [
            'purchaseRequisitions' => $query,
        ])
            ->extends('layout.app')
            ->section('content');
    }
}
