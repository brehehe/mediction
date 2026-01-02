<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Models\Product\ProductPrice;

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
        $productPriceProductNull = ProductPrice::where('price', 0)->where('is_updated',true)->get();

        foreach ($productPriceProductNull as $price) {
            Log::info($price);
            $price->update([
                'is_updated' => false,
            ]);
        }
    }
}
