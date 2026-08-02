<?php

namespace Tests\Feature\Livewire;

use App\Exports\DoctorTreatmentExport;
use App\Livewire\Admin\Report\DoctorTreatment\AdminReportDoctorTreatmentIndex;
use App\Models\Branch\Branch;
use App\Models\Company\Company;
use App\Models\Product\Product;
use App\Models\Spatie\Role;
use App\Models\Transaction\Transaction;
use App\Models\Transaction\TransactionDetail;
use App\Models\User;
use App\Models\User\UserType;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Livewire\Livewire;
use Spatie\Permission\PermissionRegistrar;
use Tests\TestCase;

class AdminReportDoctorTreatmentIndexTest extends TestCase
{
    use RefreshDatabase;

    /**
     * Test admin can render doctor treatment recap page.
     */
    public function test_can_render_doctor_treatment_page(): void
    {
        $company = Company::create([
            'name' => 'Test Company',
            'code' => 'TEST_COMP',
            'email' => 'test@company.com',
            'phone' => '123456789',
            'pic_name' => 'PIC Name',
            'pic_email' => 'pic@company.com',
            'pic_phone' => '123456789',
        ]);
        $user = User::factory()->create(['company_id' => $company->id]);
        $this->actingAs($user);

        $response = $this->get(route('user.report.doctor-treatment'));

        $response->assertStatus(200);
    }

    /**
     * Test component mounts with correct default values.
     */
    public function test_doctor_treatment_component_can_mount(): void
    {
        $company = Company::create([
            'name' => 'Test Company',
            'code' => 'TEST_COMP',
            'email' => 'test@company.com',
            'phone' => '123456789',
            'pic_name' => 'PIC Name',
            'pic_email' => 'pic@company.com',
            'pic_phone' => '123456789',
        ]);
        $user = User::factory()->create(['company_id' => $company->id]);
        $this->actingAs($user);

        Livewire::actingAs($user)
            ->test(AdminReportDoctorTreatmentIndex::class)
            ->assertSet('doctor_id', null)
            ->assertSet('filter_type', 'range')
            ->assertSet('month', (int) date('m'))
            ->assertSet('year', (int) date('Y'))
            ->assertSet('perPage', 10);
    }

    /**
     * Test doctor treatment recap queries and groups data correctly.
     */
    public function test_doctor_treatment_recap_groups_correctly(): void
    {
        $company = Company::create([
            'name' => 'Test Company',
            'code' => 'TEST_COMP',
            'email' => 'test@company.com',
            'phone' => '123456789',
            'pic_name' => 'PIC Name',
            'pic_email' => 'pic@company.com',
            'pic_phone' => '123456789',
        ]);
        $branch = Branch::create([
            'name' => 'Main Branch',
            'company_id' => $company->id,
        ]);

        $userType = UserType::create([
            'name' => 'Umum',
            'company_id' => $company->id,
        ]);

        // Setup doctor
        Role::firstOrCreate(['name' => 'Dokter', 'guard_name' => 'web']);
        $doctor = User::factory()->create([
            'company_id' => $company->id,
            'name' => 'Test Doctor',
        ]);
        $doctor->assignRole('Dokter');

        // Setup admin to view reports
        Role::firstOrCreate(['name' => 'Super Admin', 'guard_name' => 'web']);
        $admin = User::factory()->create([
            'company_id' => $company->id,
        ]);
        $admin->assignRole('Super Admin');
        $this->actingAs($admin);

        // Create transaction
        $transaction = Transaction::create([
            'code' => 'TRX0001',
            'company_id' => $company->id,
            'branch_id' => $branch->id,
            'patient_id' => User::factory()->create(['company_id' => $company->id])->id,
            'doctor_id' => $doctor->id,
            'status' => 'completed',
            'date' => now()->format('Y-m-d'),
            'user_type_id' => $userType->id,
        ]);

        $product = Product::create([
            'name' => 'Scaling Gigi',
            'company_id' => $company->id,
            'sku_number' => 'SC123',
        ]);

        // Create transaction details (action type) under the transaction
        TransactionDetail::create([
            'transaction_id' => $transaction->id,
            'company_id' => $company->id,
            'type_transaction' => 'action',
            'product_id' => $product->id,
            'quantity' => 2,
            'sub_total_price' => 200000,
            'discount' => 50000,
            'doctor_id' => $doctor->id,
        ]);

        // Test Livewire component
        $component = Livewire::actingAs($admin)
            ->test(AdminReportDoctorTreatmentIndex::class)
            ->assertViewHas('recap')
            ->assertViewHas('totalTindakan', 2)
            ->assertViewHas('totalBilling', 250000.0)
            ->assertViewHas('totalDiscount', 50000.0)
            ->assertViewHas('totalNetBilling', 200000.0)
            ->assertViewHas('dokterAktif', 1)
            ->assertViewHas('tindakanTerbanyak', 'Scaling Gigi (2x)');

        $recap = $component->viewData('recap');
        $this->assertEquals(1, $recap->total());

        $item = $recap->first();
        $this->assertEquals('TRX0001', $item->code);
        $this->assertEquals('Test Doctor', $item->doctor->name);
        $this->assertEquals(200000, $item->total_action_price);
        $this->assertEquals(50000, $item->total_action_discount);
        $this->assertCount(1, $item->transactionDetails);
        $this->assertEquals('Scaling Gigi', $item->transactionDetails->first()->product->name);
        $this->assertEquals(50000, $item->transactionDetails->first()->discount);
    }

