# Update TransactionProduct HPP Command

## Deskripsi
Console command khusus untuk mengupdate nilai `hpp_average` dan `hpp_total` pada tabel TransactionProduct berdasarkan data terbaru dari ProductPrice.

## Command Signature
```bash
php artisan update:transaction-product-hpp [options]
```

## Options Available

### Filter Options
- `--transaction_id=123` : Update hanya untuk transaction tertentu
- `--product_id=456` : Update hanya untuk produk tertentu
- `--company_id=789` : Update hanya untuk company tertentu
- `--branch_id=101` : Update hanya untuk branch tertentu
- `--start_date=2024-01-01` : Update data dari tanggal tertentu
- `--end_date=2024-12-31` : Update data sampai tanggal tertentu

### Control Options
- `--limit=1000` : Batasi jumlah record yang diproses (default: 1000)
- `--dry-run` : Preview perubahan tanpa mengupdate database
- `--force-zero` : Update juga record yang hpp_average-nya sudah ada (> 0)

## Contoh Penggunaan

### 1. Basic Update (1000 record pertama)
```bash
php artisan update:transaction-product-hpp
```

### 2. Update dengan Dry Run (Preview)
```bash
php artisan update:transaction-product-hpp --dry-run
```

### 3. Update untuk Company Tertentu
```bash
php artisan update:transaction-product-hpp --company_id=1
```

### 4. Update untuk Periode Tertentu
```bash
php artisan update:transaction-product-hpp --start_date=2024-01-01 --end_date=2024-01-31
```

### 5. Update Banyak Record
```bash
php artisan update:transaction-product-hpp --limit=5000
```

### 6. Force Update (Termasuk yang Sudah Ada)
```bash
php artisan update:transaction-product-hpp --force-zero --limit=2000
```

### 7. Update Produk Spesifik
```bash
php artisan update:transaction-product-hpp --product_id=123 --force-zero
```

## Cara Kerja Command

### 1. Data Source
- Mengambil data dari tabel `TransactionProduct`
- Mencari HPP terbaru dari tabel `ProductPrice` berdasarkan:
  - `product_id`
  - `company_id`
  - `branch_id`
  - `is_updated = true`

### 2. Update Process
- **hpp_average**: Nilai HPP per unit dari ProductPrice
- **hpp_total**: hpp_average × quantity
- **profit**: (selling_price - hpp_average) × quantity
- **margin**: (profit / total_revenue) × 100%

### 3. Filtering Logic
- Default: Hanya update record dengan `hpp_average = 0`
- Dengan `--force-zero`: Update semua record termasuk yang sudah ada
- Skip record jika HPP baru sama dengan HPP lama

### 4. Safety Features
- **Transaction Safety**: Menggunakan database transaction
- **Error Handling**: Mencatat error dalam log
- **Progress Bar**: Menampilkan progress real-time
- **Dry Run**: Preview tanpa mengubah data
- **Limit**: Batasi jumlah record untuk menghindari timeout

## Output Summary

Command akan menampilkan summary seperti:
```
=== TRANSACTION PRODUCT HPP UPDATE SUMMARY ===
Execution time: 45.67 seconds
Processed records: 1000
Updated records: 847
Skipped records: 145
Error records: 8
=== END SUMMARY ===
```

## Logging
- Success/Error dicatat dalam Laravel log
- Log level: `info` untuk success, `error` untuk error
- Log file: `storage/logs/laravel.log`

## Performance Tips

### 1. Untuk Data Besar
```bash
# Proses bertahap dengan limit
php artisan update:transaction-product-hpp --limit=2000 --start_date=2024-01-01 --end_date=2024-01-31
php artisan update:transaction-product-hpp --limit=2000 --start_date=2024-02-01 --end_date=2024-02-29
```

### 2. Untuk Company Spesifik
```bash
# Update per company untuk menghindari beban server
php artisan update:transaction-product-hpp --company_id=1 --limit=5000
php artisan update:transaction-product-hpp --company_id=2 --limit=5000
```

### 3. Untuk Monitoring
```bash
# Gunakan dry-run untuk estimasi
php artisan update:transaction-product-hpp --dry-run --limit=10
```

## Troubleshooting

### Error: Memory Limit
- Kurangi `--limit` (misal dari 1000 ke 500)
- Jalankan per periode/company

### Error: Timeout
- Jalankan dengan `--limit` yang lebih kecil
- Gunakan filter `--start_date` dan `--end_date`

### No Updates
- Periksa apakah ada data ProductPrice dengan `is_updated = true`
- Gunakan `--force-zero` jika ingin update yang sudah ada

## Keamanan
- Command ini menggunakan database transaction
- Rollback otomatis jika ada error
- Dry-run tersedia untuk testing
- Logging lengkap untuk audit trail
