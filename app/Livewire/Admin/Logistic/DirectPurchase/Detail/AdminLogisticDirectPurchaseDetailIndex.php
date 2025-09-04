<?php

namespace App\Livewire\Admin\Logistic\DirectPurchase\Detail;

use App\Helpers\AlertHelper;
use App\Models\Branch\Branch;
use App\Models\Product\Product;
use App\Models\Product\ProductUnit;
use App\Models\PurchaseOrder\PurchaseOrder;
use App\Models\PurchaseOrder\PurchaseOrderItem;
use App\Models\PurchaseRequisition\PurchaseRequisition;
use App\Models\PurchaseRequisition\PurchaseRequisitionItem;
use App\Models\Supplier\Supplier;
use App\Models\SystemSetting\SystemSetting;
use Livewire\Component;
use Illuminate\Support\Str;
use Auth;
use Log;

class AdminLogisticDirectPurchaseDetailIndex extends Component
{
    public $purchase_requisition_id = null;
    public $supplier_id = null;
    public $number_purchase_order = null;
    public $grand_total = null;
    public $details = [];
    public $products = [];
    public $suppliers = [];

    public function mount()
    {
        $purchase_requisition_id = Session()->get('purchase_requisition_id');
        $this->purchase_requisition_id = $purchase_requisition_id;
        $this->products = Product::where('company_id', Auth::user()->company_id)->orderBy('name', 'asc')->select('id', 'name')->get()->pluck('name', 'id')->toArray();
        $this->suppliers = Supplier::where('company_id', Auth::user()->company_id)->orderBy('name', 'asc')->select('id', 'name')->get()->pluck('name', 'id')->toArray();
        if ($this->purchase_requisition_id) {
            $purchase_requisition = PurchaseRequisition::find($this->purchase_requisition_id);
            if ($purchase_requisition) {
                $this->supplier_id = $purchase_requisition->supplier_id;
                $this->number_purchase_order = $purchase_requisition->number;
                $this->grand_total = $purchase_requisition->grand_total;
                $this->getDetails();
            } else {
                return redirect()->route('admin.logistic.direct-purchase');
            }
        } else {
            $this->addDetails();
        }
    }

    public function getDetails()
    {
        $purchase_requisition = PurchaseRequisition::with('purchaseRequisitionItems')->find($this->purchase_requisition_id);
        if ($purchase_requisition) {
            foreach ($purchase_requisition->purchaseRequisitionItems as $item) {
                $this->details[] = [
                    'id' => $item->id,
                    'product_id' => $item->product_id,
                    'product_name' => $item?->product?->name,
                    'quantity' => $item->quantity,
                    'hna' => $item?->purchaseOrderItem?->hna,
                    'hna_old' => $item?->purchaseOrderItem?->hna,
                    'ppn' => $item?->purchaseOrderItem?->ppn,
                    'ppn_old' => $item?->purchaseOrderItem?->ppn,
                    'hna_ppn' => $item?->purchaseOrderItem?->hna_ppn,
                    'hna_ppn_old' => $item?->purchaseOrderItem?->hna_ppn,
                    'price' => $item?->purchaseOrderItem?->price,
                    'price_old' => $item?->purchaseOrderItem?->price,
                    'discount' => $item?->purchaseOrderItem?->discount,
                    'discount_type' => $item?->purchaseOrderItem?->discount_type,
                    'discount_value' => $item?->purchaseOrderItem?->discount_value,
                    'sub_total' => $item?->purchaseOrderItem?->sub_total,
                    'total' => $item?->purchaseOrderItem?->total,
                ];
            }
        }
    }

    public function addDetails()
    {
        $this->details[] = [
            'id' => null,
            'product_id' => null,
            'product_name' => null,
            'quantity' => null,
            'hna' => null,
            'hna_old' => null,
            'ppn' => null,
            'ppn_old' => null,
            'hna_ppn' => null,
            'hna_ppn_old' => null,
            'price' => null,
            'price_old' => null,
            'discount' => null,
            'discount_type' => null,
            'discount_value' => null,
            'sub_total' => null,
            'total' => null,
        ];
    }

