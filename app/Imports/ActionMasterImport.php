<?php

namespace App\Imports;

use App\Models\Branch\Branch;
use App\Models\Product\Product;
use App\Models\Product\ProductPrice;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;
use Maatwebsite\Excel\Concerns\ToCollection;
use Maatwebsite\Excel\Concerns\WithHeadingRow;

class ActionMasterImport implements ToCollection, WithHeadingRow
{
    private int $inserted = 0;

    private int $skipped = 0;

    public function __construct(protected ?string $companyId, protected ?string $productTypeId) {}

    public function collection(Collection $collection)
    {
        $branchId = Branch::where('company_id', $this->companyId)->first()->id ?? null;

        foreach ($collection as $row) {
            $name = trim($row['nama_tindakan'] ?? '');
            $description = trim($row['deskripsi'] ?? '');
            $hppAverage = intval($row['hpp_rata_rata_rp'] ?? 0);
            $price = intval($row['tarif_jasa_rp'] ?? 0);
            $typeIncentiveDoctor = trim($row['tipe_insentif_dokter_rupiahpercentage'] ?? 'rupiah');
            $incentiveDoctor = intval($row['insentif_dokter_rp'] ?? 0);
            $typeIncentiveNurse = trim($row['tipe_insentif_perawat_rupiahpercentage'] ?? 'rupiah');
            $incentiveNurse = intval($row['insentif_perawat_rp'] ?? 0);

            if (empty($name)) {
                $this->skipped++;

                continue;
            }

            DB::beginTransaction();
            try {
                $product = Product::where('product_type_id', $this->productTypeId)
                    ->where('company_id', $this->companyId)
                    ->where('name', 'ilike', $name)
                    ->first();

                if ($product) {
                    $product->update([
                        'description' => $description ?: null,
                        'type_incentive_nurse' => $typeIncentiveNurse,
                        'type_incentive_doctor' => $typeIncentiveDoctor,
                        'incentive_nurse' => $incentiveNurse,
                        'incentive_doctor' => $incentiveDoctor,
                    ]);

                    ProductPrice::updateOrCreate(
                        [
                            'product_id' => $product->id,
                            'company_id' => $this->companyId,
                            'branch_id' => $branchId,
                        ],
                        [
                            'hpp_average' => $hppAverage,
                            'price' => $price,
                            'is_updated' => true,
                        ]
                    );
                } else {
                    $product = Product::create([
                        'name' => $name,
                        'description' => $description ?: null,
                        'product_type_id' => $this->productTypeId,
                        'company_id' => $this->companyId,
                        'is_non_stock' => true,
                        'branch_id' => $branchId,
                        'type_incentive_nurse' => $typeIncentiveNurse,
                        'type_incentive_doctor' => $typeIncentiveDoctor,
                        'incentive_nurse' => $incentiveNurse,
                        'incentive_doctor' => $incentiveDoctor,
                    ]);

                    ProductPrice::create([
                        'product_id' => $product->id,
                        'company_id' => $this->companyId,
                        'branch_id' => $branchId,
                        'hpp_average' => $hppAverage,
                        'price' => $price,
                        'is_updated' => true,
                    ]);
                }

                DB::commit();
                $this->inserted++;
            } catch (\Exception $e) {
                DB::rollBack();
                $this->skipped++;
            }
        }
    }

    public function getCounts(): array
    {
        return [
            'inserted' => $this->inserted,
            'skipped' => $this->skipped,
        ];
    }
}
