<?php

namespace Tests\Feature\Livewire;

use App\Livewire\Admin\Sale\Pos\AdminSalePosIndex;
use App\Models\Branch\Branch;
use App\Models\Company\Company;
use App\Models\Transaction\Transaction;
use App\Models\User;
use App\Models\User\UserType;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Livewire\Livewire;
use Tests\TestCase;

class AdminSalePosIndexTest extends TestCase
{
    use RefreshDatabase;

    public function test_pos_page_renders_for_authenticated_user_without_company(): void
    {
        $user = User::factory()->create([
            'company_id' => null,
            'email_verified_at' => now(),
        ]);
        $this->actingAs($user);

        $response = $this->get(route('user.sale.pos'));

        $response->assertStatus(200);
    }

    public function test_create_transaction_handles_missing_instalasi_farmasi_location(): void
    {
        $company = Company::create([
            'name' => 'POS Test Company',
            'code' => 'POSTC01',
            'phone' => '08123456789',
            'email' => 'pos@test.com',
            'is_main' => true,
        ]);

        $branch = Branch::create([
            'company_id' => $company->id,
            'name' => 'Main Branch',
            'is_main' => true,
        ]);

        $user = User::factory()->create([
            'company_id' => $company->id,
            'email_verified_at' => now(),
        ]);
        $this->actingAs($user);

        UserType::create(['name' => 'Umum', 'company_id' => $company->id]);

        Livewire::test(AdminSalePosIndex::class)
            ->set('type', 'non-resep')
            ->set('type_customer', 'umum')
            ->set('patient_name', 'Umum Test')
            ->call('saveTransaction')
            ->assertHasNoErrors();

        $this->assertDatabaseHas('transactions', [
            'company_id' => $company->id,
            'type_customer' => 'umum',
        ]);
    }

    public function test_pos_displays_selesai_badge_for_completed_transaction(): void
    {
        $company = Company::create([
            'name' => 'POS Status Test Company',
            'code' => 'POSSTAT',
            'phone' => '08123456788',
            'email' => 'posstatus@test.com',
            'is_main' => true,
        ]);

        $branch = Branch::create([
            'company_id' => $company->id,
            'name' => 'Main Branch',
            'is_main' => true,
        ]);

        $user = User::factory()->create([
            'company_id' => $company->id,
            'email_verified_at' => now(),
        ]);
        $this->actingAs($user);

        $userType = UserType::create(['name' => 'Umum', 'company_id' => $company->id]);

        Transaction::create([
            'patient_id' => $user->id,
            'doctor_id' => $user->id,
            'company_id' => $company->id,
            'branch_id' => $branch->id,
            'discount' => 0,
            'discount_type' => 'rupiah',
            'status' => 'completed',
            'status_payment' => 'paid',
            'is_pending_payment' => false,
            'type' => 'resep',
            'code' => 'TRX-SELESAI-01',
            'patient_name' => 'Ryan Selesai',
            'user_type_id' => $userType->id,
            'grand_total_price' => 455000,
            'payment_amount' => 455000,
            'remaining_bill' => 0,
        ]);

        Livewire::test(AdminSalePosIndex::class)
            ->assertStatus(200)
            ->assertSee('TRX-SELESAI-01')
            ->assertSee('Selesai')
            ->assertDontSee('Menunggu Pembayaran');
    }
}
