<?php

namespace Database\Seeders;

use App\Models\Branch\Branch;
use App\Models\Company\Company;
use App\Models\Product\Product;
use App\Models\Product\ProductExpiredDate;
use App\Models\Product\ProductImportStock;
use App\Models\Product\ProductPrice;
use App\Models\Product\ProductPriceHistory;
use App\Models\Product\ProductStock;
use App\Models\Product\ProductStockHistory;
use App\Models\Product\ProductType;
use App\Models\User;
use App\Services\Product\ProductService;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;
use App\Models\Product\ProductUnit;
use Exception;

class ProductSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $company = Company::first();
        $branch = Branch::where('company_id', $company->id)->first();

        // Baca file product.csv
        $productCsvPath = __DIR__ . '/csvs/product.csv';
        $productData = array_map('str_getcsv', file($productCsvPath));
        $productHeader = array_shift($productData);

        // Proses setiap produk dari CSV
        foreach ($productData as $productRow) {
            $value = array_combine($productHeader, $productRow);

            // Skip jika produk sudah ada
            $product = Product::where('sku_number', $value['sku_number'])
                ->orWhere('name', $value['name'])
                ->first();

            if (!$product) {
                $product = Product::create([
                    'sku_number' => $value['sku_number'],
                    'product_type_id' => ProductType::where('name', $value['tipe_produk'] ?? 'Obat')->first()->id ?? ProductType::where('name', 'Obat')->first()->id,
                    'name' => $value['name'],
                    'company_id' => $company->id,
                    'registration_path' => 'import',
                    'unit_id' => \App\Models\Unit\Unit::where('name', 'Pcs')->first()->id,
                    'normal' => (float)$value['margin'],
                    'is_narcotics' => false,
                ]);
            }

            $quantity = $value['quantity'] ? intval(str_replace(['.', ','], '', $value['quantity'])) : 0;
            $hpp_average = $value['hpp_average'] ? intval((float)str_replace(',', '.', $value['hpp_average'])) : 0;
            $normal = (float)$value['margin'];

            $selling_price = intval($hpp_average + ($hpp_average * $normal / 100));
            $selling_price_recipe = $selling_price; // Default sama dengan selling price

            if ($quantity > 0 && $hpp_average > 0) {
                $productImportStock = ProductImportStock::create([
                    'product_id' => $product->id,
                    'product_type_id' => ProductType::where('name', $value['tipe_produk'] ?? 'Obat')->first()->id ?? ProductType::where('name', 'Obat')->first()->id,
                    'batch_number' => 'BATCH-' . $value['sku_number'],
                    'expired_date' => Carbon::now()->addYears(2)->format('Y-m-d'), // Default 2 tahun dari sekarang
                    'quantity' => $quantity,
                    'hpp_average' => $hpp_average,
                    'selling_price' => $selling_price,
                    'selling_price_recipe' => $selling_price_recipe,
                    'branch_id' => $branch->id,
                    'company_id' => $company->id,
                ]);

                $this->createProductIncrement(
                    $product->id,
                    $quantity,
                    'BATCH-' . $value['sku_number'],
                    Carbon::now()->addYears(2)->format('Y-m-d'),
                    $hpp_average,
                    null,
                    null,
                    null,
                    null,
                    $productImportStock->id
                );

                $this->createProductPrice(
                    $product->id,
                    null,
                    $quantity,
                    $hpp_average,
                    $selling_price,
                    $selling_price_recipe,
                );
            }
        }
    }

    public function createProductIncrement($product_id, $quantity, $batch_number = null, $expired_date = null, $price, $product_unit_id = null, $purchase_order_item_id = null, $transaction_detail_id = null, $transaction_recipe_id = null, $product_import_stock_id = null, $dead_stock_id = null)
    {
        $company = Company::first();
        $branch = Branch::where('company_id', $company->id)->first();

        $product = Product::find($product_id);

        $quantity = $quantity ? intval(str_replace('.', '', $quantity)) : 0;

        $productStock = ProductStock::where('product_id', $product_id)
            ->where('company_id', $company->id)
            ->where('branch_id', $branch->id)
            ->first();

        if ($productStock) {
            if ($product->is_non_stock === false) {
                // Jika produk bukan non-stock, tambahkan kuantitas
                $productStock->quantity += $quantity;
                $productStock->save();
            }
        } else {
            $productStock = new ProductStock();
            $productStock->product_id = $product_id;
            $productStock->branch_id = $branch->id;
            $productStock->company_id = $company->id;
            $productStock->quantity = $quantity;
            $productStock->save();
        }

        if ($batch_number && $expired_date) {
            // Validasi format tanggal expired_date
            try {
                $formattedExpiredDate = Carbon::parse($expired_date)->format('Y-m-d');
            } catch (Exception $e) {
                // Log error atau tambahkan lebih banyak informasi untuk debugging
                throw new Exception("Invalid date format for batch number: {$batch_number} - {$e->getMessage()}");
            }

            $productExpiredDate = ProductExpiredDate::where('product_id', $product_id)
                ->where('branch_id', $branch->id)
                ->where('company_id', $company->id)
                ->where('batch_number', $batch_number)
                ->where('product_stock_id', $productStock->id)
                ->where('expired_date', $formattedExpiredDate)
                ->first();

            if ($productExpiredDate) {
                // Update jumlah stok jika data ditemukan
                $productExpiredDate->quantity += $quantity;
                $productExpiredDate->save();
            } else {
                // Buat data baru jika tidak ditemukan
                ProductExpiredDate::create([
                    'product_stock_id' => $productStock->id,
                    'product_id' => $product_id,
                    'branch_id' => $branch->id,
                    'company_id' => $company->id,
                    'expired_date' => $formattedExpiredDate,
                    'batch_number' => $batch_number,
                    'quantity' => $quantity,
                    'user_id' => User::where('company_id', $company->id)->first()->id,
                ]);
            }
        }

        // Generate code: IN/YYYYMMDD/00001
        $today = date('ymd'); // Tahun 2 digit
        $prefix = 'IN/' . $today . '/';

        $lastHistory = ProductStockHistory::where('code', 'like', $prefix . '%')
            ->where('company_id', $company->id)
            ->where('branch_id', $branch->id)
            ->orderBy('code', 'desc')
            ->first();

        if ($lastHistory && preg_match('/(\d{4})$/', $lastHistory->code, $matches)) {
            $lastNumber = intval($matches[1]);
            $nextNumber = str_pad($lastNumber + 1, 4, '0', STR_PAD_LEFT);
        } else {
            $nextNumber = '0001';
        }

        $code = $prefix . $nextNumber;

        $description = "Barang masuk: {$quantity} unit pada " . date('d-m-Y') . " (Kode: {$code}), harga per unit: {$price}.";

        ProductStockHistory::create([
            'product_id' => $product_id,
            'product_stock_id' => $productStock->id,
            'branch_id' => $branch->id,
            'code' => $code,
            'date' => Carbon::now(),
            'product_unit_id' => $product_unit_id,
            'purchase_order_item_id' => $purchase_order_item_id,
            'transaction_detail_id' => $transaction_detail_id,
            'transaction_recipe_id' => $transaction_recipe_id,
            'product_import_stock_id' => $product_import_stock_id,
            'dead_stock_id' => $dead_stock_id,
            'description' => $description,
            'company_id' => $company->id,
            'quantity' => $quantity,
            'price' => $price,
            'sub_total_price' => $price * $quantity,
            'type' => 'in',
            'user_id' => User::where('company_id', $company->id)->first()->id,
        ]);
    }

    public function createProductPrice($product_id, $product_unit_id = null, $quantity, $hpp_average, $price, $price_recipe)
    {

        $company = Company::first();
        $branch = Branch::where('company_id', $company->id)->first();

        $productPrice = ProductPrice::where('product_id', $product_id)->where('company_id', $company->id)->where('branch_id', $branch->id)->first();

        if ($productPrice) {
            $productPrice->price = $price;
            $productPrice->recipe = $price_recipe;
            $productPrice->hpp_average = $hpp_average;
            $productPrice->is_updated = true;
            $productPrice->save();
        } else {
            $productPrice = new ProductPrice();
            $productPrice->product_id = $product_id;
            $productPrice->branch_id = $branch->id;
            $productPrice->company_id = $company->id;
            $productPrice->price = $price;
            $productPrice->recipe = $price_recipe;
            $productPrice->hpp_average = $hpp_average;
            $productPrice->is_updated = true;
            $productPrice->save();
        }

        ProductPriceHistory::create([
            'product_id' => $product_id,
            'product_price_id' => $productPrice->id,
            'branch_id' => $branch->id,
            'company_id' => $company->id,
            'price' => $hpp_average,
            'quantity' => $quantity,
            'sub_total_price' => $hpp_average * $quantity,
            'hpp_average' => $hpp_average,
            'is_updated' => false,
            'user_id' => User::where('company_id', $company->id)->first()->id,
        ]);
    }
}
