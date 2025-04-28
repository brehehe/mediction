<?php

namespace App\Traits\Purchase;

use App\Models\Company\Company;
use App\Models\PurchaseRequisition\PurchaseRequisition;
use App\Models\PurchaseRequisition\PurchaseRequisitionItem;
use Illuminate\Support\Facades\Auth;

trait PurchaseRequisitionTrait
{
    public function getPurchaseRequisitionPaginates()
    {
        $purchaseRequisitions = PurchaseRequisition::search($this->search)
            ->select('id', 'number', 'status', 'company_id', 'grand_total', 'supplier_id')
            ->with('company:id,name', 'supplier:id,name');

        $company = Company::where('id', Auth::user()->company_id)->first();

        if (! $company->is_main) {
            $purchaseRequisitions->where('company_id', $company->id);
        }

        if ($this->supplier_id) {
            $purchaseRequisitions->where('supplier_id', $this->supplier_id);
        }

        if ($this->start_date) {
            $purchaseRequisitions->where('created_at', '>=', $this->start_date);
        }

        if ($this->end_date) {
            $purchaseRequisitions->where('created_at', '<=', $this->end_date);
        }

        return $purchaseRequisitions->orderBy('number', 'asc')->paginate($this->perPage);
    }

    public function getPurchaseRequisitionItems($purchase_requisition_id)
    {
        $query = PurchaseRequisitionItem::with(
            'product:id,name,unit_id',
            'product.unit:id,name',
            'product.productUnits:id,product_id,unit_id,quantity',
            'product.productUnits.unit:id,name',
            'productUnit:id,quantity,unit_id',
            'productUnit.unit:id,name',
            'company:id,name'
        )->where('purchase_requisition_id', $purchase_requisition_id);

        return $query->orderBy('order', 'desc')->get();
    }

    public function getPurchaseRequisition($purchase_requisition_id)
    {
        $details = PurchaseRequisition::find($purchase_requisition_id);

        return $details;
    }
}
