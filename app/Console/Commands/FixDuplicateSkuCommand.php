<?php

namespace App\Console\Commands;

use App\Models\Product\Product;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;

class FixDuplicateSkuCommand extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'product:fix-duplicate-sku
                            {--company= : Specific company ID to fix}
                            {--dry-run : Show what would be changed without actually changing}';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Fix duplicate SKU numbers by appending incremental numbers';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $isDryRun = $this->option('dry-run');
        $companyId = $this->option('company');

        $this->info('🔍 Mencari SKU yang duplikat...');
        $this->newLine();

        // Query untuk mencari duplikat SKU
        $query = Product::select('sku_number', 'company_id', DB::raw('COUNT(*) as count'))
            ->groupBy('sku_number', 'company_id')
            ->havingRaw('COUNT(*) > 1');

        if ($companyId) {
            $query->where('company_id', $companyId);
            $this->info("📌 Filter: Company ID = {$companyId}");
        }

        $duplicates = $query->get();

        if ($duplicates->isEmpty()) {
            $this->info('✅ Tidak ada SKU yang duplikat ditemukan!');
            return Command::SUCCESS;
        }

        $this->warn("⚠️  Ditemukan {$duplicates->count()} SKU yang duplikat");
        $this->newLine();

        $totalFixed = 0;
        $changes = [];

        foreach ($duplicates as $duplicate) {
            $this->line("📦 SKU: {$duplicate->sku_number} (Company: {$duplicate->company_id}) - {$duplicate->count} produk");

            // Ambil semua produk dengan SKU yang sama
            $products = Product::where('sku_number', $duplicate->sku_number)
                ->where('company_id', $duplicate->company_id)
                ->orderBy('id', 'asc')
                ->get();

            // Produk pertama tetap menggunakan SKU asli
            $this->info("  ✓ {$products[0]->name} (ID: {$products[0]->id}) - Tetap: {$duplicate->sku_number}");

            // Produk selanjutnya akan ditambahkan suffix angka
            for ($i = 1; $i < $products->count(); $i++) {
                $product = $products[$i];
                $newSku = $this->generateUniqueSku($duplicate->sku_number, $duplicate->company_id, $i);

                $changes[] = [
                    'product_id' => $product->id,
                    'product_name' => $product->name,
                    'old_sku' => $product->sku_number,
                    'new_sku' => $newSku,
                    'company_id' => $product->company_id,
                ];

                if ($isDryRun) {
                    $this->warn("  → {$product->name} (ID: {$product->id}) - Akan diubah: {$product->sku_number} → {$newSku}");
                } else {
                    $product->sku_number = $newSku;
                    $product->save();
                    $this->info("  ✓ {$product->name} (ID: {$product->id}) - Diubah: {$product->sku_number} → {$newSku}");
                    $totalFixed++;
                }
            }

            $this->newLine();
        }

        if ($isDryRun) {
            $this->newLine();
            $this->warn('🔸 DRY RUN MODE - Tidak ada perubahan yang disimpan');
            $this->info("📊 Total produk yang akan diubah: " . count($changes));
            $this->newLine();
            $this->info('💡 Jalankan tanpa --dry-run untuk menyimpan perubahan');
        } else {
            $this->newLine();
            $this->info("✅ Selesai! Total {$totalFixed} SKU berhasil diperbaiki");

            // Simpan log perubahan
            $this->saveChangeLog($changes);
        }

        return Command::SUCCESS;
    }

    /**
     * Generate unique SKU dengan menambahkan suffix angka
     */
    private function generateUniqueSku($baseSku, $companyId, $attempt = 1)
    {
        $newSku = $baseSku . '-' . $attempt;

        // Cek apakah SKU baru sudah ada
        $exists = Product::where('sku_number', $newSku)
            ->where('company_id', $companyId)
            ->exists();

        if ($exists) {
            // Jika sudah ada, coba dengan angka berikutnya
            return $this->generateUniqueSku($baseSku, $companyId, $attempt + 1);
        }

        return $newSku;
    }

    /**
     * Simpan log perubahan ke file
     */
    private function saveChangeLog($changes)
    {
        if (empty($changes)) {
            return;
        }

        $logPath = storage_path('logs/sku_fix_' . now()->format('Y-m-d_His') . '.json');
        file_put_contents($logPath, json_encode($changes, JSON_PRETTY_PRINT));

        $this->info("📝 Log perubahan disimpan di: {$logPath}");
    }
}
