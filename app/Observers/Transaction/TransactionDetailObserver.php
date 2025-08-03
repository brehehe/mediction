<?php

namespace App\Observers\Transaction;

use App\Models\Product\Product;
use App\Models\Product\ProductStock;
use App\Models\Transaction\TransactionDetail;
use App\Services\Product\SyncQuantityLockService;
use Illuminate\Validation\ValidationException;
use App\Helpers\StockHelper;
use App\Observers\TransactionObserver;

class TransactionDetailObserver
{
    private $validStatuses = [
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

    public function saving(TransactionDetail $detail)
    {
        if (!$detail->product_id || !$detail->transaction || !$detail->transaction->branch_id) {
            return;
        }

        $product = Product::find($detail->product_id);
        if (!$product || $product->is_non_stock) return;

        $stock = ProductStock::where('product_id', $detail->product_id)
            ->where('branch_id', $detail->transaction->branch_id)
            ->where('company_id', $detail->transaction->company_id)
            ->lockForUpdate()
            ->first();

        if (!$stock) {
            throw ValidationException::withMessages([
                'quantity' => ['Stok produk tidak ditemukan.'],
            ]);
        }

        $lockedQty = $this->getCurrentLockedQty($detail);

        if ($detail->exists) {
            $lockedQty -= $detail->getOriginal('quantity') ?? 0;
        }

        $availableQty = $stock->quantity - $lockedQty;

        // 🟡 Opsi: Auto-adjust jika quantity melebihi stok
        if ($availableQty < $detail->quantity) {
            $detail->quantity = max(0, $availableQty); // Jika tidak cukup, atur sesuai yang tersedia
        }
    }

    public function saved(TransactionDetail $detail)
    {
        if ($detail->product_id && $detail->transaction) {
            StockHelper::syncTransactionStock($detail->transaction);
        }
        $this->syncIfStockable($detail);
    }

    public function deleted(TransactionDetail $detail)
    {
        if ($detail->product_id && $detail->transaction) {
            StockHelper::syncTransactionStock($detail->transaction);
        }
        $this->syncIfStockable($detail);
    }

    private function syncIfStockable(TransactionDetail $detail): void
    {
        if (!$detail->product_id || !$detail->transaction || !$detail->transaction->branch_id) return;

        // $product = Product::find($detail->product_id);
        // if ($product && !$product->is_non_stock) {
        //     app(SyncQuantityLockService::class)
        //         ->syncQuantityLock($detail->product_id, $detail->transaction->branch_id);
        // }
    }

    private function getCurrentLockedQty(TransactionDetail $detail): int
    {
        $validStatuses = [
            'waiting_consultation',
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

        return TransactionDetail::whereHas('transaction', function ($query) use ($validStatuses, $detail) {
            $query->whereIn('status', $validStatuses);
            $query->where('id', '!=', $detail->transaction_id); // Hindari double counting
        })
            ->where('product_id', $detail->product_id)
            ->sum('quantity');
    }

    public function updating(TransactionDetail $detail)
    {
        $oldQty = $detail->getOriginal('quantity');
        $oldPrice = $detail->getOriginal('price');

        if ($detail->isDirty('quantity') || $detail->isDirty('price')) {
            $detail->sub_total_price = $detail->quantity * $detail->price;
        }
    }

    public function updated(TransactionDetail $detail)
    {
        $transaction = $detail->transaction;

        if ($transaction && $transaction->status && in_array($transaction->status, $this->validStatuses)) {
            if ($detail->product && !$detail->product->is_non_stock) {
                StockHelper::syncStockFromTransaction($transaction);
            }
        }
    }
}
