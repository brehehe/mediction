<?php

namespace App\Services\Product;

use App\Models\Product\ProductStock;
use App\Models\Transaction\Transaction;
use App\Models\Transaction\TransactionDetail;
use App\Models\Transaction\TransactionRecipe;

/**
 * Class syncQuantityLockService.
 */
class syncQuantityLockService
{
    function syncQuantityLock($productId, $branchId)
    {
        // Ambil status yang akan dihitung
        $validStatuses = [
            'draft_consultation',
            'call_consultation',
            'confirmation_call',
            'consultation',
            'pharmacy',
            'call_pharmacy',
            'sale_pharmacy',
            'draft',
            'process',
            'take_medicine',
        ];

        // Ambil ID transaksi yang valid
        $transactionIds = Transaction::whereIn('status', $validStatuses)->pluck('id');

        // Akumulasi quantity dari transaction_detail
        $detailQty = TransactionDetail::whereIn('transaction_id', $transactionIds)
            ->where('product_id', $productId)
            ->sum('quantity');

        // Akumulasi quantity dari transaction_recipe
        $recipeQty = TransactionRecipe::whereIn('transaction_id', $transactionIds)
            ->where('product_id', $productId)
            ->sum('quantity');

        $totalLocked = $detailQty + $recipeQty;

        // Update ke product_stocks
        $productStock = ProductStock::where('product_id', $productId)
            ->where('branch_id', $branchId)
            ->first();

        if ($productStock) {
            $productStock->quantity_lock = $totalLocked;
            $productStock->quantity_real = $productStock->quantity - $totalLocked;
            $productStock->save();
        }
    }
}
