<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Models\Product\ProductPrice;
use App\Models\Product\ProductPriceHistory;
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
        if ($query->count() == 0) {
            return Command::SUCCESS;
        }

        $count = 0;
        foreach ($query->get() as $productPrice) {
            $productPriceHistorys = ProductPriceHistory::where('product_id', $productPrice->product_id)
                ->where('company_id', $productPrice->company_id)
                ->where('branch_id', $productPrice->branch_id)
                ->get();

            Log::info("CheckPriceProductNull: {$productPriceHistorys->count()} rows updated");

            if ($productPriceHistorys->count() > 0) {
                $sumQuantity = $productPriceHistorys->sum('quantity');
                $sumSubTotalPrice = $productPriceHistorys->sum('sub_total_price');

                // Avoid division by zero
                if ($sumQuantity > 0) {
                    $hppAverage = $sumSubTotalPrice / $sumQuantity;
                    $productPrice->hpp_average = $hppAverage;
                }
            }

            $productPrice->is_updated = false;
            $productPrice->save();
            $count++;
        }

        $affected = $count;

        Log::info("CheckPriceProductNull: {$affected} rows updated");
    }

}
