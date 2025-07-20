<?php

namespace App\Observers\Transaction;

use App\Helpers\AlertHelper;
use App\Models\Branch\Branch;
use App\Models\Product\ProductStock;
use App\Models\Transaction\TransactionDetail;
use App\Services\Product\syncQuantityLockService;

class TransactionDetailObserver
{
    /**
     * Handle the TransactionDetail "created" event.
     */
    public function created(TransactionDetail $transactionDetail): void
    {
        //
    }

    /**
     * Handle the TransactionDetail "updated" event.
     */
    public function updated(TransactionDetail $transactionDetail): void
    {
        //
    }

    // /**
    //  * Handle the TransactionDetail "deleted" event.
    //  */
    // public function deleted(TransactionDetail $transactionDetail): void
    // {
    //     //
    // }

    /**
     * Handle the TransactionDetail "restored" event.
     */
    public function restored(TransactionDetail $transactionDetail): void
    {
        //
    }

    /**
     * Handle the TransactionDetail "force deleted" event.
     */
    public function forceDeleted(TransactionDetail $transactionDetail): void
    {
        //
    }

    public function saving(TransactionDetail $detail)
    {
        $stock = ProductStock::where('product_id', $detail->product_id)
            ->where('branch_id', $detail->transaction->branch_id)
            ->lockForUpdate()
            ->first();

        if (!$stock) {
            return AlertHelper::error('Gagal', 'Stok tidak ditemukan.');
            // throw new \Exception('Stok tidak ditemukan.');
        }

        // Hitung total yang sudah lock (kecuali current detail)
        $lockedQty = $this->getCurrentLockedQty($detail) - ($detail->exists ? $detail->getOriginal('quantity') : 0);

        $availableQty = $stock->quantity - $lockedQty;

        if ($availableQty < $detail->quantity) {
            return AlertHelper::error('Gagal', "Stok tidak mencukupi. Sisa hanya $availableQty");
            // throw new \Exception("Stok tidak mencukupi. Sisa hanya $availableQty");
        }
    }

    /**
     * Setelah disimpan
     */
    public function saved(TransactionDetail $detail)
    {
        // Panggil service untuk update quantity_lock dan quantity_real
        app(SyncQuantityLockService::class)->syncQuantityLock($detail->product_id, $detail->transaction->branch_id);
    }

    /**
     * Setelah dihapus
     */
    public function deleted(TransactionDetail $detail)
    {
        app(SyncQuantityLockService::class)->syncQuantityLock($detail->product_id, $detail->transaction->branch_id);
    }

    private function getCurrentLockedQty(TransactionDetail $detail)
    {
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

        return TransactionDetail::whereHas('transaction', function ($query) use ($validStatuses, $detail) {
            $query->whereIn('status', $validStatuses)
                ->where('branch_id', $detail->transaction->branch_id);
        })
            ->where('product_id', $detail->product_id)
            ->sum('quantity');
    }
}
