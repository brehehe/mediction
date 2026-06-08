<?php

namespace Tests\Feature\Livewire;

use App\Livewire\Admin\Report\SaleProduct\AdminReportSaleProductIndex;
use App\Models\Branch\Branch;
use App\Models\Company\Company;
use App\Models\Product\Product;
use App\Models\Product\ProductFactory;
use App\Models\Spatie\Role;
use App\Models\Transaction\Transaction;
use App\Models\Transaction\TransactionProduct;
use App\Models\User;
use App\Models\User\UserType;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Livewire\Livewire;
use Tests\TestCase;

class AdminReportSaleProductIndexTest extends TestCase
{
    use RefreshDatabase;

    private function setupBaseData()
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

        Role::firstOrCreate(['name' => 'Super Admin', 'guard_name' => 'web']);
        Role::firstOrCreate(['name' => 'Pasien', 'guard_name' => 'web']);

        $admin = User::factory()->create([
            'company_id' => $company->id,
        ]);
        $admin->assignRole('Super Admin');

        return [$company, $branch, $userType, $admin];
    }

    public function test_can_render_product_sale_page()
    {
        [$company, $branch, $userType, $admin] = $this->setupBaseData();
        $this->actingAs($admin);

        $response = $this->get(route('user.report.sale.product-sale'));
        $response->assertStatus(200);
    }

    public function test_can_filter_sales_by_patient()
    {
        [$company, $branch, $userType, $admin] = $this->setupBaseData();
        $this->actingAs($admin);

        // Create two patients
        $patientA = User::factory()->create(['company_id' => $company->id, 'name' => 'Patient Alice']);
        $patientA->assignRole('Pasien');

        $patientB = User::factory()->create(['company_id' => $company->id, 'name' => 'Patient Bob']);
        $patientB->assignRole('Pasien');

        // Create factory & products
        $factory = ProductFactory::create([
            'name' => 'Factory A',
            'company_id' => $company->id,
        ]);

        $productA = Product::create([
            'name' => 'Product Alpha',
            'company_id' => $company->id,
            'product_factory_id' => $factory->id,
            'sku_number' => 'SKU-A',
        ]);

        $productB = Product::create([
            'name' => 'Product Beta',
            'company_id' => $company->id,
            'product_factory_id' => $factory->id,
            'sku_number' => 'SKU-B',
        ]);

        // Create transaction for Patient A (Alice)
        $transactionA = Transaction::create([
            'code' => 'TRX001',
            'company_id' => $company->id,
            'branch_id' => $branch->id,
            'patient_id' => $patientA->id,
            'status' => 'completed',
            'date' => now()->format('Y-m-d'),
            'user_type_id' => $userType->id,
        ]);

        TransactionProduct::create([
            'transaction_id' => $transactionA->id,
            'product_id' => $productA->id,
            'product_name' => $productA->name,
            'quantity' => 2,
            'price' => 10000,
            'total' => 20000,
            'company_id' => $company->id,
            'order' => 1,
        ]);

        // Create transaction for Patient B (Bob)
        $transactionB = Transaction::create([
            'code' => 'TRX002',
            'company_id' => $company->id,
            'branch_id' => $branch->id,
            'patient_id' => $patientB->id,
            'status' => 'completed',
            'date' => now()->format('Y-m-d'),
            'user_type_id' => $userType->id,
        ]);

        TransactionProduct::create([
            'transaction_id' => $transactionB->id,
            'product_id' => $productB->id,
            'product_name' => $productB->name,
            'quantity' => 5,
            'price' => 15000,
            'total' => 75000,
            'company_id' => $company->id,
            'order' => 2,
        ]);

        // Test filtering by Patient A (Alice)
        Livewire::test(AdminReportSaleProductIndex::class)
            ->set('start_date', now()->subDays(5)->format('Y-m-d'))
            ->set('end_date', now()->addDays(5)->format('Y-m-d'))
            ->set('patient_id', $patientA->id)
            ->assertViewHas('transactionProducts', function ($products) use ($productA, $productB) {
                $ids = $products->pluck('product_id')->toArray();

                return in_array($productA->id, $ids) && ! in_array($productB->id, $ids);
            })
            ->assertViewHas('topProducts', function ($topProducts) use ($productA, $productB) {
                $names = $topProducts->pluck('product_name')->toArray();

                return in_array($productA->name, $names) && ! in_array($productB->name, $names);
            })
            ->assertSet('chartData', [
                'labels' => [$productA->name],
                'salesData' => [20000],
                'quantityData' => [2],
            ]);

        // Test filtering by Patient B (Bob)
        Livewire::test(AdminReportSaleProductIndex::class)
            ->set('start_date', now()->subDays(5)->format('Y-m-d'))
            ->set('end_date', now()->addDays(5)->format('Y-m-d'))
            ->set('patient_id', $patientB->id)
            ->assertViewHas('transactionProducts', function ($products) use ($productA, $productB) {
                $ids = $products->pluck('product_id')->toArray();

                return ! in_array($productA->id, $ids) && in_array($productB->id, $ids);
            })
            ->assertViewHas('topProducts', function ($topProducts) use ($productA, $productB) {
                $names = $topProducts->pluck('product_name')->toArray();

                return ! in_array($productA->name, $names) && in_array($productB->name, $names);
            })
            ->assertSet('chartData', [
                'labels' => [$productB->name],
                'salesData' => [75000],
                'quantityData' => [5],
            ]);
    }
}
