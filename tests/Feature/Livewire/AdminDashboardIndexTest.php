<?php

namespace Tests\Feature\Livewire;

use App\Livewire\Admin\Dashboard\AdminDashboardIndex;
use App\Models\Branch\Branch;
use App\Models\Company\Company;
use App\Models\Spatie\Role;
use App\Models\Transaction\Transaction;
use App\Models\User;
use App\Models\User\UserCompanyRole;
use App\Models\User\UserType;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use Livewire\Livewire;
use Tests\TestCase;

class AdminDashboardIndexTest extends TestCase
{
    use RefreshDatabase;

    protected Company $company;

    protected Branch $branch;

    protected UserType $userType;

    protected User $supervisor;

    protected User $nonSupervisor;

    protected function setUp(): void
    {
        parent::setUp();

        $this->company = Company::create([
            'name' => 'Test Company',
            'code' => 'TEST_COMP',
            'email' => 'test@company.com',
            'phone' => '123456789',
            'pic_name' => 'PIC Name',
            'pic_email' => 'pic@company.com',
            'pic_phone' => '123456789',
        ]);

        $this->branch = Branch::create([
            'name' => 'Main Branch',
            'company_id' => $this->company->id,
        ]);

        $this->userType = UserType::create([
            'name' => 'Umum',
            'company_id' => $this->company->id,
        ]);

        $this->supervisor = User::factory()->create([
            'company_id' => $this->company->id,
        ]);

        $role = Role::create([
            'name' => 'Super Admin',
            'guard_name' => 'web',
        ]);

        UserCompanyRole::create([
            'user_id' => $this->supervisor->id,
            'company_id' => $this->company->id,
            'role_id' => $role->uuid,
            'is_head' => true,
        ]);

        $this->nonSupervisor = User::factory()->create([
            'company_id' => $this->company->id,
        ]);

        UserCompanyRole::create([
            'user_id' => $this->nonSupervisor->id,
            'company_id' => $this->company->id,
            'role_id' => $role->uuid,
            'is_head' => false,
        ]);
    }

    public function test_dashboard_renders_and_calculates_nett_revenue_and_piutang(): void
    {
        $this->actingAs($this->supervisor);

        // 1. Transaction fully paid (grand_total = 100k, remaining = 0)
        Transaction::create([
            'code' => 'TRX0001',
            'company_id' => $this->company->id,
            'branch_id' => $this->branch->id,
            'patient_id' => User::factory()->create(['company_id' => $this->company->id])->id,
            'status' => 'completed',
            'grand_total_price' => 100000,
            'remaining_bill' => 0,
            'date' => now()->format('Y-m-d'),
            'user_type_id' => $this->userType->id,
        ]);

        // 2. Transaction partially paid (grand_total = 150k, remaining = 50k, nett = 100k)
        Transaction::create([
            'code' => 'TRX0002',
            'company_id' => $this->company->id,
            'branch_id' => $this->branch->id,
            'patient_id' => User::factory()->create(['company_id' => $this->company->id])->id,
            'status' => 'completed',
            'grand_total_price' => 150000,
            'remaining_bill' => 50000,
            'date' => now()->format('Y-m-d'),
            'user_type_id' => $this->userType->id,
        ]);

        // 3. Draft transaction (should be ignored since status !== completed)
        Transaction::create([
            'code' => 'TRX0003',
            'company_id' => $this->company->id,
            'branch_id' => $this->branch->id,
            'patient_id' => User::factory()->create(['company_id' => $this->company->id])->id,
            'status' => 'draft',
            'grand_total_price' => 200000,
            'remaining_bill' => 0,
            'date' => now()->format('Y-m-d'),
            'user_type_id' => $this->userType->id,
        ]);

        Livewire::test(AdminDashboardIndex::class)
            ->assertViewHas('todayRevenue', 200000) // 100k + (150k - 50k) = 200k
            ->assertViewHas('todayPiutang', 50000) // 0 + 50k = 50k
            ->assertStatus(200);
    }

    public function test_supervisor_sees_revenue_and_piutang_cards(): void
    {
        $this->actingAs($this->supervisor);

        $response = $this->get(route('user.dashboard'));
        $response->assertStatus(200);
        $response->assertSee('Revenue Today (Nett)');
        $response->assertSee('Piutang Today');
    }

    public function test_non_supervisor_does_not_see_revenue_and_piutang_cards(): void
    {
        $this->actingAs($this->nonSupervisor);

        $response = $this->get(route('user.dashboard'));

        $response->assertStatus(200);
        $response->assertDontSee('Revenue Today (Nett)');
        $response->assertDontSee('Piutang Today');
    }

    public function test_can_filter_dashboard_by_period_and_branch(): void
    {
        $this->actingAs($this->supervisor);

        $otherBranch = Branch::create([
            'name' => 'Other Branch',
            'company_id' => $this->company->id,
        ]);

        // Transaction in main branch today (100k nett)
        Transaction::create([
            'code' => 'TRX0001',
            'company_id' => $this->company->id,
            'branch_id' => $this->branch->id,
            'patient_id' => User::factory()->create(['company_id' => $this->company->id])->id,
            'status' => 'completed',
            'grand_total_price' => 100000,
            'remaining_bill' => 0,
            'date' => now()->format('Y-m-d'),
            'user_type_id' => $this->userType->id,
        ]);

        // Transaction in other branch today (250k nett)
        $trx2 = Transaction::create([
            'code' => 'TRX0002',
            'company_id' => $this->company->id,
            'branch_id' => $this->branch->id, // Created initially with main branch
            'patient_id' => User::factory()->create(['company_id' => $this->company->id])->id,
            'status' => 'completed',
            'grand_total_price' => 250000,
            'remaining_bill' => 0,
            'date' => now()->format('Y-m-d'),
            'user_type_id' => $this->userType->id,
        ]);
        // Force update branch_id after creation to bypass the creating boot hook overwrite
        DB::table('transactions')->where('id', $trx2->id)->update(['branch_id' => $otherBranch->id]);

        // Transaction in main branch yesterday (300k nett)
        Transaction::create([
            'code' => 'TRX0003',
            'company_id' => $this->company->id,
            'branch_id' => $this->branch->id,
            'patient_id' => User::factory()->create(['company_id' => $this->company->id])->id,
            'status' => 'completed',
            'grand_total_price' => 300000,
            'remaining_bill' => 0,
            'date' => now()->subDay()->format('Y-m-d'),
            'created_at' => now()->subDay(),
            'user_type_id' => $this->userType->id,
        ]);

        // 1. Default (today, all branches) -> sum = 100k + 250k = 350k
        Livewire::test(AdminDashboardIndex::class)
            ->assertViewHas('todayRevenue', 350000)
            // 2. Filter by main branch only -> sum = 100k
            ->set('branchId', $this->branch->id)
            ->assertViewHas('todayRevenue', 100000)
            // 3. Filter by other branch only -> sum = 250k
            ->set('branchId', $otherBranch->id)
            ->assertViewHas('todayRevenue', 250000)
            // 4. Filter by period = yesterday (all branches) -> sum = 300k
            ->set('branchId', '')
            ->set('period', 'yesterday')
            ->assertViewHas('todayRevenue', 300000)
            ->assertStatus(200);
    }

    public function test_can_filter_dashboard_by_custom_period(): void
    {
        $this->actingAs($this->supervisor);

        Livewire::test(AdminDashboardIndex::class)
            ->set('period', 'custom')
            ->set('startDate', now()->subDays(5)->format('Y-m-d'))
            ->set('endDate', now()->format('Y-m-d'))
            ->assertStatus(200);
    }
}
