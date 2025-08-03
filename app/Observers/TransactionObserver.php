<?php

namespace App\Observers;

use App\Helpers\StockHelper;
use App\Models\Transaction\Transaction;

class TransactionObserver
{
    protected array $validStatuses = [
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
        'confirmed',
        'completed',
        'canceled',
    ];

    public function created(Transaction $transaction): void
    {
        if ($this->isStockStatus($transaction->status)) {
            StockHelper::updateStockForTransaction($transaction);
        }
    }

    public function updated(Transaction $transaction): void
    {
        $old = $transaction->getOriginal('status');
        $new = $transaction->status;

        $wasAffecting = $this->isStockStatus($old);
        $isAffecting  = $this->isStockStatus($new);

        if ($wasAffecting && !$isAffecting) {
            StockHelper::rollbackStockForTransaction($transaction);
        }

        if (!$wasAffecting && $isAffecting) {
            StockHelper::updateStockForTransaction($transaction);
        }
    }

    public function updating(Transaction $transaction)
    {
        if ($this->isStockStatus($transaction->status)) {
            StockHelper::rollbackStockForTransaction($transaction);
        }
    }

    public function deleted(Transaction $transaction): void
    {
        if ($this->isStockStatus($transaction->status)) {
            StockHelper::rollbackStockForTransaction($transaction);
        }
    }

    public function restored(Transaction $transaction): void {}
    public function forceDeleted(Transaction $transaction): void {}

    protected function isStockStatus(string|null $status): bool
    {
        return in_array($status, ['confirmed', 'completed', 'canceled']); // misal hanya status ini yang kurangi stok
    }
}
