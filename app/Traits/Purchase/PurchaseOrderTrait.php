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

    public function getPurchaseOrderItem($purchase_order_id, $purchase_order_item_id) {
        $details = PurchaseOrder::find($purchase_order_id)->purchaseOrderItems()->where('id', $purchase_order_item_id)->first();
        return $details;

    }
}
