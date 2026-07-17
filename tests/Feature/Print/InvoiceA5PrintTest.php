<?php

namespace Tests\Feature\Print;

use App\Models\Branch\Branch;
use App\Models\Company\Company;
use App\Models\Product\Product;
use App\Models\Product\ProductType;
use App\Models\Transaction\Transaction;
use App\Models\Transaction\TransactionDetail;
use App\Models\Transaction\TransactionRecipe;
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
            'sub_total_price_before_rounding' => 0, // Test fallback
            'sub_total_price' => 200000,
            'grand_total_price' => 180000,
            'discount_value' => 20000,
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

    /**
     * Test print invoice A5 route renders composite recipes (multiple ingredients) with proper calculations.
     */
    public function test_print_invoice_a5_renders_composite_recipes_successfully(): void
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
            'code' => 'TRX-PRINT-COMPOSITE-RECIPE',
            'company_id' => $company->id,
            'branch_id' => $branch->id,
            'patient_id' => User::factory()->create(['company_id' => $company->id])->id,
            'status' => 'completed',
            'date' => now()->format('Y-m-d'),
            'user_type_id' => $userType->id,
            'sub_total_price_before_rounding' => 0, // Test fallback
            'sub_total_price' => 29000,
            'rounding' => 2000,
            'grand_total_price' => 27000,
            'discount_value' => 2000,
        ]);

        $recipe = TransactionRecipe::create([
            'transaction_id' => $transaction->id,
            'company_id' => $company->id,
            'branch_id' => $branch->id,
            'price_service_one' => 5000,
            'price_service_other' => 1000,
            'sub_total_price' => 10000,
            'quantity' => 2,
            'price_discount' => 2000,
            'notes' => 'Racikan Panas',
        ]);

        $product1 = Product::create([
            'name' => 'Paracetamol',
            'company_id' => $company->id,
            'sku_number' => 'PCT101',
        ]);

        $product2 = Product::create([
            'name' => 'Amoxicillin',
            'company_id' => $company->id,
            'sku_number' => 'AMX101',
        ]);

        // Create ingredient detail 1
        TransactionDetail::create([
            'transaction_id' => $transaction->id,
            'company_id' => $company->id,
            'branch_id' => $branch->id,
            'transaction_recipe_id' => $recipe->id,
            'type_transaction' => 'recipe',
            'product_id' => $product1->id,
            'price' => 1000,
            'quantity' => 5,
            'discount_value' => 0,
            'sub_total_price' => 5000,
        ]);

        // Create ingredient detail 2
        TransactionDetail::create([
            'transaction_id' => $transaction->id,
            'company_id' => $company->id,
            'branch_id' => $branch->id,
            'transaction_recipe_id' => $recipe->id,
            'type_transaction' => 'recipe',
            'product_id' => $product2->id,
            'price' => 2000,
            'quantity' => 3,
            'discount_value' => 0,
            'sub_total_price' => 6000,
        ]);

        $response = $this->get(route('print.invoice-a5', $transaction->id));

        $response->assertStatus(200);
        $response->assertSee('Racikan Panas');
        $response->assertSee('14.500'); // unit price: (27000 total + 2000 discount) / 2
        $response->assertSee('2.000');  // discount
        $response->assertSee('27.000'); // total: 5000 + 1000 + 10000 + (5000 + 6000)
    }

    /**
     * Test print invoice A5 route renders single ingredient recipes with proper calculations.
     */
    public function test_print_invoice_a5_renders_single_ingredient_recipes_successfully(): void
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
            'code' => 'TRX-PRINT-SINGLE-RECIPE',
            'company_id' => $company->id,
            'branch_id' => $branch->id,
            'patient_id' => User::factory()->create(['company_id' => $company->id])->id,
            'status' => 'completed',
            'date' => now()->format('Y-m-d'),
            'user_type_id' => $userType->id,
            'sub_total_price_before_rounding' => 0, // Test fallback
            'sub_total_price' => 10000,
            'rounding' => 1000,
            'grand_total_price' => 9000,
            'discount_value' => 0,
        ]);

        $recipe = TransactionRecipe::create([
            'transaction_id' => $transaction->id,
            'company_id' => $company->id,
            'branch_id' => $branch->id,
            'price_service_one' => 5000,
            'price_service_other' => 0,
            'sub_total_price' => 0,
            'quantity' => 1,
            'price_discount' => 0,
        ]);

        $product = Product::create([
            'name' => 'Paracetamol',
            'company_id' => $company->id,
            'sku_number' => 'PCT101',
        ]);

        // Create single ingredient detail
        TransactionDetail::create([
            'transaction_id' => $transaction->id,
            'company_id' => $company->id,
            'branch_id' => $branch->id,
            'transaction_recipe_id' => $recipe->id,
            'type_transaction' => 'recipe',
            'product_id' => $product->id,
            'price' => 1000,
            'quantity' => 5,
            'discount_value' => 1000,
            'sub_total_price' => 4000,
        ]);

        $response = $this->get(route('print.invoice-a5', $transaction->id));

        $response->assertStatus(200);
        $response->assertSee('Paracetamol');
        $response->assertSee('2.000');  // unit price: (9000 total + 1000 discount) / 5
        $response->assertSee('1.000');  // discount
        $response->assertSee('9.000');  // total: 5000 + 0 + 0 + 4000
    }

    /**
     * Test print invoice total A5 route renders successfully and shows correct table headers and summary.
     */
    public function test_print_invoice_total_a5_renders_successfully(): void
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

        $productType = ProductType::create([
            'name' => 'Jasa',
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
            'code' => 'TRX-PRINT-TOTAL-A5',
            'company_id' => $company->id,
            'branch_id' => $branch->id,
            'patient_id' => User::factory()->create(['company_id' => $company->id])->id,
            'status' => 'completed',
            'date' => now()->format('Y-m-d'),
            'user_type_id' => $userType->id,
            'sub_total_price_before_rounding' => 0,
            'sub_total_price' => 285000,
            'grand_total_price' => 285000,
            'discount_value' => 15000,
        ]);

        $serviceProduct = Product::create([
            'name' => 'Biaya Konsultasi',
            'company_id' => $company->id,
            'product_type_id' => $productType->id,
            'sku_number' => 'SRV101',
        ]);

        $medicineProduct = Product::create([
            'name' => 'ADMINISTRASI',
            'company_id' => $company->id,
            'sku_number' => 'MED101',
        ]);

        // Jasa Dokter Detail
        TransactionDetail::create([
            'transaction_id' => $transaction->id,
            'company_id' => $company->id,
            'branch_id' => $branch->id,
            'type_transaction' => 'action',
            'product_id' => $serviceProduct->id,
            'price' => 200000,
            'quantity' => 1,
            'discount_value' => 10000,
            'sub_total_price' => 190000,
        ]);

        // Obat Obatan Detail
        TransactionDetail::create([
            'transaction_id' => $transaction->id,
            'company_id' => $company->id,
            'branch_id' => $branch->id,
            'type_transaction' => 'other',
            'product_id' => $medicineProduct->id,
            'price' => 100000,
            'quantity' => 1,
            'discount_value' => 5000,
            'sub_total_price' => 95000,
        ]);

        $response = $this->get(route('print.invoice-total-a5', $transaction->id));

        $response->assertStatus(200);
        $response->assertSee('Keterangan');
        $response->assertSee('Harga');
        $response->assertSee('Qty');
        $response->assertSee('Diskon');
        $response->assertSee('Total');

        $response->assertSee('Jasa Dokter');
        $response->assertSee('200.000'); // gross price
        $response->assertSee('10.000');  // discount
        $response->assertSee('190.000'); // total

        $response->assertSee('Total Tagihan');
        $response->assertSee('100.000'); // gross price
        $response->assertSee('5.000');   // discount
        $response->assertSee('95.000');  // total

        // Grand totals calculations
        $response->assertSee('Total');
        $response->assertSee('300.000'); // gross grand total: 285000 + 15000
    }

    public function test_transaction_created_at_synced_with_date_on_creating(): void
    {
        $company = Company::create([
            'name' => 'Test Company Date',
            'code' => 'TEST_COMP_DATE',
            'email' => 'testdate@company.com',
            'phone' => '123456789',
            'pic_name' => 'PIC Name',
            'pic_email' => 'pic@company.com',
            'pic_phone' => '123456789',
        ]);
        $branch = Branch::create([
            'name' => 'Main Branch',
            'company_id' => $company->id,
        ]);
        $user = User::factory()->create([
            'company_id' => $company->id,
        ]);
        $this->actingAs($user);

        $transaction = Transaction::create([
            'code' => 'TRX-DATE-CREATE',
            'company_id' => $company->id,
            'branch_id' => $branch->id,
            'patient_id' => $user->id,
            'status' => 'draft',
            'date' => '2026-07-10',
        ]);

        $this->assertEquals('2026-07-10', $transaction->created_at->format('Y-m-d'));
    }

    public function test_transaction_created_at_synced_with_date_on_updating(): void
    {
        $company = Company::create([
            'name' => 'Test Company Date 2',
            'code' => 'TEST_COMP_DATE_2',
            'email' => 'testdate2@company.com',
            'phone' => '123456789',
            'pic_name' => 'PIC Name',
            'pic_email' => 'pic@company.com',
            'pic_phone' => '123456789',
        ]);
        $branch = Branch::create([
            'name' => 'Main Branch',
            'company_id' => $company->id,
        ]);
        $user = User::factory()->create([
            'company_id' => $company->id,
        ]);
        $this->actingAs($user);

        $transaction = Transaction::create([
            'code' => 'TRX-DATE-UPDATE',
            'company_id' => $company->id,
            'branch_id' => $branch->id,
            'patient_id' => $user->id,
            'status' => 'draft',
            'date' => '2026-07-13',
        ]);

        $transaction->update(['date' => '2026-07-10']);

        $this->assertEquals('2026-07-10', $transaction->fresh()->created_at->format('Y-m-d'));
    }

    public function test_print_invoice_a5_shows_tooth_number(): void
    {
        $company = Company::create([
            'name' => 'Test Company Tooth',
            'code' => 'TEST_COMP_TOOTH',
            'email' => 'testtooth@company.com',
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

        $transaction = Transaction::create([
            'code' => 'TRX-PRINT-TOOTH',
            'company_id' => $company->id,
            'branch_id' => $branch->id,
            'patient_id' => $user->id,
            'status' => 'completed',
            'date' => now()->format('Y-m-d'),
            'user_type_id' => $userType->id,
            'sub_total_price' => 100000,
            'grand_total_price' => 100000,
        ]);

        $product = Product::create([
            'name' => 'Cabut Gigi Super',
            'company_id' => $company->id,
            'sku_number' => 'CG101',
        ]);

        TransactionDetail::create([
            'transaction_id' => $transaction->id,
            'company_id' => $company->id,
            'branch_id' => $branch->id,
            'type_transaction' => 'action',
            'product_id' => $product->id,
            'price' => 100000,
            'quantity' => 1,
            'sub_total_price' => 100000,
            'tooth_number' => '18',
        ]);

        $response = $this->get(route('print.invoice-a5', $transaction->id));
        $response->assertStatus(200);
        $response->assertSee('Cabut Gigi Super (Regio: 18)');
    }
}
