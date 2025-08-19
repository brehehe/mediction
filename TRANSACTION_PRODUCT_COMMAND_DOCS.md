# Command: Generate TransactionProduct Report

## Deskripsi
Command console untuk generate laporan TransactionProduct berdasarkan data dari TransactionRecipe dan TransactionDetail. Command ini akan membuat record TransactionProduct yang hilang atau belum dibuat, dengan perhitungan profit dan margin yang akurat.

## Signature
```bash
php artisan report:transaction-product [options]
```

## Options

| Option | Type | Description | Example |
|--------|------|-------------|---------|
| `--transaction_id` | String | ID transaksi spesifik untuk diproses | `--transaction_id=123e4567-e89b-12d3-a456-426614174000` |
| `--company_id` | String | ID company spesifik untuk diproses | `--company_id=987fcdeb-51a2-43d1-9f12-345678901234` |
| `--start_date` | Date | Tanggal mulai (format Y-m-d) | `--start_date=2025-01-01` |
| `--end_date` | Date | Tanggal akhir (format Y-m-d) | `--end_date=2025-01-31` |
| `--force` | Boolean | Force recreate existing records | `--force` |
| `--dry-run` | Boolean | Preview tanpa membuat perubahan | `--dry-run` |

## Contoh Penggunaan

### 1. Generate untuk semua data
```bash
php artisan report:transaction-product
```

### 2. Generate untuk transaksi spesifik
```bash
php artisan report:transaction-product --transaction_id=123e4567-e89b-12d3-a456-426614174000
```

### 3. Generate untuk company tertentu dalam rentang tanggal
```bash
php artisan report:transaction-product --company_id=987fcdeb-51a2-43d1-9f12-345678901234 --start_date=2025-01-01 --end_date=2025-01-31
```

### 4. Preview tanpa membuat perubahan (dry run)
```bash
php artisan report:transaction-product --dry-run --start_date=2025-01-01 --end_date=2025-01-31
```

### 5. Force recreate existing records
```bash
php artisan report:transaction-product --force --transaction_id=123e4567-e89b-12d3-a456-426614174000
```

### 6. Generate untuk bulan ini dengan preview
```bash
php artisan report:transaction-product --start_date=$(date +%Y-%m-01) --end_date=$(date +%Y-%m-%d) --dry-run
```

## Logic Flow

### 1. TransactionRecipe Processing
- Ambil semua TransactionRecipe dengan:
  - Transaction status = 'completed'
  - product_id tidak null
  - quantity > 0
- Cek apakah TransactionProduct sudah ada dengan:
  - transaction_id + transaction_recipe_id + product_id
- Jika belum ada atau `--force`, buat TransactionProduct baru

### 2. TransactionDetail Processing
- Ambil semua TransactionDetail dengan:
  - Transaction status = 'completed'
  - product_id tidak null
  - quantity > 0
- Cek apakah TransactionProduct sudah ada dengan:
  - transaction_id + transaction_detail_id + product_id
- Jika belum ada atau `--force`, buat TransactionProduct baru

### 3. Calculation Logic
```php
// HPP Price dari ProductPrice
$hppPrice = ProductPrice::where([
    'product_id' => $productId,
    'company_id' => $companyId,
    'branch_id' => $branchId,
    'is_updated' => true
])->value('hpp_average');

// Profit calculation
$profit = ($sellingPrice - $hppPrice) * $quantity;

// Margin calculation
if ($sellingPrice > 0 && $quantity > 0) {
    $margin = ($profit / ($sellingPrice * $quantity)) * 100;
} else {
    $margin = 0;
}

// Limit margin to -100 to 100 and round
$margin = max(min($margin, 100), -100);
$margin = round($margin);
```

## Output Fields

TransactionProduct record yang dibuat akan memiliki fields:

| Field | Source | Description |
|-------|--------|-------------|
| `transaction_id` | Recipe/Detail | ID transaksi |
| `user_id` | Transaction | ID patient |
| `user_name` | Transaction | Nama patient |
| `transaction_recipe_id` | Recipe | ID resep (null untuk detail) |
| `transaction_detail_id` | Detail | ID detail (null untuk recipe) |
| `product_id` | Recipe/Detail | ID produk |
| `product_name` | Product | Nama produk |
| `quantity` | Recipe/Detail | Jumlah |
| `price` | Recipe/Detail | Harga jual |
| `total` | Recipe/Detail | Subtotal |
| `hpp_average` | ProductPrice | HPP rata-rata |
| `hpp_total` | Calculated | HPP total (hpp_average × quantity) |
| `profit` | Calculated | Keuntungan (price - hpp) × quantity |
| `margin` | Calculated | Margin percentage (rounded) |
| `company_id` | Transaction | ID company |
| `order` | Recipe/Detail | Urutan |

## Progress Tracking

Command menampilkan:
- Progress bar untuk setiap tahap processing
- Real-time error reporting
- Summary akhir dengan statistik:
  - Execution time
  - Processed records
  - Created records
  - Skipped records
  - Error records

## Error Handling

- Database transaction untuk rollback jika error
- Individual error handling per record
- Logging error ke Laravel log
- Continuation processing meski ada error per record

## Logging

Semua aktivitas dicatat ke log dengan informasi:
- Execution summary
- Individual errors
- Options yang digunakan
- Performance metrics

## Best Practices

### 1. Testing dengan Dry Run
```bash
# Selalu test dulu dengan dry-run
php artisan report:transaction-product --dry-run --start_date=2025-01-01 --end_date=2025-01-31
```

### 2. Processing Batch Kecil
```bash
# Untuk data besar, proses per bulan
php artisan report:transaction-product --start_date=2025-01-01 --end_date=2025-01-31
php artisan report:transaction-product --start_date=2025-02-01 --end_date=2025-02-28
```

### 3. Force Update dengan Hati-hati
```bash
# Backup dulu sebelum force
mysqldump mediction transaction_products > backup_transaction_products.sql
php artisan report:transaction-product --force --transaction_id=specific-id
```

### 4. Monitoring Progress
```bash
# Run dengan verbose untuk monitoring
php artisan report:transaction-product --start_date=2025-01-01 --end_date=2025-01-31 -v
```

## Troubleshooting

### Error: Memory Limit
```bash
# Increase memory limit
php -d memory_limit=512M artisan report:transaction-product
```

### Error: Timeout
```bash
# Process in smaller batches by date range
php artisan report:transaction-product --start_date=2025-01-01 --end_date=2025-01-07
```

### Error: Missing ProductPrice
- Command akan set hpp_average = 0 jika ProductPrice tidak ditemukan
- Check di log untuk product_id yang bermasalah

### Error: Duplicate Records
```bash
# Use force to recreate
php artisan report:transaction-product --force --transaction_id=problem-id
```

## Validation

Command memvalidasi:
- Transaction status harus 'completed'
- product_id tidak null
- quantity > 0
- Product dan Transaction harus exist

## Performance Tips

1. **Index Database**: Pastikan ada index di:
   - `transaction_products(transaction_id, transaction_recipe_id, product_id)`
   - `transaction_products(transaction_id, transaction_detail_id, product_id)`

2. **Batch Processing**: Gunakan date range untuk data besar

3. **Off-Peak Hours**: Jalankan saat traffic rendah

4. **Monitor Memory**: Gunakan `--dry-run` untuk estimate resource usage
