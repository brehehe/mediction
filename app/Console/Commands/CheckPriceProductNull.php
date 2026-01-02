<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Models\Product\ProductPrice;
use Illuminate\Support\Facades\Log;

class CheckPriceProductNull extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'check:price-product-null';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Command description';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $query = ProductPrice::where('price', 0)
            ->where('is_updated', true);

        // Jika tidak ada data → stop
        if (! $query->exists()) {
            return Command::SUCCESS;
        }

        // Jika ada → baru update
        $affected = $query->update([
            'is_updated' => false,
        ]);

        Log::info("CheckPriceProductNull: {$affected} rows updated");
    }

}