    public function updatedDetails()
    {
        foreach ($this->details as $key => $detail) {
            $quantity = $detail['quantity'] ? intval(Str::replace('.', '', $detail['quantity'])) : 0;
            $hna = $detail['hna'] ? intval(Str::replace('.', '', $detail['hna'])) : 0;
            $hna_old = $detail['hna_old'] ? intval(Str::replace('.', '', $detail['hna_old'])) : 0;
            $ppn = $detail['ppn'] ? intval(Str::replace('.', '', $detail['ppn'])) : 0;
            $ppn_old = $detail['ppn_old'] ? intval(Str::replace('.', '', $detail['ppn_old'])) : 0;
            $hna_ppn = $detail['hna_ppn'] ? intval(Str::replace('.', '', $detail['hna_ppn'])) : 0;
            $hna_ppn_old = $detail['hna_ppn_old'] ? intval(Str::replace('.', '', $detail['hna_ppn_old'])) : 0;
            $price = 0;

            $ppn_percentage = SystemSetting::where('company_id', Auth::user()->company_id)->first()->tax ?? 11;

            if ($hna != $hna_old) {
                $hna_ppn = ($hna * ($ppn_percentage / 100)) + $hna;
                $ppn = $hna * ($ppn_percentage / 100);
                $price = $hna_ppn;
            } elseif ($hna_ppn != $hna_ppn_old) {
                $hna = $hna_ppn / (1 + $ppn_percentage / 100);
                $ppn = $hna * ($ppn_percentage / 100);
                $price = $hna_ppn;
            } else {
                $price = $hna_ppn;
            }

            // Update nilai harga di items
            $this->details[$key]['hna']         = number_format($hna, 0, ',', '.');
            $this->details[$key]['hna_old']     = number_format($hna, 0, ',', '.');
            $this->details[$key]['hna_ppn']     = number_format($hna_ppn, 0, ',', '.');
            $this->details[$key]['hna_ppn_old'] = number_format($hna_ppn, 0, ',', '.');
            $this->details[$key]['ppn']         = number_format($ppn, 0, ',', '.');
            $this->details[$key]['ppn_old']     = number_format($ppn, 0, ',', '.');
            $this->details[$key]['price']       = number_format($price, 0, ',', '.');
            $this->details[$key]['price_old']   = number_format($price, 0, ',', '.');

            // Hitung subtotal
            $sub_total = $price * $quantity;
            $this->details[$key]['sub_total'] = $sub_total;

            // Diskon
            $discount = 0;
            $discount_type = $detail['discount_type'] ?? 'percentage';
            $discount_value = intval(Str::replace('.', '', $detail['discount_value'] ?? 0));

            if ($discount_type == 'percentage') {
                if ($discount_value > 100) {
                    $discount_value = 100; // clamp max 100%
                } elseif ($discount_value < 0) {
                    $discount_value = 0;
                }
                $discount = ($sub_total * $discount_value) / 100;
            } else {
                if ($discount_value > $sub_total) {
                    $discount_value = $sub_total; // clamp max nominal ke subtotal
                } elseif ($discount_value < 0) {
                    $discount_value = 0;
                }
                $discount = $discount_value;
            }

            // Simpan hasil
            $this->details[$key]['discount_type']  = $discount_type;
            $this->details[$key]['discount_value'] = number_format($discount_value, 0, ',', '.');
            $this->details[$key]['discount']       = number_format($discount, 0, ',', '.');
            $this->details[$key]['total']          = $sub_total - $discount;
        }
        $this->updateTotals();
    }

    public function updateTotals(): void
    {
        $this->grand_total = number_format(array_sum(array_column($this->details, 'total')), 0, ',', '.');
    }

    public function confirmDelete($id)
    {
        return AlertHelper::confirmDelete('delete', 'Apakah Anda Yakin Ingin Menghapus Item Ini?', $id);
    }


    public function delete($id)
    {
        $data = $id[0];
        $purchase_requisition_item_id = $this->details[$data]['id'];

        if ($purchase_requisition_item_id) {
            $purchase_requisition_item = PurchaseRequisitionItem::find($purchase_requisition_item_id);
            if ($purchase_requisition_item) {
                $purchase_requisition_item->delete();
            }
        }

        unset($this->details[$data]);
        $this->details = array_values($this->details);
        return AlertHelper::success('Berhasil', 'Item Berhasil Dihapus');
    }

    public function confirmSubmit()
    {
        return AlertHelper::confirmSave('submit', 'Apakah Anda Yakin Ingin Membuat Purchase Order Ini?');
    }

    public function submit()
    {
        if (!$this->supplier_id) {
            return AlertHelper::error('Gagal', 'Supplier Harus Diisi');
        }
        if (count($this->details) == 0) {
            return AlertHelper::error('Gagal', 'Item Harus Diisi');
        }
        foreach ($this->details as $key => $detail) {
            $hna = $detail['hna'] ? intval(Str::replace('.', '', $detail['hna'])) : 0;
            $hna_ppn = $detail['hna_ppn'] ? intval(Str::replace('.', '', $detail['hna_ppn'])) : 0;

            if (!$detail['product_id']) {
                return AlertHelper::error('Gagal', 'Produk Harus Diisi');
            }
            if (!$detail['quantity'] || intval(Str::replace('.', '', $detail['quantity'])) <= 0) {
                return AlertHelper::error('Gagal', 'Kuantitas Harus Diisi dan Lebih dari 0');
            }
            if ($hna <= 0 || $hna_ppn <= 0) {
                return AlertHelper::error('Gagal', 'HNA Harus Diisi dan Lebih dari 0');
            }
        }

        try {
            \DB::beginTransaction();
            $this->saveToDatabase();
            \DB::commit();
            return redirect()->route('admin.logistic.direct-purchase');
        } catch (\Exception $e) {
            \DB::rollBack();
            Log::info('error : ' . $e->getMessage());
            return AlertHelper::error('Gagal', $e->getMessage() ?? 'Terjadi Kesalahan');
        }
    }

