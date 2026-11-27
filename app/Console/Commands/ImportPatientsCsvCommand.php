<?php

namespace App\Console\Commands;

use App\Models\Role\RoleCompany;
use App\Models\Spatie\Role;
use App\Models\User;
use App\Models\User\UserCompanyRole;
use App\Models\User\UserDetail;
use App\Models\User\UserType;
use App\Traits\Console\ReadsImportCsv;
use Carbon\Carbon;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

class ImportPatientsCsvCommand extends Command
{
    use ReadsImportCsv;

    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'import:patients-csv
        {file=public/xlsx/grahainterna/csv/pasien.csv : Path to CSV file}
        {--company-id= : Target company UUID (defaults to main/first company)}
        {--user-type=Umum : Default user type name}
        {--dry-run : Validate and preview without writing to database}';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Import patient master data from CSV into users, user_details, and user_company_roles';

    /**
     * Execute the console command.
     */
    public function handle(): int
    {
        $filePath = $this->resolvePath((string) $this->argument('file'));
        if (! File::exists($filePath)) {
            $this->error("File CSV tidak ditemukan: {$filePath}");

            return self::FAILURE;
        }

        $company = $this->resolveCompany($this->option('company-id'));
        if (! $company) {
            $this->error('Data company tidak ditemukan.');

            return self::FAILURE;
        }

        $pasienRole = Role::where('name', 'Pasien')->first();
        if (! $pasienRole) {
            $this->error("Role 'Pasien' tidak ditemukan di tabel roles.");

            return self::FAILURE;
        }

        $userTypeName = (string) $this->option('user-type');
        $userType = UserType::where('company_id', $company->id)
            ->whereRaw('LOWER(name) = ?', [mb_strtolower($userTypeName)])
            ->first()
            ?? UserType::where('company_id', $company->id)->first();

        $dryRun = (bool) $this->option('dry-run');
        if ($dryRun) {
            $this->warn('DRY RUN MODE - Tidak ada data yang disimpan ke database.');
        }

        $rows = $this->readCsvRows($filePath);
        if ($rows === null) {
            $this->error('Gagal membaca header/isi CSV.');

            return self::FAILURE;
        }

        $this->info("Mengimpor pasien untuk company: {$company->name} ({$company->id})");
        $this->info('Total baris CSV: '.count($rows));

        $roleCompany = $dryRun
            ? null
            : RoleCompany::firstOrCreate([
                'role_id' => $pasienRole->uuid,
                'company_id' => $company->id,
            ]);

        $defaultPasswordHash = $dryRun ? '' : Hash::make('12345678');
        $detailOrder = $dryRun ? 0 : (int) (UserDetail::max('order') ?? 0);

        $stats = [
            'created' => 0,
            'updated' => 0,
            'skipped' => 0,
            'errors' => 0,
        ];

        $bar = $this->output->createProgressBar(count($rows));
        $bar->start();

        foreach ($rows as $index => $row) {
            try {
                $payload = $this->mapRow($row);
                if (! $payload) {
                    $stats['skipped']++;
                    $bar->advance();

                    continue;
                }

                $existingCompanyRole = $payload['mrn'] !== null
                    ? UserCompanyRole::where('company_id', $company->id)
                        ->where('role_id', $pasienRole->uuid)
                        ->where('medical_record_number', $payload['mrn'])
                        ->first()
                    : null;

                if ($dryRun) {
                    if ($existingCompanyRole) {
                        $stats['updated']++;
                    } else {
                        $stats['created']++;
                    }
                    $bar->advance();

                    continue;
                }

                DB::transaction(function () use (
                    $payload,
                    $existingCompanyRole,
                    $company,
                    $pasienRole,
                    $roleCompany,
                    $userType,
                    $defaultPasswordHash,
                    &$detailOrder,
                    &$stats
                ): void {
                    if ($existingCompanyRole && $existingCompanyRole->user) {
                        $user = $existingCompanyRole->user;
                        $user->update([
                            'name' => $payload['name'],
                            'phone' => $payload['phone'],
                            'user_type_id' => $user->user_type_id ?? $userType?->id,
                            'type_user' => 'patient',
                            'is_active' => $payload['is_active'],
                        ]);
                        $stats['updated']++;
                    } else {
                        $user = User::create([
                            'name' => $payload['name'],
                            'phone' => $payload['phone'],
                            'password' => $defaultPasswordHash,
                            'user_type_id' => $userType?->id,
                            'company_id' => $company->id,
                            'type_user' => 'patient',
                            'is_head' => false,
                            'is_active' => $payload['is_active'],
                            'email_verified_at' => $payload['registered_at'],
                            'created_at' => $payload['registered_at'],
                            'updated_at' => now(),
                        ]);
                        $stats['created']++;
                    }

                    if (! $user->hasRole($pasienRole->name)) {
                        $user->assignRole($pasienRole->name);
                    }

                    $detail = UserDetail::firstOrNew(['user_id' => $user->id]);
                    if (! $detail->exists) {
                        $detail->id = (string) Str::orderedUuid();
                        $detail->order = ++$detailOrder;
                    }
                    $detail->fill([
                        'identity_card' => $payload['identity_card'],
                        'blood_group' => $payload['blood_group'],
                        'administrative_gender' => $payload['gender'],
                        'birth_date' => $payload['birth_date'],
                        'address' => $payload['address'],
                    ]);
                    // Skip UserDetail::saved() so bulk CLI imports do not trigger per-row SatuSehat region lookups or premature DB::commit().
                    UserDetail::withoutEvents(fn () => $detail->save());

                    $mrn = $payload['mrn'] ?? $this->generateFallbackMrn($company->id);
                    UserCompanyRole::updateOrCreate(
                        [
                            'user_id' => $user->id,
                            'company_id' => $company->id,
                            'role_id' => $pasienRole->uuid,
                            'role_company_id' => $roleCompany->id,
                        ],
                        [
                            'medical_record_number' => $mrn,
                            'is_head' => false,
                            'is_active' => $payload['is_active'],
                        ]
                    );
                });
            } catch (\Throwable $e) {
                $stats['errors']++;
                $this->newLine();
                $this->error('Baris '.($index + 2).": {$e->getMessage()}");
            }

            $bar->advance();
        }

        $bar->finish();
        $this->newLine(2);

        $this->table(
            ['Created', 'Updated', 'Skipped', 'Errors'],
            [[$stats['created'], $stats['updated'], $stats['skipped'], $stats['errors']]]
        );

        return $stats['errors'] > 0 ? self::FAILURE : self::SUCCESS;
    }

