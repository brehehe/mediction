<?php

namespace App\Imports;

use App\Models\Account\Account;
use App\Models\PaymentMethod\PaymentMethod;
use Illuminate\Support\Collection;
use Maatwebsite\Excel\Concerns\ToCollection;
use Maatwebsite\Excel\Concerns\WithHeadingRow;

class PaymentMethodMasterImport implements ToCollection, WithHeadingRow
{
    private int $inserted = 0;

    private int $skipped = 0;

    public function __construct(protected ?string $companyId) {}

    public function collection(Collection $collection)
    {
        foreach ($collection as $row) {
            $name = trim($row['nama_metode'] ?? '');
            $code = trim($row['kode'] ?? '');
            $type = trim($row['tipe_feediskon_rupiahpercentage'] ?? 'rupiah');
            $value = floatval($row['nilai_feediskon'] ?? 0);
            $typeAdminFee = trim($row['tipe_admin_fee_rupiahpercentage'] ?? 'rupiah');
            $valueAdminFee = floatval($row['nilai_admin_fee'] ?? 0);
            $accountName = trim($row['nama_rekeningakun'] ?? '');
            $isOffline = trim($row['pembayaran_offline_10'] ?? '0') === '1';
            $isSingle = trim($row['pembayaran_tunggal_10'] ?? '0') === '1';

            if (empty($name) || empty($accountName)) {
                $this->skipped++;

                continue;
            }

            // Find account
            $account = Account::where('name', $accountName)
                ->where('company_id', $this->companyId)
                ->first();

            if (! $account) {
                $this->skipped++;

                continue;
            }

            // Check duplicate
            $exists = PaymentMethod::where('company_id', $this->companyId)
                ->where('name', 'ilike', $name)
                ->exists();

            if ($exists) {
                $this->skipped++;

                continue;
            }

            try {
                PaymentMethod::create([
                    'company_id' => $this->companyId,
                    'name' => $name,
                    'code' => $code ?: null,
                    'type' => $type,
                    'value' => $value,
                    'type_admin_fee' => $typeAdminFee,
                    'value_admin_fee' => $valueAdminFee,
                    'account_id' => $account->id,
                    'is_offline_payment' => $isOffline,
                    'is_single_payment' => $isSingle,
                ]);

                $this->inserted++;
            } catch (\Exception $e) {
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
