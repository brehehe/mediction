<?php

namespace App\Livewire\Admin\Logistic\DirectPurchase;

use App\Helpers\AlertHelper;
use App\Models\PurchaseRequisition\PurchaseRequisition;
use App\Traits\Purchase\PurchaseRequisitionTrait;
use App\Traits\Supplier\SupplierTrait;
use Livewire\Component;
use Livewire\WithPagination;
use Auth;
use Session;

class AdminLogisticDirectPurchaseIndex extends Component
{
    use PurchaseRequisitionTrait, SupplierTrait, WithPagination;

    protected $queryString = [
        // 'page' => ['except' => 1], // Ini akan menghapus ?page=1 dari URL
        'search' => ['except' => ''],
    ];

    public $search = '';

    public $perPage = 5;

    // Supplier
    public $suppliers;


    public function mount()
    {
        Session::forget('purchase_requisition_id');

        $this->suppliers = $this->getSuppliers();

        if (session()->has('saved')) {
            AlertHelper::success(session('saved.title'), session('saved.text'));
            session()->forget('saved');

            return;
        }
    }

    public function detail($id)
    {
        Session::put('purchase_requisition_id', $id);

        return redirect()->route('user.logistic.direct-purchase.detail');
    }

    public function confirmDelete($id)
    {
        return AlertHelper::confirmDelete('delete', 'Apakah Anda Yakin Menghapus Item Ini?', $id);
    }

    public function delete($data)
    {
        $itemId = $data[0];

        try {
            DB::beginTransaction();

            $purchaseRequisition = PurchaseRequisition::findOrFail($itemId);
            if ($purchaseRequisition) {
                $purchaseRequisition->status = 'reject';
                $purchaseRequisition->save();

                DB::commit();
                return AlertHelper::success('Berhasil', 'Data berhasil Dibatalkan Surat Pesanan.');
            }

            DB::rollBack();
            Log::error('Product category not found for deletion', ['id' => $itemId]);
            return AlertHelper::error('Gagal', 'Data tidak ditemukan.');
        } catch (\Exception $e) {
            DB::rollBack();
            Log::error('Error deleting Purchase Requisition', [
                'id' => $itemId,
                'error' => $e->getMessage(),
                'trace' => $e->getTraceAsString()
            ]);
            return AlertHelper::error('Gagal', 'Terjadi kesalahan saat menghapus data.');
        }
    }

    public function updatedStartDate($value)
    {
        $this->reset(['end_date']);
    }

    public function resetDates()
    {
        $this->reset(['start_date', 'end_date']);
    }

    public function render()
    {
        $purchaseRequisitions = PurchaseRequisition::search($this->search)
            ->select('id', 'number', 'status', 'company_id', 'grand_total', 'supplier_id', 'purchase_order_id')
            ->with('company:id,name', 'supplier:id,name', 'purchaseOrder:id,number,status,grand_total')
            ->where('company_id', Auth::user()->company_id)
            ->where('type', 'direct');

        if ($this->supplier_id) {
            $purchaseRequisitions->where('supplier_id', $this->supplier_id);
        }

        if ($this->start_date) {
            $purchaseRequisitions->where('created_at', '>=', $this->start_date . ' 00:00:00');
        }

        if ($this->end_date) {
            $purchaseRequisitions->where('created_at', '<=', $this->end_date . ' 23:59:59');
        }

        // ⬇️ FIX: simpan hasil paginate
        $purchaseRequisitions = $purchaseRequisitions
            ->orderBy('order', 'desc')
            ->paginate($this->perPage);

        return view('livewire.admin.logistic.direct-purchase.admin-logistic-direct-purchase-index', [
            'purchaseRequisitions' => $purchaseRequisitions,
        ])
            ->extends('layout.app')
            ->section('content');
    }
}
