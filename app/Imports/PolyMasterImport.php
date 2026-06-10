<?php

namespace App\Imports;

use App\Models\Location\Location;
use App\service\apiservice;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Maatwebsite\Excel\Concerns\ToCollection;
use Maatwebsite\Excel\Concerns\WithHeadingRow;

class PolyMasterImport implements ToCollection, WithHeadingRow
{
    private int $inserted = 0;

    private int $skipped = 0;

    public function __construct(protected array $companyBranches) {}

    public function collection(Collection $collection)
    {
        $primaryCompanyBranch = $this->companyBranches[0] ?? null;

        if (! $primaryCompanyBranch) {
            return;
        }

        foreach ($collection as $row) {
            $name = trim($row['nama_poli'] ?? '');
            $description = trim($row['deskripsi'] ?? '');
            $status = trim($row['status_activesuspendedinactive'] ?? 'active');
            $mode = trim($row['mode_instancekind'] ?? 'instance');
            $physicalType = trim($row['tipe_fisik_buwicohernrdarea'] ?? 'bu');

            if (empty($name)) {
                $this->skipped++;

                continue;
            }

            // Check duplicate Location Name
            $exists = Location::whereIn('company_id', $this->companyBranches)
                ->where('name', 'ilike', $name)
                ->exists();

            if ($exists) {
                $this->skipped++;

                continue;
            }

            DB::beginTransaction();
            try {
                $location = Location::create([
                    'company_id' => $primaryCompanyBranch,
                    'name' => $name,
                    'slug' => Str::slug($name).'-'.Str::random(5),
                    'description' => $description ?: null,
                    'status' => $status,
                    'mode' => $mode,
                    'physical_type' => $physicalType,
                ]);

                app(apiservice::class)->syncLocation($location);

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
