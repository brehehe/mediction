<?php

namespace App\Traits\Purchase;

use App\Models\PurchaseOrder\PurchaseOrder;

trait PurchaseOrderTrait
{
    //
    public function getPurchaseOrder($purchase_order_id) {
        $details = PurchaseOrder::find($purchase_order_id);
        return $details;
    }
}
