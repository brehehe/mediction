<?php

namespace App\Console\Commands;

use App\Models\Transaction\Transaction;
use App\Models\Transaction\TransactionDetail;
use App\Models\Transaction\TransactionPayment;
use App\Models\Transaction\TransactionProduct;
use App\Models\Transaction\TransactionRecipe;
use Carbon\Carbon;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

class DeleteCanceledTransactionsCommand extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'transactions:delete-canceled
                            {--days=0 : Delete canceled transactions created or updated older than X days}
                            {--dry-run : Simulate deletion without deleting data}
                            {--force : Skip confirmation prompt}';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Permanently delete transactions with status canceled and all their associated items from the database';

    /**
     * Execute the console command.
     */
    public function handle(): int
    {
        $days = (int) $this->option('days');
        $isDryRun = (bool) $this->option('dry-run');
        $force = (bool) $this->option('force');

        $query = Transaction::withTrashed()->where('status', 'canceled');

        if ($days > 0) {
            $cutoffDate = Carbon::now()->subDays($days);
            $query->where('updated_at', '<=', $cutoffDate);
        }

        $totalTransactions = $query->count();

        if ($totalTransactions === 0) {
            $this->info('No canceled transactions found matching criteria.');

            return self::SUCCESS;
        }

        $this->info("Found {$totalTransactions} canceled transaction(s) to process.");

        if ($isDryRun) {
            $this->warn('[DRY RUN] Simulation mode active. No data will be deleted.');

            $transactionIds = $query->pluck('id');

            $detailsCount = TransactionDetail::withTrashed()->whereIn('transaction_id', $transactionIds)->count();
            $productsCount = TransactionProduct::whereIn('transaction_id', $transactionIds)->count();
            $recipesCount = TransactionRecipe::withTrashed()->whereIn('transaction_id', $transactionIds)->count();
            $paymentsCount = TransactionPayment::whereIn('transaction_id', $transactionIds)->count();

            $this->table(
                ['Entity', 'Count to Delete'],
                [
                    ['Transactions (Canceled)', $totalTransactions],
                    ['Transaction Details', $detailsCount],
                    ['Transaction Products', $productsCount],
                    ['Transaction Recipes', $recipesCount],
                    ['Transaction Payments', $paymentsCount],
                ]
            );

            return self::SUCCESS;
        }

        if (! $force && ! $this->confirm("Are you sure you want to PERMANENTLY delete {$totalTransactions} canceled transaction(s) and all related items? This action cannot be undone.")) {
            $this->info('Operation canceled.');

            return self::SUCCESS;
        }

        $deletedTransactions = 0;
        $deletedDetails = 0;
        $deletedProducts = 0;
        $deletedRecipes = 0;
        $deletedPayments = 0;

        $bar = $this->output->createProgressBar($totalTransactions);
        $bar->start();

        // Process in chunks of 100 to avoid memory issues
        Transaction::withTrashed()
            ->where('status', 'canceled')
            ->when($days > 0, function ($q) use ($days) {
                $q->where('updated_at', '<=', Carbon::now()->subDays($days));
            })
            ->chunkById(100, function ($transactions) use (&$deletedTransactions, &$deletedDetails, &$deletedProducts, &$deletedRecipes, &$deletedPayments, $bar) {
                foreach ($transactions as $transaction) {
                    DB::transaction(function () use ($transaction, &$deletedTransactions, &$deletedDetails, &$deletedProducts, &$deletedRecipes, &$deletedPayments) {
                        $txId = $transaction->id;

                        // 1. Delete items & details
                        $deletedDetails += TransactionDetail::withTrashed()->where('transaction_id', $txId)->forceDelete();
                        $deletedProducts += TransactionProduct::where('transaction_id', $txId)->delete();
                        $deletedRecipes += TransactionRecipe::withTrashed()->where('transaction_id', $txId)->forceDelete();
                        $deletedPayments += TransactionPayment::withTrashed()->where('transaction_id', $txId)->forceDelete();

                        // 2. Delete packages & action details
                        DB::table('transaction_detail_packages')->where('transaction_id', $txId)->delete();
                        DB::table('transaction_actions')->where('transaction_id', $txId)->delete();
                        DB::table('transaction_action_details')->where('transaction_id', $txId)->delete();
                        DB::table('transaction_proof_of_actions')->where('transaction_id', $txId)->delete();

                        // 3. Delete recipe real details
                        DB::table('transaction_recipe_reals')->where('transaction_id', $txId)->delete();
                        DB::table('transaction_recipe_real_details')->where('transaction_id', $txId)->delete();

                        // 4. Delete diagnoses & ICD codes
                        DB::table('transaction_diagnoses')->where('transaction_id', $txId)->delete();
                        DB::table('transaction_icd10s')->where('transaction_id', $txId)->delete();
                        DB::table('transaction_icd9s')->where('transaction_id', $txId)->delete();
                        DB::table('transaction_primaries')->where('transaction_id', $txId)->delete();
                        DB::table('transaction_secondaries')->where('transaction_id', $txId)->delete();
                        DB::table('supporting_transaction_icd10s')->where('transaction_id', $txId)->delete();

                        // 5. Delete nurses, installments & other transaction details
                        DB::table('transaction_nurses')->where('transaction_id', $txId)->delete();
                        DB::table('transaction_installments')->where('transaction_id', $txId)->delete();
                        DB::table('transaction_conditions')->where('transaction_id', $txId)->delete();
                        DB::table('transaction_physical_examinations')->where('transaction_id', $txId)->delete();
                        DB::table('transaction_references')->where('transaction_id', $txId)->delete();

                        // 6. Delete other references tied to transaction
                        DB::table('allergy_medicines')->where('transaction_id', $txId)->delete();
                        DB::table('encounter_conditions')->where('transaction_id', $txId)->delete();
                        DB::table('encounter_support_conditions')->where('transaction_id', $txId)->delete();

                        // 7. Nullify/delete incentives and control schedules if exist
                        DB::table('user_incentives')->where('transaction_id', $txId)->delete();
                        DB::table('patient_referral_incentives')->where('transaction_id', $txId)->delete();
                        DB::table('promotion_usages')->where('transaction_id', $txId)->delete();
                        DB::table('user_control_schedules')->where('transaction_id', $txId)->update(['transaction_id' => null]);
                        DB::table('finances')->where('transaction_id', $txId)->delete();
                        DB::table('encounters')->where('transaction_id', $txId)->delete();

                        // 8. Permanently delete transaction record
                        $transaction->forceDelete();
                        $deletedTransactions++;
                    });

                    $bar->advance();
                }
            });

        $bar->finish();
        $this->newLine(2);

        $this->info("Successfully deleted {$deletedTransactions} canceled transaction(s) permanently.");
        $this->table(
            ['Entity', 'Deleted Count'],
            [
                ['Transactions (Canceled)', $deletedTransactions],
                ['Transaction Details', $deletedDetails],
                ['Transaction Products', $deletedProducts],
                ['Transaction Recipes', $deletedRecipes],
                ['Transaction Payments', $deletedPayments],
            ]
        );

        Log::info("Command transactions:delete-canceled deleted {$deletedTransactions} canceled transactions from DB.");

        return self::SUCCESS;
    }
}
