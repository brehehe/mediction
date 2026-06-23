<?php

namespace Tests\Feature\Print;

use App\Models\Branch\Branch;
use App\Models\Company\Company;
use App\Models\Product\Product;
use App\Models\Product\ProductPrice;
use App\Models\Transaction\Transaction;
use App\Models\Transaction\TransactionDetail;
use App\Models\User;
use App\Models\User\UserType;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class InvoiceA5PrintTest extends TestCase
{
    use RefreshDatabase;

    /**
     * Test print invoice A5 route renders successfully and shows correct table headers.
     */
    public function test_print_invoice_a5_renders_successfully(): void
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
        $company->companyDetail()->create([
            'address' => 'Test Address',
            'city' => 'Test City',
            'province' => 'Test Province',
        ]);

        $branch = Branch::create([
            'name' => 'Main Branch',
            'company_id' => $company->id,
        ]);

        $userType = UserType::create([
            'name' => 'Umum',
            'company_id' => $company->id,
        ]);

        $user = User::factory()->create([
            'company_id' => $company->id,
        ]);
        $this->actingAs($user);

        // Create transaction
        $transaction = Transaction::create([
            'code' => 'TRX-PRINT-A5',
            'company_id' => $company->id,
            'branch_id' => $branch->id,
            'patient_id' => User::factory()->create(['company_id' => $company->id])->id,
            'status' => 'completed',
            'date' => now()->format('Y-m-d'),
            'user_type_id' => $userType->id,
            'sub_total_price_before_rounding' => 200000,
            'grand_total_price' => 200000,
        ]);

        $product = Product::create([
            'name' => 'Cabut Gigi Super',
            'company_id' => $company->id,
            'sku_number' => 'CG101',
        ]);

        // Create transaction details
        TransactionDetail::create([
            'transaction_id' => $transaction->id,
            'company_id' => $company->id,
            'branch_id' => $branch->id,
            'type_transaction' => 'action',
            'product_id' => $product->id,
            'price' => 100000,
            'quantity' => 2,
            'discount' => 10, // 10%
            'discount_type' => 'percentage',
            'discount_value' => 20000,
            'sub_total_price' => 180000,
        ]);

        $response = $this->get(route('print.invoice-a5', $transaction->id));

        $response->assertStatus(200);
        $response->assertSee('Item / Tindakan');
        $response->assertSee('Harga');
        $response->assertSee('Qty');
        $response->assertSee('Diskon');
        $response->assertSee('Total');
        $response->assertSee('Cabut Gigi Super');
        $response->assertSee('100.000'); // unit price formatted
        $response->assertSee('2');       // quantity
        $response->assertSee('20.000');  // discount formatted
        $response->assertSee('180.000'); // subtotal formatted
    }
}
