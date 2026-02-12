<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Models\Product\ProductPrice;
use App\Models\Product\ProductPriceHistory;
use App\Models\PurchaseOrder\PurchaseOrderItem;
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
        $query = ProductPrice::where('price', 0)->whereHas('product', function ($q) {
            $q->where('is_non_stock', false);
        });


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

            Log::info("ProductPriceHistory: {$productPriceHistorys->count()} rows");

            Log::info($productPrice->product->name);

            $sumQuantity = 0;
            $sumSubTotalPrice = 0;

            if ($productPriceHistorys->count() > 0) {
                $sumQuantity = $productPriceHistorys->sum('quantity');
                $sumSubTotalPrice = $productPriceHistorys->sum('sub_total_price');

                // Avoid division by zero
                if ($sumQuantity > 0) {
                    $hppAverage = $sumSubTotalPrice / $sumQuantity;
                    $productPrice->hpp_average = $hppAverage;
                }
            }

            if ($sumQuantity <= 0) {
                $purchaseOrderItems = PurchaseOrderItem::where('product_id', $productPrice->product_id)
                    ->where('company_id', $productPrice->company_id)
                    ->get();

                if ($purchaseOrderItems->count() > 0) {
                    $sumQuantity = $purchaseOrderItems->sum('quantity');
                    $sumSubTotalPrice = $purchaseOrderItems->sum('sub_total');

                    if ($sumQuantity > 0) {
                        $hppAverage = $sumSubTotalPrice / $sumQuantity;
                        $productPrice->hpp_average = $hppAverage;
                    }
                }
            }

            Log::info($productPrice->product->name . " - HPP Average: " . $productPrice->hpp_average . " - Price: " . $productPrice->price . " - quantity: " . $sumQuantity . " - sub_total_price: " . $sumSubTotalPrice);


            $productPrice->is_updated = false;
            $productPrice->save();
            $count++;
        }

        $affected = $count;

        Log::info("CheckPriceProductNull: {$affected} rows updated");
    }

}