    private function saveToDatabase()
    {
        // Simpan PR
        $purchase_requisition = PurchaseRequisition::updateOrCreate(
            ['id' => $this->purchase_requisition_id],
            [
                'user_id'     => Auth::id(),
                'supplier_id' => $this->supplier_id,
                'grand_total' => intval(Str::replace('.', '', $this->grand_total)),
                'type'        => 'direct',
                'company_id'  => Auth::user()->company_id,
                'branch_id'   => Branch::where('company_id', Auth::user()->company_id)->first()?->id,
                'status'      => 'success',
            ]
        );

        // Simpan / update PO
        $purchaseOrder = PurchaseOrder::updateOrCreate(
            ['id' => $purchase_requisition->purchase_order_id],
            [
                'user_id'     => Auth::id(),
                'supplier_id' => $this->supplier_id,
                'grand_total' => $purchase_requisition->grand_total,
                'company_id'  => Auth::user()->company_id,
                'branch_id'   => Branch::where('company_id', Auth::user()->company_id)->first()?->id,
                'status'      => 'success',
                'number'      => $this->number_purchase_order ?? 'PO-' . date('Ymd') . '-' . Str::upper(Str::random(5)),
            ]
        );

        $purchase_requisition->purchase_order_id = $purchaseOrder->id;

        // Simpan items
        foreach ($this->details as $key => $detail) {
            $quantity = $detail['quantity'] ? intval(Str::replace('.', '', $detail['quantity'])) : 0;
            $hna = $detail['hna'] ? intval(Str::replace('.', '', $detail['hna'])) : 0;
            $ppn = $detail['ppn'] ? intval(Str::replace('.', '', $detail['ppn'])) : 0;
            $hna_ppn = $detail['hna_ppn'] ? intval(Str::replace('.', '', $detail['hna_ppn'])) : 0;
            $price = $detail['price'] ? intval(Str::replace('.', '', $detail['price'])) : 0;
            $discount = $detail['discount'] ? intval(Str::replace('.', '', $detail['discount'])) : 0;
            $discount_type = $detail['discount_type'] ?? 'percentage';
            $discount_value = $detail['discount_value'] ? intval(Str::replace('.', '', $detail['discount_value'])) : 0;
            $sub_total = $detail['sub_total'] ? intval(Str::replace('.', '', $detail['sub_total'])) : 0;
            $total = $detail['total'] ? intval(Str::replace('.', '', $detail['total'])) : 0;

            $purchase_requisition_item = PurchaseRequisitionItem::updateOrCreate(
                ['id' => $detail['id']],
                [
                    'purchase_requisition_id' => $purchase_requisition->id,
                    'product_id'              => $detail['product_id'],
                    'product_name'               => $detail['product_name'] ?? '-',
                    'quantity'                => $quantity,
                    'quantity_real'           => $quantity,
                    'company_id'              => Auth::user()->company_id,
                ]
            );

            $productUnit = ProductUnit::where('company_id', Auth::user()->company_id)->where('product_id', $detail['product_id'])->first();

            if (!$productUnit) {
                $productUnit = ProductUnit::create([
                    'product_id' => $detail['product_id'],
                    'unit_id'    => Product::find($detail['product_id'])?->unit_id ?? Unit::where,
                    'quantity'   => 1,
                    'company_id' => Auth::user()->company_id,
                ]);
            }

            PurchaseOrderItem::updateOrCreate(
                ['purchase_requisition_item_id' => $purchase_requisition_item->id],
                [
                    'purchase_order_id'          => $purchaseOrder->id,
                    'purchase_requisition_item_id' => $purchase_requisition_item->id,
                    'product_unit_id'            => ProductUnit::where('company_id', Auth::user()->company_id)->where('product_id', $detail['product_id'])->first()?->id,
                    'product_id'                 => $detail['product_id'],
                    'product_name'               => $detail['product_name'] ?? '-',
                    'quantity'                   => $quantity,
                    'quantity_accepted'          => $quantity,
                    'price'                      => $price,
                    'hna'                        => $hna,
                    'ppn'                        => $ppn,
                    'hna_ppn'                    => $hna_ppn,
                    'sub_total'                  => $sub_total,
                    'discount'                   => $discount,
                    'discount_type'              => $discount_type,
                    'discount_value'             => $discount_value,
                    'total'                      => $total,
                    'company_id'                 => Auth::user()->company_id,
                ]
            );
        }

        $purchase_requisition->save();
    }

    public function render()
    {
        return view('livewire.admin.logistic.direct-purchase.detail.admin-logistic-direct-purchase-detail-index')
            ->extends('layout.app')
            ->section('content');
    }
}
