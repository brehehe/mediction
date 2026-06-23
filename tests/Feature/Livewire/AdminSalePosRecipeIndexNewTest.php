<?php

namespace Tests\Feature\Livewire;

use App\Livewire\Admin\Sale\Pos\Recipe\AdminSalePosRecipeIndexNew;
use App\Models\Branch\Branch;
use App\Models\Company\Company;
use App\Models\PaymentMethod\PaymentMethod;
use App\Models\Transaction\Transaction;
use App\Models\Transaction\TransactionPayment;
use App\Models\User;
use App\Models\User\UserType;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Str;
use Livewire\Livewire;
use Spatie\Permission\Models\Role;
use Tests\TestCase;

class AdminSalePosRecipeIndexNewTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        config(['logging.default' => 'null']);
    }

    public function test_down_payment_inputs_save_and_update_correctly(): void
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

        // Required roles
        Role::create(['name' => 'Super Admin', 'guard_name' => 'web', 'uuid' => (string) Str::uuid()]);

        $branch = Branch::create([
            'name' => 'Test Branch',
            'company_id' => $company->id,
        ]);

        $transaction = Transaction::create([
            'patient_id' => $user->id,
            'doctor_id' => $user->id,
            'company_id' => $company->id,
            'branch_id' => $branch->id,
            'discount' => 0,
            'discount_type' => 'rupiah',
            'status' => 'draft',
            'type' => 'resep',
            'code' => 'TX-100',
            'user_type_id' => $userType->id,
            'grand_total_price' => 1000000,
        ]);

        $paymentMethod = PaymentMethod::create([
            'name' => 'Cash',
            'type' => 'rupiah',
            'company_id' => $company->id,
        ]);

        session(['transaction_id' => $transaction->id]);

        // Start Livewire component test
        $component = Livewire::test(AdminSalePosRecipeIndexNew::class);

        // 1. Initially DP properties should be empty/null
        $component->assertSet('dp_amount', '')
            ->assertSet('dp_payment_method_id', '');

        // 2. Set DP Amount and Payment Method ID
        $component->set('dp_amount', '200.000')
            ->set('dp_payment_method_id', $paymentMethod->id);

        // 3. Verify TransactionPayment of type DP was created in database
        $this->assertDatabaseHas('transaction_payments', [
            'transaction_id' => $transaction->id,
            'payment_amount' => 200000,
            'payment_method_id' => $paymentMethod->id,
            'is_down_payment' => true,
        ]);

        // 4. Change DP Amount to 300.000
        $component->set('dp_amount', '300.000');

        $this->assertDatabaseHas('transaction_payments', [
            'transaction_id' => $transaction->id,
            'payment_amount' => 300000,
            'payment_method_id' => $paymentMethod->id,
            'is_down_payment' => true,
        ]);

        // Get the payment record before clearing it
        $dpPaymentId = TransactionPayment::where('transaction_id', $transaction->id)
            ->where('is_down_payment', true)
            ->first()
            ->id;

        // 5. Clear DP Amount
        $component->set('dp_amount', '0');

        // Assert soft deletion
        $this->assertSoftDeleted('transaction_payments', [
            'id' => $dpPaymentId,
        ]);
    }
}