    /**
     * Test doctor role restricts access to only their own data.
     */
    public function test_doctor_cannot_view_other_doctors_treatment(): void
    {
        $company = Company::create([
            'name' => 'Test Company',
            'code' => 'TEST_COMP',
            'email' => 'test@company.com',
            'phone' => '123456789',
            'pic_name' => 'PIC Name',
            'pic_email' => 'pic@company.com',
            'pic_phone' => '123456789',
        ]);

        Role::firstOrCreate(['name' => 'Dokter', 'guard_name' => 'web']);

        $doctor1 = User::factory()->create([
            'company_id' => $company->id,
            'name' => 'Doctor 1',
        ]);
        $doctor1->assignRole('Dokter');

        $doctor2 = User::factory()->create([
            'company_id' => $company->id,
            'name' => 'Doctor 2',
        ]);
        $doctor2->assignRole('Dokter');

        $this->actingAs($doctor1);

        app(PermissionRegistrar::class)->forgetCachedPermissions();

        // Mount component as doctor 1. doctor_id should be locked to doctor1->id
        Livewire::actingAs($doctor1)
            ->test(AdminReportDoctorTreatmentIndex::class)
            ->assertSet('doctor_id', $doctor1->id);

        // Try to access doctor 2 data - should abort with 403
        Livewire::actingAs($doctor1)
            ->test(AdminReportDoctorTreatmentIndex::class, ['doctor_id' => $doctor2->id])
            ->assertStatus(403);
    }

    /**
     * Test excel export returns correct response type.
     */
    public function test_can_export_excel(): void
    {
        $company = Company::create([
            'name' => 'Test Company',
            'code' => 'TEST_COMP',
            'email' => 'test@company.com',
            'phone' => '123456789',
            'pic_name' => 'PIC Name',
            'pic_email' => 'pic@company.com',
            'pic_phone' => '123456789',
        ]);
        $user = User::factory()->create(['company_id' => $company->id]);
        $this->actingAs($user);

        Livewire::actingAs($user)
            ->test(AdminReportDoctorTreatmentIndex::class)
            ->call('exportExcel')
            ->assertFileDownloaded();
    }

    /**
     * Test excel export contains patient name and is sorted correctly.
     */
    public function test_doctor_treatment_export_contains_patient_name_and_sorted_correctly(): void
    {
        $company = Company::create([
            'name' => 'Test Company',
            'code' => 'TEST_COMP',
            'email' => 'test@company.com',
            'phone' => '123456789',
            'pic_name' => 'PIC Name',
            'pic_email' => 'pic@company.com',
            'pic_phone' => '123456789',
        ]);
        $branch = Branch::create([
            'name' => 'Main Branch',
            'company_id' => $company->id,
        ]);
        $userType = UserType::create([
            'name' => 'Umum',
            'company_id' => $company->id,
        ]);

        Role::firstOrCreate(['name' => 'Dokter', 'guard_name' => 'web']);
        $doctor = User::factory()->create([
            'company_id' => $company->id,
            'name' => 'Test Doctor',
        ]);
        $doctor->assignRole('Dokter');
        $this->actingAs($doctor);

        $patient1 = User::factory()->create(['company_id' => $company->id, 'name' => 'Patient Alice']);
        $patient2 = User::factory()->create(['company_id' => $company->id, 'name' => 'Patient Bob']);

        // Create transaction 1 (later date)
        $trx1 = Transaction::create([
            'code' => 'TRX0002',
            'company_id' => $company->id,
            'branch_id' => $branch->id,
            'patient_id' => $patient2->id,
            'doctor_id' => $doctor->id,
            'status' => 'completed',
            'date' => '2023-01-02',
            'user_type_id' => $userType->id,
        ]);

        // Create transaction 2 (earlier date)
        $trx2 = Transaction::create([
            'code' => 'TRX0001',
            'company_id' => $company->id,
            'branch_id' => $branch->id,
            'patient_id' => $patient1->id,
            'doctor_id' => $doctor->id,
            'status' => 'completed',
            'date' => '2023-01-01',
            'user_type_id' => $userType->id,
        ]);

        $product = Product::create([
            'name' => 'Scaling Gigi',
            'company_id' => $company->id,
            'sku_number' => 'SC123',
        ]);

        TransactionDetail::create([
            'transaction_id' => $trx1->id,
            'company_id' => $company->id,
            'type_transaction' => 'action',
            'product_id' => $product->id,
            'quantity' => 1,
            'sub_total_price' => 100000,
            'discount' => 0,
            'doctor_id' => $doctor->id,
        ]);

        TransactionDetail::create([
            'transaction_id' => $trx2->id,
            'company_id' => $company->id,
            'type_transaction' => 'action',
            'product_id' => $product->id,
            'quantity' => 1,
            'sub_total_price' => 100000,
            'discount' => 0,
            'doctor_id' => $doctor->id,
        ]);

        $export = new DoctorTreatmentExport('2023-01-01', '2023-01-03', null, $company->id);

        $headings = $export->headings();
        $this->assertContains('Nama Pasien', $headings);
        $this->assertContains('Nomer Transaksi', $headings);
        $patientIndex = array_search('Nama Pasien', $headings);
        $trxIndex = array_search('Nomer Transaksi', $headings);

        $rows = $export->array();
        $this->assertCount(2, $rows);

        // The first row should be the later date (2023-01-02, TRX0002, Patient Bob)
        $this->assertEquals('2023-01-02', $rows[0][1]);
        $this->assertEquals('TRX0002', $rows[0][$trxIndex]);
        $this->assertEquals('Patient Bob', $rows[0][$patientIndex]);

        // The second row should be the earlier date (2023-01-01, TRX0001, Patient Alice)
        $this->assertEquals('2023-01-01', $rows[1][1]);
        $this->assertEquals('TRX0001', $rows[1][$trxIndex]);
        $this->assertEquals('Patient Alice', $rows[1][$patientIndex]);
    }
}
