<?php

namespace Database\Seeders;

use App\Models\Transaction\TransactionDetail;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class ProductCostConsultation extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $company = Company::first();
        $branchId = Branch::where('company_id', $company->id)->first()->id;

        $productTypeId = ProductType::where('name', 'Jasa')->first()->id;
        $defaultUnit = $this->units['Pcs'] ?? null;

        $product = Product::create([
            'company_id' => $company->id,
            'name' => 'Biaya Konsultasi',
            'description' => 'Biaya Konsultasi',
            'product_type_id' => $productTypeId,
            'registration_path' => 'import',
            'unit_id' => $defaultUnit->id,
            'is_narcotics' => false,
            'is_non_stock' => true,
        ]);

        ProductPrice::create([
            'product_id' => $product->id,
            'company_id' => $company->id,
            'branch_id' => $branchId,
            'hpp_average' => 0, // Biaya Konsultasi tidak memiliki HPP
            'price' => 0, // Biaya Konsultasi tidak memiliki harga
            'is_updated' => false,
        ]);

        $transaction = TransactionDetail::where('company_id', $company->id)
            ->whereNull('product_id')->where('name', 'Biaya Konsultasi')
            ->get();

        foreach ($transaction as $item) {
            $item->product_id = $product->id;
            $item->save();
        }
    }
}
