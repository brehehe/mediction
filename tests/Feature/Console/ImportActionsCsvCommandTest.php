<?php

namespace Tests\Feature\Console;

use App\Models\Branch\Branch;
use App\Models\Company\Company;
use App\Models\Product\Product;
use App\Models\Product\ProductPrice;
use App\Models\Product\ProductType;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\File;
use Tests\TestCase;

class ImportActionsCsvCommandTest extends TestCase
{
    use RefreshDatabase;

    protected Company $company;

    protected ProductType $productType;

    protected string $tempCsv;

    protected function setUp(): void
    {
        parent::setUp();

        $this->company = Company::create([
            'name' => 'RME GIGI',
            'code' => 'RME',
            'email' => 'rme@example.com',
            'phone' => '08123456789',
            'pic_name' => 'PIC',
            'pic_email' => 'pic@example.com',
            'pic_phone' => '08123456789',
            'is_main' => true,
        ]);

        Branch::create([
            'name' => 'Pusat',
            'company_id' => $this->company->id,
        ]);

        $this->productType = ProductType::create([
            'name' => 'Tindakan',
        ]);

        $this->tempCsv = storage_path('framework/testing/test_actions.csv');
        File::ensureDirectoryExists(dirname($this->tempCsv));
    }

    protected function tearDown(): void
    {
        File::delete($this->tempCsv);
        parent::tearDown();
    }

    public function test_imports_all_actions_including_inactive_parses_prices_and_is_idempotent(): void
    {
        $csv = implode("\n", [
            '"ID","Nama","Harga Jual","Aktif"',
            '"3065","Tambal Komposit","300.000","aktif"',
            '"3066","Scalling Root Planing","350.000","tidak aktif"',
            '"3174","Rebasing / Rahang"," - ","aktif"',
            '"3296","Dental Spa","300.000","aktif"',
            '"3295","Dental Spa","750.000","tidak aktif"',
        ]);
        File::put($this->tempCsv, $csv);

        $this->artisan('import:actions-csv', ['file' => $this->tempCsv])
            ->assertExitCode(0);

        $this->assertSame(4, Product::where('product_type_id', $this->productType->id)->count());

        $tambal = Product::where('name', 'Tambal Komposit')->firstOrFail();
        $this->assertSame('300000.00', (string) $tambal->productPrice->price);

        $scalling = Product::where('name', 'Scalling Root Planing')->firstOrFail();
        $this->assertSame('350000.00', (string) $scalling->productPrice->price);

        $rebasing = Product::where('name', 'Rebasing / Rahang')->firstOrFail();
        $this->assertSame('0.00', (string) $rebasing->productPrice->price);

        // Active duplicate wins over inactive duplicate regardless of CSV row order
        $spa = Product::where('name', 'Dental Spa')->firstOrFail();
        $this->assertSame('300000.00', (string) $spa->productPrice->price);

        // Re-run with updated price updates existing record instead of duplicating
        $csvUpdated = implode("\n", [
            '"ID","Nama","Harga Jual","Aktif"',
            '"3065","Tambal Komposit","325,000","aktif"',
        ]);
        File::put($this->tempCsv, $csvUpdated);

        $this->artisan('import:actions-csv', ['file' => $this->tempCsv])
            ->assertExitCode(0);

        $this->assertSame(4, Product::where('product_type_id', $this->productType->id)->count());
        $this->assertSame(4, ProductPrice::count());
        $this->assertSame('325000.00', (string) $tambal->productPrice->fresh()->price);
    }

    public function test_only_active_and_dry_run_options(): void
    {
        $csv = implode("\n", [
            '"ID","Nama","Harga Jual","Aktif"',
            '"3066","Scalling Root Planing","350.000","tidak aktif"',
        ]);
        File::put($this->tempCsv, $csv);

        $this->artisan('import:actions-csv', [
            'file' => $this->tempCsv,
            '--dry-run' => true,
        ])->assertExitCode(0);

        $this->assertSame(0, Product::count());

        $this->artisan('import:actions-csv', [
            'file' => $this->tempCsv,
            '--only-active' => true,
        ])->assertExitCode(0);

        $this->assertSame(0, Product::count());
    }
}
