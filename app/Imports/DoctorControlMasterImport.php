<?php

namespace App\Imports;

use App\Models\Location\Location;
use App\Models\User;
use App\Models\User\ControlDoctor;
use Illuminate\Support\Collection;
use Maatwebsite\Excel\Concerns\ToCollection;
use Maatwebsite\Excel\Concerns\WithHeadingRow;

class DoctorControlMasterImport implements ToCollection, WithHeadingRow
{
    private int $inserted = 0;

    private int $skipped = 0;

    public function __construct(protected ?string $companyId) {}

    public function collection(Collection $collection)
    {
        foreach ($collection as $row) {
            $email = trim($row['email_dokter'] ?? '');
            $phone = trim($row['no_telepon_dokter'] ?? '');
            $locationName = trim($row['nama_polilokasi'] ?? '');
            $daysString = trim($row['hari_koma_terpisah_cth_senin_rabu_jumat'] ?? '');
            $startTime = trim($row['jam_mulai_hhmm'] ?? '');
            $endTime = trim($row['jam_selesai_hhmm'] ?? '');
            $maxPatients = intval($row['maksimal_pasien'] ?? 0);
            $isUnlimited = trim($row['kuota_tidak_terbatas_10'] ?? '0') === '1';

            if ((empty($email) && empty($phone)) || empty($locationName) || empty($daysString)) {
                $this->skipped++;

                continue;
            }

            // Find doctor by email first, then fallback to phone
            $user = null;
            if (! empty($email)) {
                $user = User::where('email', $email)
                    ->where('company_id', $this->companyId)
                    ->first();
            }
            if (! $user && ! empty($phone)) {
                $user = User::where('phone', $phone)
                    ->where('company_id', $this->companyId)
                    ->first();
            }

            // Find location
            $location = Location::where('name', $locationName)
                ->where('company_id', $this->companyId)
                ->first();

            if (! $user || ! $location) {
                $this->skipped++;

                continue;
            }

            // Parse days
            $daysArray = array_map('trim', explode(',', $daysString));
            $daysJson = json_encode($daysArray);

            // Check duplicate
            $exists = ControlDoctor::where('company_id', $this->companyId)
                ->where('user_id', $user->id)
                ->where('location_id', $location->id)
                ->where('start_time', $startTime)
                ->where('end_time', $endTime)
                ->exists();

            if ($exists) {
                $this->skipped++;

                continue;
            }

            try {
                ControlDoctor::create([
                    'company_id' => $this->companyId,
                    'user_id' => $user->id,
                    'location_id' => $location->id,
                    'days' => $daysJson,
                    'start_time' => $startTime,
                    'end_time' => $endTime,
                    'max_patients' => $maxPatients,
                    'is_unlimited' => $isUnlimited,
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