    /**
     * @param  array<string, string>  $row
     * @return array<string, mixed>|null
     */
    protected function mapRow(array $row): ?array
    {
        $name = trim((string) ($row['nama'] ?? ''));
        if ($name === '') {
            return null;
        }

        $mrnRaw = trim((string) ($row['no rm'] ?? ''));
        $phoneRaw = trim((string) ($row['no hp'] ?? ''));
        $nikRaw = trim((string) ($row['no identitas'] ?? ''));
        $bloodRaw = trim((string) ($row['gol. darah'] ?? ''));
        $addressRaw = trim((string) ($row['alamat'] ?? ''));

        return [
            'mrn' => ($mrnRaw !== '' && $mrnRaw !== '-') ? $mrnRaw : null,
            'name' => $name,
            'gender' => $this->normalizeGender((string) ($row['jenis kelamin'] ?? '')),
            'phone' => $this->normalizePhone($phoneRaw),
            'identity_card' => ($nikRaw !== '' && $nikRaw !== '-') ? $nikRaw : null,
            'birth_date' => $this->parseBirthDate((string) ($row['tanggal lahir'] ?? '')),
            'blood_group' => ($bloodRaw !== '' && $bloodRaw !== '-') ? $bloodRaw : null,
            'address' => ($addressRaw !== '' && $addressRaw !== '-') ? $addressRaw : null,
            'registered_at' => $this->parseRegisteredAt((string) ($row['tanggal daftar'] ?? '')),
            'is_active' => $this->normalizeActive((string) ($row['aktif'] ?? 'Iya')),
        ];
    }

    protected function normalizePhone(string $value): ?string
    {
        $clean = trim($value);
        if ($clean === '' || $clean === '-' || preg_match('/[a-zA-Z]{2,}/', $clean)) {
            return null;
        }

        $parts = preg_split('/[,\/;]/', $clean);
        $first = trim((string) ($parts[0] ?? ''));
        $digits = preg_replace('/\D/', '', $first) ?? '';

        if (strlen($digits) < 7) {
            return null;
        }

        if (str_starts_with($digits, '62')) {
            $digits = '0'.substr($digits, 2);
        }

        return substr($digits, 0, 15);
    }

    protected function normalizeGender(string $value): ?string
    {
        return match (mb_strtolower(trim($value))) {
            'pria', 'laki-laki', 'l', 'male' => 'male',
            'wanita', 'perempuan', 'p', 'female' => 'female',
            default => null,
        };
    }

    protected function normalizeActive(string $value): bool
    {
        return ! in_array(mb_strtolower(trim($value)), ['tidak', 'tidak aktif', 'nonaktif', '0', 'false', 'no'], true);
    }

    protected function parseBirthDate(string $value): ?string
    {
        $clean = trim($value);
        if ($clean === '' || $clean === '-' || str_contains($clean, '#')) {
            return null;
        }

        foreach (['d-m-Y', 'Y-m-d', 'd/m/Y'] as $format) {
            $parsed = Carbon::createFromFormat("!{$format}", $clean);
            if ($parsed !== false && $parsed->format($format) === $clean) {
                return $parsed->format('Y-m-d');
            }
        }

        return null;
    }

    protected function parseRegisteredAt(string $value): Carbon
    {
        $clean = trim($value);
        if ($clean !== '' && $clean !== '-' && ! str_contains($clean, '#')) {
            foreach (['d-m-Y H.i.s', 'd-m-Y H:i:s', 'Y-m-d H:i:s', 'd-m-Y'] as $format) {
                $parsed = Carbon::createFromFormat("!{$format}", $clean);
                if ($parsed !== false && $parsed->format($format) === $clean) {
                    return $parsed;
                }
            }
        }

        return now();
    }

    protected function generateFallbackMrn(string $companyId): string
    {
        $count = UserCompanyRole::where('company_id', $companyId)
            ->whereDate('created_at', Carbon::now())
            ->count() + 1;

        return 'PMR'.date('ymd').str_pad((string) $count, 5, '0', STR_PAD_LEFT);
    }
}
