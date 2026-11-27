<?php

namespace Tests\Feature\Console;

use App\Models\Company\Company;
use App\Models\Spatie\Role;
use App\Models\User;
use App\Models\User\UserCompanyRole;
use App\Models\User\UserDetail;
use App\Models\User\UserType;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\File;
use Tests\TestCase;

class ImportPatientsCsvCommandTest extends TestCase
{
    use RefreshDatabase;

    protected Company $company;

    protected string $tempCsv;

    protected function setUp(): void
    {
        parent::setUp();

        $this->company = Company::create([
            'name' => 'RME GIGI',
            'code' => 'RME',
            'email' => 'rme@example.com',
            'phone' => '08123456789',
            'pic_name' => 'PIC',
            'pic_email' => 'pic@example.com',
            'pic_phone' => '08123456789',
            'is_main' => true,
        ]);

        UserType::create([
            'name' => 'Umum',
            'company_id' => $this->company->id,
        ]);

        Role::firstOrCreate([
            'name' => 'Pasien',
            'guard_name' => 'web',
        ]);

        $this->tempCsv = storage_path('framework/testing/test_patients.csv');
        File::ensureDirectoryExists(dirname($this->tempCsv));
    }

    protected function tearDown(): void
    {
        File::delete($this->tempCsv);
        parent::tearDown();
    }

    public function test_imports_patients_and_handles_edge_cases_and_idempotency(): void
    {
        $csv = implode("\n", [
            '"No","Cabang","No RM","Nama","Jenis Kelamin","No HP","No Identitas","Usia","Tempat Lahir","Tanggal Lahir","Gol. Darah","Pekerjaan","Alamat","Tanggal Daftar","Aktif"',
            '"1","Klinik","RM00001","Budi Santoso","Pria","+62 813-2942-0186","3313130502970002","29 Tahun","Solo","05-02-1997","O","","Jl. Mawar 1","14-03-2026 17.43.46","Iya"',
            '"2","Klinik","RM00002","Siti Aminah","Wanita","RT.2/RW.13, Palur","","30 Tahun","Sragen","################","-","","Jl. Melati 2","08-12-2025 17.10.40","Iya"',
            '"3","Klinik","RM00003","Andi","Pria","087853219728, 082242658800","","25 Tahun","Solo","01-01-2001","-","","Alamat 3","08-12-2025 17.10.40","Iya"',
            '"4","Klinik","RM00004","","Wanita","08111","","0 Tahun","","01-01-2000","-","","Alamat","","Iya"',
        ]);
        File::put($this->tempCsv, $csv);

        $this->artisan('import:patients-csv', ['file' => $this->tempCsv])
            ->assertExitCode(0);

        $this->assertSame(3, User::where('type_user', 'patient')->count());

        $budi = User::where('name', 'Budi Santoso')->firstOrFail();
        $this->assertTrue($budi->hasRole('Pasien'));
        $this->assertSame('081329420186', $budi->phone);
        $this->assertSame('RM00001', $budi->companyRoles()->first()?->medical_record_number);
        $this->assertSame('male', $budi->userDetail->administrative_gender);
        $this->assertSame('1997-02-05', $budi->userDetail->birth_date?->format('Y-m-d'));
        $this->assertSame('3313130502970002', $budi->userDetail->identity_card);
        $this->assertSame('O', $budi->userDetail->blood_group);

        $siti = User::where('name', 'Siti Aminah')->firstOrFail();
        $this->assertNull($siti->phone);
        $this->assertNull($siti->userDetail->birth_date);
        $this->assertNull($siti->userDetail->blood_group);
        $this->assertSame('female', $siti->userDetail->administrative_gender);

        $andi = User::where('name', 'Andi')->firstOrFail();
        $this->assertSame('087853219728', $andi->phone);

        // Re-running with updated name for RM00001 updates instead of duplicating
        $csvUpdated = implode("\n", [
            '"No","Cabang","No RM","Nama","Jenis Kelamin","No HP","No Identitas","Usia","Tempat Lahir","Tanggal Lahir","Gol. Darah","Pekerjaan","Alamat","Tanggal Daftar","Aktif"',
            '"1","Klinik","RM00001","Budi Santoso Updated","Pria","081234567890","3313130502970002","29 Tahun","Solo","05-02-1997","A","","Jl. Mawar 1","14-03-2026 17.43.46","Iya"',
        ]);
        File::put($this->tempCsv, $csvUpdated);

        $this->artisan('import:patients-csv', ['file' => $this->tempCsv])
            ->assertExitCode(0);

        $this->assertSame(3, User::where('type_user', 'patient')->count());
        $this->assertSame(3, UserCompanyRole::count());
        $this->assertSame(3, UserDetail::count());
        $this->assertSame('Budi Santoso Updated', $budi->fresh()->name);
        $this->assertSame('A', $budi->userDetail->fresh()->blood_group);
    }

    public function test_dry_run_does_not_write_to_database(): void
    {
        $csv = implode("\n", [
            '"No","Cabang","No RM","Nama","Jenis Kelamin","No HP","No Identitas","Usia","Tempat Lahir","Tanggal Lahir","Gol. Darah","Pekerjaan","Alamat","Tanggal Daftar","Aktif"',
            '"1","Klinik","RM00001","Budi Santoso","Pria","081234567890","3313130502970002","29 Tahun","Solo","05-02-1997","-","","Jl. Mawar 1","14-03-2026 17.43.46","Iya"',
        ]);
        File::put($this->tempCsv, $csv);

        $this->artisan('import:patients-csv', [
            'file' => $this->tempCsv,
            '--dry-run' => true,
        ])->assertExitCode(0);

        $this->assertSame(0, User::where('type_user', 'patient')->count());
    }
}
