<?php

namespace App\Livewire\Admin\Receipt\Recipe;

use App\Models\Transaction\Transaction;
use Livewire\Component;

class AdminReceiptRecipeIndex extends Component
{
    public $transaction_id, $transaction;

    public function mount($transaction_id)
    {
        $this->transaction_id = $transaction_id;
        $this->transaction = Transaction::find($transaction_id);

        if (!$this->transaction) {
            abort(404, 'Transaction not found');
        }
    }

    public function render()
    {
        return view('livewire.admin.receipt.recipe.admin-receipt-recipe-index')
            ->extends('layout.receipt.prescription')
            ->section('content');
    }
}
