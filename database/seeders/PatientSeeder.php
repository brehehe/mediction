<?php

namespace Database\Seeders;

use App\Models\Company\Company;
use App\Models\Patient\Patient;
use App\Models\Patient\PatientCompany;
use App\Models\Patient\PatientDetail;
use App\Models\Role\RoleCompany;
use App\Models\Spatie\Role;
use App\Models\User;
use App\Models\User\UserCompanyRole;
use App\Models\User\UserDetail;
use App\Models\User\UserType;
use Carbon\Carbon;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

class PatientSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $this->command->info('🚀 Memulai seeding data pasien dari CSV...');
        $startTime = microtime(true);

        $csvPath = database_path('seeders/csvs/patient.csv');
        if (! File::exists($csvPath)) {
            $this->command->error("File CSV tidak ditemukan: {$csvPath}");

            return;
        }

        $company = Company::first();
        if (! $company) {
            $this->command->error('Company tidak ditemukan. Silakan jalankan CompanySeeder terlebih dahulu.');

            return;
        }

        $role = Role::where('name', 'Pasien')->first();
        if (! $role) {
            $this->command->error('Role Pasien tidak ditemukan di Spatie Role.');

            return;
        }

        $roleCompany = RoleCompany::firstOrCreate([
            'role_id' => $role->uuid,
            'company_id' => $company->id,
        ]);

        $userType = UserType::where('company_id', $company->id)->where('name', 'Umum')->first()
            ?? UserType::where('name', 'Umum')->first()
            ?? UserType::first();

        // Pre-cache existing records to make the process completely non-destructive and idempotent
        $this->command->info('🔍 Memeriksa data yang sudah ada di database...');

        $existingPatients = UserCompanyRole::where('company_id', $company->id)
            ->whereNotNull('medical_record_number')
            ->with(['user.userDetail', 'user.patient'])
            ->get()
            ->mapWithKeys(function ($ucr) {
                $rm = trim($ucr->medical_record_number);
                $name = strtolower(trim($ucr->user?->name ?? ''));

                return [$rm.'|'.$name => $ucr->user];
            })
            ->filter()
            ->all();

        $existingUsernames = User::pluck('username')->filter()->flip()->toArray();

        $maxUserOrder = User::max('order') ?? 0;
        $maxDetailOrder = UserDetail::max('order') ?? 0;
        $maxUcrOrder = UserCompanyRole::max('order') ?? 0;
        $maxPatientOrder = Patient::max('order') ?? 0;
        $maxPatientCompanyOrder = PatientCompany::max('order') ?? 0;
        $maxPatientDetailOrder = PatientDetail::max('order') ?? 0;

        $defaultPassword = Hash::make('12345678');

        $handle = fopen($csvPath, 'r');
        $header = fgetcsv($handle);
        if (! $header) {
            $this->command->error('Header CSV kosong.');
            fclose($handle);

            return;
        }

        $createdCount = 0;
        $repairedCount = 0;
        $skippedCount = 0;
        $rowNumber = 0;

        User::withoutEvents(function () use (
            $handle,
            $header,
            $company,
            $role,
            $roleCompany,
            $userType,
            $defaultPassword,
            &$existingPatients,
            &$existingUsernames,
            &$maxUserOrder,
            &$maxDetailOrder,
            &$maxUcrOrder,
            &$maxPatientOrder,
            &$maxPatientCompanyOrder,
            &$maxPatientDetailOrder,
            &$createdCount,
            &$repairedCount,
            &$skippedCount,
            &$rowNumber
        ) {
            UserDetail::withoutEvents(function () use (
                $handle,
                $header,
                $company,
                $role,
                $roleCompany,
                $userType,
                $defaultPassword,
                &$existingPatients,
                &$existingUsernames,
                &$maxUserOrder,
                &$maxDetailOrder,
                &$maxUcrOrder,
                &$maxPatientOrder,
                &$maxPatientCompanyOrder,
                &$maxPatientDetailOrder,
                &$createdCount,
                &$repairedCount,
                &$skippedCount,
                &$rowNumber
            ) {
                UserCompanyRole::withoutEvents(function () use (
                    $handle,
                    $header,
                    $company,
                    $role,
                    $roleCompany,
                    $userType,
                    $defaultPassword,
                    &$existingPatients,
                    &$existingUsernames,
                    &$maxUserOrder,
                    &$maxDetailOrder,
                    &$maxUcrOrder,
                    &$maxPatientOrder,
                    &$maxPatientCompanyOrder,
                    &$maxPatientDetailOrder,
                    &$createdCount,
                    &$repairedCount,
                    &$skippedCount,
                    &$rowNumber
                ) {
                    Patient::withoutEvents(function () use (
                        $handle,
                        $header,
                        $company,
                        $role,
                        $roleCompany,
                        $userType,
                        $defaultPassword,
                        &$existingPatients,
                        &$existingUsernames,
                        &$maxUserOrder,
                        &$maxDetailOrder,
                        &$maxUcrOrder,
                        &$maxPatientOrder,
                        &$maxPatientCompanyOrder,
                        &$maxPatientDetailOrder,
                        &$createdCount,
                        &$repairedCount,
                        &$skippedCount,
                        &$rowNumber
                    ) {
                        PatientCompany::withoutEvents(function () use (
                            $handle,
                            $header,
                            $company,
                            $role,
                            $roleCompany,
                            $userType,
                            $defaultPassword,
                            &$existingPatients,
                            &$existingUsernames,
                            &$maxUserOrder,
                            &$maxDetailOrder,
                            &$maxUcrOrder,
                            &$maxPatientOrder,
                            &$maxPatientCompanyOrder,
                            &$maxPatientDetailOrder,
                            &$createdCount,
                            &$repairedCount,
                            &$skippedCount,
                            &$rowNumber
                        ) {
                            PatientDetail::withoutEvents(function () use (
                                $handle,
                                $header,
                                $company,
                                $role,
                                $roleCompany,
                                $userType,
                                $defaultPassword,
                                &$existingPatients,
                                &$existingUsernames,
                                &$maxUserOrder,
                                &$maxDetailOrder,
                                &$maxUcrOrder,
                                &$maxPatientOrder,
                                &$maxPatientCompanyOrder,
                                &$maxPatientDetailOrder,
                                &$createdCount,
                                &$repairedCount,
                                &$skippedCount,
                                &$rowNumber
                            ) {
                                $now = Carbon::now();

                                while (($row = fgetcsv($handle)) !== false) {
                                    if (count($row) < count($header)) {
                                        continue;
                                    }

                                    $rowNumber++;
                                    $data = array_combine($header, $row);

                                    $rm = trim($data['No. RM'] ?? '');
                                    $name = trim($data['Nama'] ?? '');
                                    if (empty($name) || empty($rm)) {
                                        continue;
                                    }

                                    // Parse gender
                                    $rawGender = strtolower(trim($data['Jenis Kelamin'] ?? ''));
                                    $gender = match ($rawGender) {
                                        'perempuan', 'female' => 'female',
                                        'laki-laki', 'pria', 'male' => 'male',
                                        default => 'male',
                                    };

                                    // Parse NIK (bersihkan tanda petik awal ')
                                    $rawNik = trim($data['NIK/KIA'] ?? '');
                                    $cleanNik = ltrim($rawNik, "'");
                                    $cleanNik = trim($cleanNik);
                                    $nik = (! empty($cleanNik) && ctype_digit($cleanNik)) ? $cleanNik : null;

                                    // Parse birth date with robust validation (handling 0000-00-00 and year typos)
                                    $rawDob = trim($data['Tanggal Lahir'] ?? '');
                                    $birthDate = null;
                                    if (! empty($rawDob) && $rawDob !== '0000-00-00') {
                                        try {
                                            $parsed = Carbon::parse($rawDob);
                                            if ($parsed->year < 1000 && $parsed->year > 0) {
                                                $parsed->year += 1800; // e.g. 0206 -> 2006
                                            }
                                            if ($parsed->year >= 1800 && $parsed->year <= $now->year) {
                                                $birthDate = $parsed->format('Y-m-d');
                                            }
                                        } catch (\Exception $e) {
                                            $birthDate = null;
                                        }
                                    }

                                    // Parse address
                                    $rawAddress = trim($data['Alamat'] ?? '');
                                    $address = ! empty($rawAddress) ? $rawAddress : null;

                                    // Parse phone (bersihkan karakter non-angka/+, max 15 karakter)
                                    $rawPhone = trim($data['No.HP'] ?? '');
                                    $cleanPhone = preg_replace('/[^0-9+]/', '', $rawPhone);
                                    $phone = ! empty($cleanPhone) ? substr($cleanPhone, 0, 15) : null;

                                    // Parse email (validasi format email)
                                    $rawEmail = strtolower(trim($data['Email'] ?? ''));
                                    $email = filter_var($rawEmail, FILTER_VALIDATE_EMAIL) ? $rawEmail : null;

                                    // Idempotency check: No. RM + nama pasien
                                    $lookupKey = $rm.'|'.strtolower($name);
                                    if (isset($existingPatients[$lookupKey])) {
                                        $existingUser = $existingPatients[$lookupKey];

                                        // Pastikan relasi userDetail dan patient lengkap jika sebelumnya sempat gagal
                                        if ($existingUser && ! $existingUser->userDetail) {
                                            $maxDetailOrder++;
                                            UserDetail::create([
                                                'id' => (string) Str::uuid(),
                                                'user_id' => $existingUser->id,
                                                'identity_card' => $nik,
                                                'administrative_gender' => $gender,
                                                'birth_date' => $birthDate,
                                                'address' => $address,
                                                'country' => 'ID',
                                                'order' => $maxDetailOrder,
                                                'created_at' => $now,
                                                'updated_at' => $now,
                                            ]);
                                            $repairedCount++;
                                        }

                                        if ($existingUser && ! $existingUser->patient) {
                                            $patientId = (string) Str::uuid();
                                            $maxPatientOrder++;
                                            Patient::create([
                                                'id' => $patientId,
                                                'user_id' => $existingUser->id,
                                                'name' => $name,
                                                'gender' => $gender,
                                                'birth_date' => $birthDate,
                                                'identity_card' => $nik,
                                                'identity_card_mother' => false,
                                                'phone' => $phone,
                                                'email' => $email,
                                                'status' => 'active',
                                                'order' => $maxPatientOrder,
                                                'created_at' => $now,
                                                'updated_at' => $now,
                                            ]);

                                            $maxPatientCompanyOrder++;
                                            PatientCompany::create([
                                                'id' => (string) Str::uuid(),
                                                'patient_id' => $patientId,
                                                'company_id' => $company->id,
                                                'order' => $maxPatientCompanyOrder,
                                                'created_at' => $now,
                                                'updated_at' => $now,
                                            ]);

                                            if (! empty($address)) {
                                                $maxPatientDetailOrder++;
                                                PatientDetail::create([
                                                    'id' => (string) Str::uuid(),
                                                    'patient_id' => $patientId,
                                                    'address' => $address,
                                                    'country' => 'ID',
                                                    'order' => $maxPatientDetailOrder,
                                                    'created_at' => $now,
                                                    'updated_at' => $now,
                                                ]);
                                            }
                                            $repairedCount++;
                                        }

                                        $skippedCount++;

                                        continue;
                                    }

                                    // Generate unique username
                                    $cleanRm = strtolower(preg_replace('/[^a-zA-Z0-9]/', '', $rm));
                                    $baseUsername = ! empty($cleanRm) ? $cleanRm : 'patient';
                                    $username = $baseUsername;
                                    if (isset($existingUsernames[$username])) {
                                        $username = $baseUsername.'_'.$rowNumber;
                                    }
                                    $existingUsernames[$username] = true;

                                    $userId = (string) Str::uuid();
                                    $maxUserOrder++;

                                    // 1. Create User
                                    $user = User::create([
                                        'id' => $userId,
                                        'name' => $name,
                                        'username' => $username,
                                        'email' => $email,
                                        'password' => $defaultPassword,
                                        'phone' => $phone,
                                        'company_id' => $company->id,
                                        'user_type_id' => $userType?->id,
                                        'type_user' => 'patient',
                                        'is_head' => false,
                                        'is_active' => true,
                                        'order' => $maxUserOrder,
                                        'email_verified_at' => $now,
                                        'created_at' => $now,
                                        'updated_at' => $now,
                                    ]);

                                    // Assign Spatie Role 'Pasien'
                                    $user->assignRole($role);

                                    // 2. Create UserCompanyRole
                                    $maxUcrOrder++;
                                    UserCompanyRole::create([
                                        'id' => (string) Str::uuid(),
                                        'user_id' => $userId,
                                        'role_id' => $role->uuid,
                                        'role_company_id' => $roleCompany->id,
                                        'company_id' => $company->id,
                                        'medical_record_number' => $rm,
                                        'is_head' => false,
                                        'is_active' => true,
                                        'order' => $maxUcrOrder,
                                        'created_at' => $now,
                                        'updated_at' => $now,
                                    ]);

                                    // 3. Create UserDetail
                                    $maxDetailOrder++;
                                    UserDetail::create([
                                        'id' => (string) Str::uuid(),
                                        'user_id' => $userId,
                                        'identity_card' => $nik,
                                        'administrative_gender' => $gender,
                                        'birth_date' => $birthDate,
                                        'address' => $address,
                                        'country' => 'ID',
                                        'order' => $maxDetailOrder,
                                        'created_at' => $now,
                                        'updated_at' => $now,
                                    ]);

                                    // 4. Create Patient model & relations for compatibility with clinical/OneHealth modules
                                    $patientId = (string) Str::uuid();
                                    $maxPatientOrder++;
                                    Patient::create([
                                        'id' => $patientId,
                                        'user_id' => $userId,
                                        'name' => $name,
                                        'gender' => $gender,
                                        'birth_date' => $birthDate,
                                        'identity_card' => $nik,
                                        'identity_card_mother' => false,
                                        'phone' => $phone,
                                        'email' => $email,
                                        'status' => 'active',
                                        'order' => $maxPatientOrder,
                                        'created_at' => $now,
                                        'updated_at' => $now,
                                    ]);

                                    $maxPatientCompanyOrder++;
                                    PatientCompany::create([
                                        'id' => (string) Str::uuid(),
                                        'patient_id' => $patientId,
                                        'company_id' => $company->id,
                                        'order' => $maxPatientCompanyOrder,
                                        'created_at' => $now,
                                        'updated_at' => $now,
                                    ]);

                                    if (! empty($address)) {
                                        $maxPatientDetailOrder++;
                                        PatientDetail::create([
                                            'id' => (string) Str::uuid(),
                                            'patient_id' => $patientId,
                                            'address' => $address,
                                            'country' => 'ID',
                                            'order' => $maxPatientDetailOrder,
                                            'created_at' => $now,
                                            'updated_at' => $now,
                                        ]);
                                    }

                                    $existingPatients[$lookupKey] = $user;
                                    $createdCount++;

                                    if ($createdCount % 250 === 0) {
                                        $this->command->info("  - Terproses: {$createdCount} pasien baru...");
                                    }
                                }
                            });
                        });
                    });
                });
            });
        });

        fclose($handle);

        $duration = round(microtime(true) - $startTime, 2);
        $this->command->info("✅ Seeding pasien selesai dalam {$duration} detik!");
        $this->command->info("📊 Berhasil ditambahkan: {$createdCount} pasien");
        if ($repairedCount > 0) {
            $this->command->info("🔧 Diperbaiki (detail/patient record yang sempat hilang): {$repairedCount}");
        }
        $this->command->info("⏭️ Dilewati (sudah ada): {$skippedCount} pasien");
    }
}
