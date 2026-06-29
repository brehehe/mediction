<?php

namespace App\Imports;

use App\Models\Doctor\Doctor;
use App\Models\Practitiont\Practitioner;
use App\Models\Role\RoleCompany;
use App\Models\User;
use App\Models\User\UserCompanyRole;
use App\Models\User\UserDetail;
use App\Models\User\UserPrice;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Maatwebsite\Excel\Concerns\ToCollection;
use Maatwebsite\Excel\Concerns\WithHeadingRow;

class DoctorMasterImport implements ToCollection, WithHeadingRow
{
    private int $inserted = 0;

    private int $skipped = 0;

    public function __construct(protected ?string $companyId) {}

    public function collection(Collection $collection)
    {
        $roleId = RoleCompany::where('company_id', $this->companyId)
            ->whereHas('role', function ($query) {
                $query->where('name', 'Dokter');
            })
            ->value('id');

        foreach ($collection as $row) {
            $name = trim($row['nama'] ?? '');
            $username = trim($row['username'] ?? '');
            $email = trim($row['email'] ?? '');
            $phone = trim($row['no_telepon'] ?? '');
            $nik = trim($row['nik'] ?? '');
            $sipNumber = trim($row['no_sip'] ?? '');
            $specialization = trim($row['spesialisasi'] ?? '');
            $doctorType = trim($row['jenis_dokter'] ?? 'general');
            $type = trim($row['tipe_dokter_inout'] ?? 'in');
            $isActive = trim($row['status_aktif_10'] ?? '1') === '1';
            $referralPercentage = floatval($row['persentase_rujukan'] ?? 0);
            $priceDoctor = intval($row['tarif_dokter_rp'] ?? 0);
            $incentiveDoctor = intval($row['insentif_dokter_rp'] ?? 0);
            $typeIncentiveDoctor = trim($row['tipe_insentif_dokter_rupiahpercentage'] ?? 'rupiah');
            $incentiveNurse = intval($row['insentif_perawat_rp'] ?? 0);
            $typeIncentiveNurse = trim($row['tipe_insentif_perawat_rupiahpercentage'] ?? 'rupiah');
            $address = trim($row['alamat'] ?? '');
            $gender = trim($row['jenis_kelamin_malefemale'] ?? 'male');

            if (empty($name) || empty($phone)) {
                $this->skipped++;

                continue;
            }

            // Check duplicates
            $exists = User::where('company_id', $this->companyId)
                ->where(function ($q) use ($username, $email, $phone) {
                    if (! empty($username)) {
                        $q->orWhere('username', $username);
                    }
                    if (! empty($email)) {
                        $q->orWhere('email', $email);
                    }
                    $q->orWhere('phone', $phone);
                })
                ->exists();

            if ($exists) {
                $this->skipped++;

                continue;
            }

            if (! empty($nik)) {
                $nikExists = UserDetail::where('identity_card', $nik)->exists();
                if ($nikExists) {
                    $this->skipped++;

                    continue;
                }
            }

            DB::beginTransaction();
            try {
                // Create User
                $user = User::create([
                    'name' => $name,
                    'username' => $username ?: strtolower(str_replace(' ', '', $name)).rand(100, 999),
                    'email' => $email ?: null,
                    'phone' => $phone,
                    'password' => Hash::make('12345678'),
                    'company_id' => $this->companyId,
                    'type_user' => 'employee',
                    'is_active' => $isActive,
                ]);

                // User Detail
                UserDetail::create([
                    'user_id' => $user->id,
                    'identity_card' => $nik ?: null,
                    'address' => $address,
                    'administrative_gender' => $gender,
                    'referral_percentage' => $referralPercentage,
                    'sip_number' => $sipNumber ?: null,
                    'specialization' => $specialization ?: null,
                    'doctor_type' => $doctorType,
                    'type' => $type,
                ]);

                // Doctor model
                Doctor::create([
                    'user_id' => $user->id,
                    'name' => $name,
                    'specialization' => $specialization ?: null,
                    'type' => 'internal',
                    'company_id' => $this->companyId,
                ]);

                // Practitioner model
                Practitioner::create([
                    'user_id' => $user->id,
                ]);

                // User Prices
                UserPrice::create([
                    'user_id' => $user->id,
                    'company_id' => $this->companyId,
                    'price_doctor' => $priceDoctor,
                    'incentive_doctor' => $incentiveDoctor,
                    'type_incentive_doctor' => $typeIncentiveDoctor,
                    'incentive_nurse' => $incentiveNurse,
                    'type_incentive_nurse' => $typeIncentiveNurse,
                ]);

                // Role Company
                if ($roleId) {
                    UserCompanyRole::create([
                        'user_id' => $user->id,
                        'company_id' => $this->companyId,
                        'role_company_id' => $roleId,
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
