<?php

namespace Tests\Feature\Console;

use App\Models\Branch\Branch;
use App\Models\Company\Company;
use App\Models\PaymentMethod\PaymentMethod;
use App\Models\Transaction\Transaction;
use App\Models\Transaction\TransactionDetail;
use App\Models\Transaction\TransactionPayment;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use PHPUnit\Framework\Attributes\Test;
use Tests\TestCase;

class DeleteCanceledTransactionsCommandTest extends TestCase
{
    use RefreshDatabase;

    #[Test]
    public function it_deletes_canceled_transactions_and_their_items_permanently()
    {
        $company = Company::create([
            'name' => 'Test Company Trx',
            'code' => 'CO_TRX_1',
            'phone' => '08123456789',
            'email' => 'test_trx@company.com',
            'is_main' => true,
        ]);

        $branch = Branch::create([
            'company_id' => $company->id,
            'name' => 'Test Branch Trx',
            'is_main' => true,
        ]);

        $user = User::factory()->create(['company_id' => $company->id]);
        $this->actingAs($user);

        $patient = User::factory()->create(['company_id' => $company->id]);

        // Canceled Transaction
        $canceledTransaction = Transaction::create([
            'code' => 'TRX-CANCEL-01',
            'company_id' => $company->id,
            'branch_id' => $branch->id,
            'patient_id' => $patient->id,
            'status' => 'canceled',
            'date' => now()->toDateString(),
        ]);

        $canceledDetail = TransactionDetail::create([
            'transaction_id' => $canceledTransaction->id,
            'company_id' => $company->id,
            'branch_id' => $branch->id,
            'price' => 50000,
            'qty' => 1,
            'total_price' => 50000,
        ]);

        $paymentMethod = PaymentMethod::create([
            'company_id' => $company->id,
            'name' => 'Cash',
            'code' => 'CASH',
        ]);

        $canceledPayment = TransactionPayment::create([
            'transaction_id' => $canceledTransaction->id,
            'payment_method_id' => $paymentMethod->id,
            'company_id' => $company->id,
            'payment_amount' => 50000,
        ]);

        // Active Completed Transaction (Should NOT be deleted)
        $completedTransaction = Transaction::create([
            'code' => 'TRX-COMPLETED-01',
            'company_id' => $company->id,
            'branch_id' => $branch->id,
            'patient_id' => $patient->id,
            'status' => 'completed',
            'date' => now()->toDateString(),
        ]);

        $completedDetail = TransactionDetail::create([
            'transaction_id' => $completedTransaction->id,
            'company_id' => $company->id,
            'branch_id' => $branch->id,
            'price' => 100000,
            'qty' => 1,
            'total_price' => 100000,
        ]);

        // Run artisan command
        $this->artisan('transactions:delete-canceled', ['--force' => true])
            ->assertExitCode(0);

        // Assert canceled transaction and details are force-deleted
        $this->assertDatabaseMissing('transactions', ['id' => $canceledTransaction->id]);
        $this->assertDatabaseMissing('transaction_details', ['id' => $canceledDetail->id]);
        $this->assertDatabaseMissing('transaction_payments', ['id' => $canceledPayment->id]);

        // Assert completed transaction and details still exist
        $this->assertDatabaseHas('transactions', ['id' => $completedTransaction->id]);
        $this->assertDatabaseHas('transaction_details', ['id' => $completedDetail->id]);
    }

    #[Test]
    public function it_supports_dry_run_option_without_deleting_data()
    {
        $company = Company::create([
            'name' => 'Test Company DryRun',
            'code' => 'CO_DRY_1',
            'phone' => '08123456789',
            'email' => 'dry@company.com',
            'is_main' => true,
        ]);

        $branch = Branch::create([
            'company_id' => $company->id,
            'name' => 'Test Branch DryRun',
            'is_main' => true,
        ]);

        $user = User::factory()->create(['company_id' => $company->id]);
        $this->actingAs($user);

        $patient = User::factory()->create(['company_id' => $company->id]);

        $canceledTransaction = Transaction::create([
            'code' => 'TRX-CANCEL-02',
            'company_id' => $company->id,
            'branch_id' => $branch->id,
            'patient_id' => $patient->id,
            'status' => 'canceled',
            'date' => now()->toDateString(),
        ]);

        $this->artisan('transactions:delete-canceled', ['--dry-run' => true])
            ->assertExitCode(0);

        // Database should still contain the canceled transaction
        $this->assertDatabaseHas('transactions', ['id' => $canceledTransaction->id]);
    }
}
