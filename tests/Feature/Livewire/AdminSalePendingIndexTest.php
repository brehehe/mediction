<?php

namespace Tests\Feature\Livewire;

use App\Livewire\Admin\Sale\Pending\AdminSalePendingIndex;
use App\Models\Branch\Branch;
use App\Models\Company\Company;
use App\Models\Transaction\Transaction;
use App\Models\User;
use App\Models\User\UserType;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Livewire\Livewire;
use Tests\TestCase;

class AdminSalePendingIndexTest extends TestCase
{
    use RefreshDatabase;

    public function test_pending_index_renders_and_displays_pending_transactions(): void
    {
        $company = Company::create([
            'name' => 'Test Company',
            'code' => 'TEST',
            'email' => 'test@example.com',
            'phone' => '123456',
        ]);

        $userType = UserType::create([
            'name' => 'Umum',
            'company_id' => $company->id,
        ]);

        $user = User::factory()->create([
            'company_id' => $company->id,
            'user_type_id' => $userType->id,
        ]);
        $this->actingAs($user);

        $branch = Branch::create([
            'name' => 'Test Branch',
            'company_id' => $company->id,
        ]);

        $pendingTransaction = Transaction::create([
            'patient_id' => $user->id,
            'doctor_id' => $user->id,
            'company_id' => $company->id,
            'branch_id' => $branch->id,
            'discount' => 0,
            'discount_type' => 'rupiah',
            'status' => 'process',
            'status_payment' => 'draft',
            'is_pending_payment' => true,
            'type' => 'resep',
            'code' => 'TX-PENDING-001',
            'patient_name' => 'John Doe',
            'user_type_id' => $userType->id,
            'grand_total_price' => 500000,
            'payment_amount' => 0,
            'remaining_bill' => 500000,
        ]);

        Livewire::test(AdminSalePendingIndex::class)
            ->assertStatus(200)
            ->assertSee('Belum Terbayar')
            ->assertSee('Sudah Lunas')
            ->assertSee('TX-PENDING-001')
            ->assertSee('John Doe');
    }
}
