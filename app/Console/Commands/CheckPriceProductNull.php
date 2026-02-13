<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Models\Product\ProductPrice;
use App\Models\Product\ProductPriceHistory;
use App\Models\PurchaseOrder\PurchaseOrderItem;
use App\Models\PurchaseRequisition\PurchaseRequisitionItem;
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

        Log::info("Cek Proses Product price Hpp dan price 0 : {$query->count()} rows found");

        $count = 0;
        foreach ($query->get() as $productPrice) {
            $productPriceHistorys = ProductPriceHistory::where('product_id', $productPrice->product_id)
                // ->where('company_id', $productPrice->company_id)
                ->get();

            Log::info("Product {$productPrice->product->name} - ProductPriceHistory: {$productPriceHistorys->count()} rows");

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

            if ($sumQuantity <= 0) {
                $purchaseRequisitionItems = PurchaseRequisitionItem::where('product_id', $productPrice->product_id)
                    ->where('company_id', $productPrice->company_id)
                    ->get();
                
                if ($purchaseRequisitionItems->count() > 0) {
                    foreach ($purchaseRequisitionItems as $item) {
                        if ($item->purchaseOrderItem) {
                            $sumQuantity += $item->quantity;
                            $sumSubTotalPrice += $item->purchaseOrderItem->sub_total;
                        }
                    }

                    if ($sumQuantity > 0) {
                        $hppAverage = $sumSubTotalPrice / $sumQuantity;
                        $productPrice->hpp_average = $hppAverage;
                    }
                }
            }

            Log::info($productPrice->product->name . " - HPP Average: " . $productPrice->hpp_average . " - Price: " . $productPrice->price . " - quantity: " . $sumQuantity . " - sub_total_price: " . $sumSubTotalPrice);

            if ($sumQuantity <= 0) {
                Log::info("Deleted ProductPrice for " . $productPrice->product->name);
                $productPrice->delete();
            } else {
                $productPrice->is_updated = false;
                $productPrice->save();
            }

            $count++;
        }

        $affected = $count;

        Log::info("CheckPriceProductNull: {$affected} rows updated");
    }

}
