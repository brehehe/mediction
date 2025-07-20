<?php

namespace App\Observers\Transaction;

use App\Models\Branch\Branch;
use App\Models\Transaction\TransactionRecipe;
use App\Services\Product\syncQuantityLockService;

class TransactionRecipeObserver
{
    /**
     * Handle the TransactionRecipe "created" event.
     */
    public function created(TransactionRecipe $transactionRecipe): void
    {
        //
    }

    /**
     * Handle the TransactionRecipe "updated" event.
     */
    public function updated(TransactionRecipe $transactionRecipe): void
    {
        //
    }

    /**
     * Handle the TransactionRecipe "deleted" event.
     */
    public function deleted(TransactionRecipe $transactionRecipe): void
    {
        //
    }

    /**
     * Handle the TransactionRecipe "restored" event.
     */
    public function restored(TransactionRecipe $transactionRecipe): void
    {
        //
    }

    /**
     * Handle the TransactionRecipe "force deleted" event.
     */
    public function forceDeleted(TransactionRecipe $transactionRecipe): void
    {
        //
    }

    public function saved(TransactionRecipe $recipe)
    {
        $branch = Branch::first();
        app(syncQuantityLockService::class)->syncQuantityLock($recipe->product_id, $branch->id);
    }
}
