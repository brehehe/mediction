<?php

namespace Tests\Feature\Livewire;

use App\Livewire\Admin\Sale\Pending\AdminSalePendingDetailIndex;
use App\Livewire\Admin\Sale\Pending\AdminSalePendingIndex;
use App\Models\Branch\Branch;
use App\Models\Company\Company;
use App\Models\PaymentMethod\PaymentMethod;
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

    public function test_pending_index_displays_paid_transactions_in_paid_tab(): void
    {
        $company = Company::create([
            'name' => 'Test Company Paid',
            'code' => 'TESTP',
            'email' => 'testpaid@example.com',
            'phone' => '1234567',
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
            'name' => 'Test Branch Paid',
            'company_id' => $company->id,
        ]);

        $paidTransaction = Transaction::create([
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
            'code' => 'TX-PAID-001',
            'patient_name' => 'Jane Doe',
            'user_type_id' => $userType->id,
            'grand_total_price' => 455000,
            'payment_amount' => 455000,
            'remaining_bill' => 0,
        ]);

        Livewire::test(AdminSalePendingIndex::class)
            ->call('setStatus', 'paid')
            ->assertStatus(200)
            ->assertSee('TX-PAID-001')
            ->assertSee('Jane Doe')
            ->assertSee('Sudah Lunas');
    }

    public function test_pending_detail_submits_payment_and_marks_completed_when_fully_paid(): void
    {
        $company = Company::create([
            'name' => 'Test Company Detail',
            'code' => 'TESTD',
            'email' => 'testdetail@example.com',
            'phone' => '12345678',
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
            'name' => 'Test Branch Detail',
            'company_id' => $company->id,
        ]);

        $paymentMethod = PaymentMethod::create([
            'name' => 'Cash',
            'type' => 'rupiah',
            'company_id' => $company->id,
        ]);

        $transaction = Transaction::create([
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
            'code' => 'TX-DETAIL-001',
            'patient_name' => 'Ryan Test',
            'user_type_id' => $userType->id,
            'grand_total_price' => 500000,
            'payment_amount' => 0,
            'remaining_bill' => 500000,
        ]);

        Livewire::test(AdminSalePendingDetailIndex::class, [
            'transaction_id' => $transaction->id,
        ])
            ->set('payment_method_id', $paymentMethod->id)
            ->set('payment_amount', '500.000')
            ->call('submitPayment')
            ->assertHasNoErrors();

        $transaction->refresh();
        $this->assertEquals('completed', $transaction->status);
        $this->assertEquals('paid', $transaction->status_payment);
        $this->assertFalse((bool) $transaction->is_pending_payment);
        $this->assertEquals(0, $transaction->remaining_bill);
        $this->assertEquals(500000, $transaction->payment_amount);
    }
}
