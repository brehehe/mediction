<?php

namespace App\Console\Commands;

use App\Models\Branch\Branch;
use App\Models\Product\Product;
use App\Models\Product\ProductPrice;
use App\Models\Product\ProductType;
use App\Traits\Console\ReadsImportCsv;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\File;

class ImportActionsCsvCommand extends Command
{
    use ReadsImportCsv;

    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'import:actions-csv
        {file=public/xlsx/grahainterna/csv/layanan.csv : Path to CSV file}
        {--company-id= : Target company UUID (defaults to main/first company)}
        {--only-active : Skip rows marked as tidak aktif}
        {--dry-run : Validate and preview without writing to database}';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Import master tindakan (actions) from CSV into products and product_prices';

    /**
     * Execute the console command.
     */
    public function handle(): int
    {
        $filePath = $this->resolvePath((string) $this->argument('file'));
        if (! File::exists($filePath)) {
            $this->error("File CSV tidak ditemukan: {$filePath}");

            return self::FAILURE;
        }

        $company = $this->resolveCompany($this->option('company-id'));
        if (! $company) {
            $this->error('Data company tidak ditemukan.');

            return self::FAILURE;
        }

        $productType = ProductType::where('name', 'Tindakan')->first();
        if (! $productType) {
            $this->error("ProductType 'Tindakan' tidak ditemukan.");

            return self::FAILURE;
        }

        $branchId = Branch::where('company_id', $company->id)->value('id');
        $onlyActive = (bool) $this->option('only-active');
        $dryRun = (bool) $this->option('dry-run');

        if ($dryRun) {
            $this->warn('DRY RUN MODE - Tidak ada data yang disimpan ke database.');
        }

        $rows = $this->readCsvRows($filePath);
        if ($rows === null) {
            $this->error('Gagal membaca header/isi CSV.');

            return self::FAILURE;
        }

        // Process inactive rows before active rows so active duplicates always take precedence.
        usort($rows, fn (array $a, array $b): int => $this->isActiveStatus((string) ($a['aktif'] ?? 'aktif')) <=> $this->isActiveStatus((string) ($b['aktif'] ?? 'aktif')));

        $this->info("Mengimpor tindakan untuk company: {$company->name} ({$company->id})");
        $this->info('Total baris CSV: '.count($rows));

        $stats = [
            'created' => 0,
            'updated' => 0,
            'skipped_inactive' => 0,
            'skipped_empty' => 0,
            'errors' => 0,
        ];

        $bar = $this->output->createProgressBar(count($rows));
        $bar->start();

        foreach ($rows as $index => $row) {
            try {
                $name = trim((string) ($row['nama'] ?? ''));
                if ($name === '') {
                    $stats['skipped_empty']++;
                    $bar->advance();

                    continue;
                }

                $isActive = $this->isActiveStatus((string) ($row['aktif'] ?? 'aktif'));
                if (! $isActive && $onlyActive) {
                    $stats['skipped_inactive']++;
                    $bar->advance();

                    continue;
                }

                $price = $this->parsePrice((string) ($row['harga jual'] ?? '0'));

                $existingProduct = Product::where('product_type_id', $productType->id)
                    ->where('company_id', $company->id)
                    ->where('is_non_stock', true)
                    ->whereRaw('LOWER(name) = ?', [mb_strtolower($name)])
                    ->first();

                if ($dryRun) {
                    if ($existingProduct) {
                        $stats['updated']++;
                    } else {
                        $stats['created']++;
                    }
                    $bar->advance();

                    continue;
                }

                DB::transaction(function () use (
                    $existingProduct,
                    $name,
                    $price,
                    $productType,
                    $company,
                    $branchId,
                    &$stats
                ): void {
                    if ($existingProduct) {
                        $product = $existingProduct;
                        $product->update([
                            'name' => $name,
                        ]);
                        $stats['updated']++;
                    } else {
                        $product = Product::create([
                            'name' => $name,
                            'product_type_id' => $productType->id,
                            'company_id' => $company->id,
                            'is_non_stock' => true,
                            'branch_id' => $branchId,
                            'type_incentive_nurse' => 'rupiah',
                            'type_incentive_doctor' => 'rupiah',
                            'incentive_nurse' => 0,
                            'incentive_doctor' => 0,
                        ]);
                        $stats['created']++;
                    }

                    ProductPrice::updateOrCreate(
                        [
                            'product_id' => $product->id,
                            'company_id' => $company->id,
                            'branch_id' => $branchId,
                        ],
                        [
                            'hpp_average' => 0,
                            'price' => $price,
                            'is_updated' => true,
                        ]
                    );
                });
            } catch (\Throwable $e) {
                $stats['errors']++;
                $this->newLine();
                $this->error('Baris '.($index + 2).": {$e->getMessage()}");
            }

            $bar->advance();
        }

        $bar->finish();
        $this->newLine(2);

        $this->table(
            ['Created', 'Updated', 'Skipped (Tidak Aktif)', 'Skipped (Kosong)', 'Errors'],
            [[
                $stats['created'],
                $stats['updated'],
                $stats['skipped_inactive'],
                $stats['skipped_empty'],
                $stats['errors'],
            ]]
        );

        return $stats['errors'] > 0 ? self::FAILURE : self::SUCCESS;
    }

    protected function isActiveStatus(string $value): bool
    {
        return in_array(mb_strtolower(trim($value)), ['aktif', 'iya', 'active', '1', 'true'], true);
    }

    protected function parsePrice(string $value): int
    {
        $digits = preg_replace('/\D/', '', trim($value)) ?? '';

        return $digits === '' ? 0 : (int) $digits;
    }
}
