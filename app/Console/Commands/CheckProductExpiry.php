<?php

namespace App\Console\Commands;

use App\Models\Notification;
use App\Models\Product\ProductExpiredDate;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Log;

class CheckProductExpiry extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'check:product-expiry {--days=30 : Days before expiry to warn}';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Check products nearing expiry and create notifications';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $daysWarning = (int) $this->option('days');
        $this->info("Checking products expiring within {$daysWarning} days...");

        // Get products expiring within specified days
        $expiringProducts = ProductExpiredDate::whereBetween('expired_date', [
                now(),
                now()->addDays($daysWarning)
            ])
            ->whereHas('product')
            ->with(['product.company', 'product'])
            ->get();

        $notificationCount = 0;

        foreach ($expiringProducts as $expired) {
            if (!$expired->product) {
                continue;
            }

            $daysUntilExpiry = now()->diffInDays($expired->expired_date, false);

            // Skip if already expired (negative days)
            if ($daysUntilExpiry < 0) {
                continue;
            }

            // Check if notification already exists for this product-batch combination today
            $existingNotification = Notification::where('type', 'product_expiry')
                ->where('data->product_id', $expired->product_id)
                ->where('data->batch_number', $expired->batch_number)
                ->whereDate('created_at', today())
                ->first();

            if ($existingNotification) {
                continue; // Skip if already notified today
            }

            try {
                Notification::create([
                    'company_id' => $expired->product->company_id,
                    'branch_id' => null, // Company-wide notification
                    'type' => 'product_expiry',
                    'title' => 'Produk Akan Kadaluarsa',
                    'message' => sprintf(
                        '%s (Batch: %s) akan kadaluarsa dalam %d hari (tanggal: %s)',
                        $expired->product->name,
                        $expired->batch_number ?? '-',
                        $daysUntilExpiry,
                        $expired->expired_date->format('d/m/Y')
                    ),
                    'data' => [
                        'product_id' => $expired->product_id,
                        'product_name' => $expired->product->name,
                        'expired_date' => $expired->expired_date->format('Y-m-d'),
                        'batch_number' => $expired->batch_number,
                        'days_until_expiry' => $daysUntilExpiry,
                    ],
                    'is_read' => false,
                ]);

                $notificationCount++;

            } catch (\Exception $e) {
                Log::error('Failed to create expiry notification', [
                    'product_id' => $expired->product_id,
                    'error' => $e->getMessage()
                ]);
            }
        }

        $this->info("Created {$notificationCount} expiry notifications.");
        Log::info("CheckProductExpiry completed", [
            'total_checked' => $expiringProducts->count(),
            'notifications_created' => $notificationCount
        ]);

        return Command::SUCCESS;
    }
}
