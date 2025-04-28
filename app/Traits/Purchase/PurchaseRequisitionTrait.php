<?php

namespace App\Traits\Purchase;

use App\Models\Company\Company;
use App\Models\PurchaseRequisition\PurchaseRequisition;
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
        $details = PurchaseRequisition::find($purchase_requisition_id)->purchaseRequisitionItems;

        return $details;
    }
}
