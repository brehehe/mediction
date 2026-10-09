<?php

namespace App\Console\Commands;

use App\Models\Transaction\Transaction;
use Illuminate\Console\Command;

class ReconcilePendingPayments extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'app:reconcile-pending-payments {--dry-run : Only show changes without saving}';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Check and reconcile is_pending_payment and status_payment inconsistencies in transactions';

    /**
     * Execute the console command.
     */
    public function handle(): int
    {
        $dryRun = $this->option('dry-run');
        if ($dryRun) {
            $this->info('[DRY RUN] Running in dry-run mode. No changes will be saved to the database.');
        }

        // Case 1: Unpaid/Partial transactions (remaining_bill > 0)
        $unpaidTransactions = Transaction::where('remaining_bill', '>', 0)->get();
        $inconsistentUnpaid = collect();

        foreach ($unpaidTransactions as $transaction) {
            $expectedStatusPayment = ($transaction->payment_amount > 0) ? 'partial' : 'draft';
            if ($transaction->is_pending_payment != 1 || $transaction->status_payment !== $expectedStatusPayment) {
                $inconsistentUnpaid->push($transaction);
            }
        }

        $this->info("Found {$inconsistentUnpaid->count()} unpaid/partial transactions with inconsistent flags:");
        foreach ($inconsistentUnpaid as $transaction) {
            $expectedStatusPayment = ($transaction->payment_amount > 0) ? 'partial' : 'draft';
            $this->line(sprintf(
                '- TRX: %s | Bill: %s | Paid: %s | Remaining: %s | Current Status: %s | Expected Status: %s',
                $transaction->code,
                number_format($transaction->grand_total_price, 2),
                number_format($transaction->payment_amount, 2),
                number_format($transaction->remaining_bill, 2),
                $transaction->status_payment ?? 'null',
                $expectedStatusPayment
            ));

            if (! $dryRun) {
                $transaction->is_pending_payment = 1;
                $transaction->status_payment = $expectedStatusPayment;
                $transaction->save();
            }
        }

        $this->newLine();

        // Case 2: Paid transactions (remaining_bill <= 0) but marked as pending
        $inconsistentPaid = Transaction::where('remaining_bill', '<=', 0)
            ->where('is_pending_payment', 1)
            ->get();

        $this->info("Found {$inconsistentPaid->count()} paid transactions still marked as pending:");
        foreach ($inconsistentPaid as $transaction) {
            $this->line(sprintf(
                '- TRX: %s | Bill: %s | Paid: %s | Remaining: %s | Current Status: %s | Expected Status: paid',
                $transaction->code,
                number_format($transaction->grand_total_price, 2),
                number_format($transaction->payment_amount, 2),
                number_format($transaction->remaining_bill, 2),
                $transaction->status_payment ?? 'null'
            ));

            if (! $dryRun) {
                $transaction->is_pending_payment = 0;
                $transaction->status_payment = 'paid';
                if ($transaction->status === 'process') {
                    $transaction->status = 'completed';
                }
                $transaction->save();
            }
        }

        $this->newLine();
        $this->info('Reconciliation finished.');

        return Command::SUCCESS;
    }
}
