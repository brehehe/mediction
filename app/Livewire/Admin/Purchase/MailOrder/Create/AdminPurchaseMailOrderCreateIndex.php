<?php

namespace App\Livewire\Admin\Purchase\MailOrder\Create;

use App\Helpers\AlertHelper;
use App\Models\Product\Product;
use App\Models\Product\ProductUnit;
use App\Models\Supplier\Supplier;
use DB;
use Illuminate\Support\Facades\Auth;
use Livewire\Component;
use Log;

class AdminPurchaseMailOrderCreateIndex extends Component
{
    public $products = [];

    public $details = [];

    public $suppliers = [];

    public $supplier_id;

    public $name_supplier;

    public $email_supplier;

    public $phone_supplier;

    public $address_supplier;

    public function mount()
    {
        $this->products = Product::where('is_non_stock', false)
            ->where('company_id', auth()->user()->company_id)
            ->orderBy('name')
            ->get()
            ->pluck('name', 'id')
            ->toArray();

        $this->suppliers = Supplier::where('company_id', auth()->user()->company_id)
            ->orderBy('name')
            ->get()
            ->pluck('name', 'id')
            ->toArray();

        $this->createDetail();
    }

    public function createDetail()
    {
        $this->details[] = [
            'product_id' => '',
            'unit_name' => '',
            'quantity' => 1,
            'product_unit_id' => '',
            'product_unit_name' => '',
            'quantity_detail' => '',
            'quantity_real' => '',
        ];
    }

    public function updatedDetails()
    {
        foreach ($this->details as $key => $value) {
            if (empty($value['product_unit_id']) || empty($value['product_id'])) {
                continue; // skip loop jika salah satu ID kosong
            }

            $productUnit = ProductUnit::find($value['product_unit_id']);
            $product = Product::find($value['product_id']);

            if (!$productUnit || !$product) {
                continue; // skip jika data tidak ditemukan
            }

            $quantityProdukUnit = $productUnit->quantity ?? 0;
            $quantityProdukPurchaseRequisitionItem = $value['quantity'] ?? 1;

            $quantity_detail = ceil($quantityProdukPurchaseRequisitionItem / $quantityProdukUnit);
            $quantity_real = $quantity_detail * $quantityProdukUnit;

            $this->details[$key] = [
                'product_id' => $value['product_id'],
                'unit_name' => $product->unit->name ?? '',
                'quantity' => $value['quantity'] ?? 1,
                'product_unit_id' => $value['product_unit_id'],
                'product_unit_name' => $productUnit->unit->name ?? '',
                'quantity_detail' => $quantity_detail,
                'quantity_real' => $quantity_real,
            ];
        }
    }

    public function openModalSupplier()
    {
        $this->dispatch('open-modal', ['id' => 'modalSupplier']);
    }

    public function closeModalSupplier()
    {
        $this->resetValidation();
        $this->reset(['suppliers', 'name_supplier', 'email_supplier', 'phone_supplier', 'address_supplier']);
        $this->suppliers = Supplier::where('company_id', auth()->user()->company_id)
            ->orderBy('name')
            ->get()
            ->pluck('name', 'id')
            ->toArray();

        $this->dispatch('close-modal', ['id' => 'modalSupplier']);
    }

    public function submitSupplier()
    {
        $this->validate([
            'name_supplier' => 'required',
            'email_supplier' => 'required|email|unique:suppliers,email,NULL,id,company_id,' . Auth::user()->company_id,
            'phone_supplier' => 'required',
        ]);

        try {
            DB::beginTransaction();

            $supplier = Supplier::create(
                [
                    'name' => $this->name_supplier,
                    'email' => $this->email_supplier,
                    'phone' => $this->phone_supplier,
                    'address' => $this->address_supplier,
                    'company_id' => auth()->user()->company_id,
                ]
            );

            DB::commit();

            $this->closeModalSupplier();
            $this->supplier_id = $supplier->id;

            return AlertHelper::success('Berhasil', 'Data berhasil disimpan.');
        } catch (\Exception $e) {
            DB::rollBack();
            Log::error('Error saving supplier', [
                'error' => $e->getMessage(),
                'trace' => $e->getTraceAsString(),
            ]);

            return AlertHelper::error('Gagal', 'Terjadi kesalahan saat menyimpan data.');
        }
    }

    public function confirmDetailDelete($key)
    {
        return AlertHelper::confirmDelete('detailDelete', 'Anda yakin ingin menghapus detail ini?', $key);
    }

    public function detailDelete($id)
    {
        $key = $id[0];
        if (isset($this->details[$key])) {
            unset($this->details[$key]);
            $this->dispatch('detailDeleted', ['key' => $key]);
            return AlertHelper::success('Berhasil', 'Detail berhasil dihapus.');
        } else {
            return AlertHelper::error('Gagal', 'Detail tidak ditemukan untuk dihapus.');
        }
    }

    public function render()
    {
        $productUnits = ProductUnit::select('id', 'unit_id', 'product_id', 'quantity')
            ->where('company_id', auth()->user()->company_id)
            ->with('unit:id,name', 'product:id,name')
            ->get();

        return view('livewire.admin.purchase.mail-order.create.admin-purchase-mail-order-create-index', [
            'productUnits' => $productUnits,
        ])
            ->extends('layout.app')
            ->section('content');
    }
}
