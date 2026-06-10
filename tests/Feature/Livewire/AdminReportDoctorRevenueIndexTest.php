<?php

namespace Tests\Feature\Livewire;

use App\Livewire\Admin\Report\DoctorRevenue\AdminReportDoctorRevenueIndex;
use App\Models\Branch\Branch;
use App\Models\Company\Company;
use App\Models\Spatie\Role;
use App\Models\Transaction\Transaction;
use App\Models\Transaction\TransactionDetail;
use App\Models\User;
use App\Models\User\UserType;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Livewire\Livewire;
use Tests\TestCase;

class AdminReportDoctorRevenueIndexTest extends TestCase
{
    use RefreshDatabase;

    public function test_can_render_doctor_revenue_page()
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

        $response = $this->get(route('user.report.doctor-revenue'));

        $response->assertStatus(200);
    }

    public function test_doctor_revenue_component_can_mount()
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

        Livewire::test(AdminReportDoctorRevenueIndex::class)
            ->assertSet('search', '')
            ->assertSet('perPage', 10);
    }

    public function test_doctor_revenue_calculation_using_transaction_and_details()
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

        // Create transaction with consultation fees
        $transaction = Transaction::create([
            'code' => 'TRX0001',
            'company_id' => $company->id,
            'branch_id' => $branch->id,
            'patient_id' => User::factory()->create(['company_id' => $company->id])->id,
            'doctor_id' => $doctor->id,
            'status' => 'completed',
            'first_service_price' => 45000,
            'second_service_price' => 5000,
            'service_other_price' => 10000,
            'date' => now()->format('Y-m-d'),
            'user_type_id' => $userType->id,
        ]);

        // Create transaction details (action type) under the transaction
        TransactionDetail::create([
            'transaction_id' => $transaction->id,
            'company_id' => $company->id,
            'type_transaction' => 'action',
            'sub_total_price' => 20000,
            'doctor_id' => $doctor->id,
        ]);

        // Create transaction detail with null doctor_id (falls back to main doctor)
        TransactionDetail::create([
            'transaction_id' => $transaction->id,
            'company_id' => $company->id,
            'type_transaction' => 'action',
            'sub_total_price' => 15000,
            'doctor_id' => null,
        ]);

        // Create transaction detail of type medicine (should be ignored for doctor revenue)
        TransactionDetail::create([
            'transaction_id' => $transaction->id,
            'company_id' => $company->id,
            'type_transaction' => 'medicine',
            'sub_total_price' => 50000,
            'doctor_id' => $doctor->id,
        ]);

        // Test Livewire component
        Livewire::actingAs($admin)
            ->test(AdminReportDoctorRevenueIndex::class, ['doctor_id' => $doctor->id])
            ->assertSet('doctor_id', $doctor->id)
            ->assertViewHas('totalIncentive', 45000 + 5000 + 10000 + 20000 + 15000) // 95000
            ->assertViewHas('totalBilling', $transaction->grand_total_price ?? 0);
    }
}
