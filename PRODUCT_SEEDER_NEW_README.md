# ProductSeederNew - Documentation

## Overview
`ProductSeederNew` adalah seeder khusus untuk mengupdate produk yang sudah ada dalam database berdasarkan data dari file CSV `product_new.csv`. Seeder ini **TIDAK** akan membuat produk baru, hanya mengupdate yang sudah ada.

## Fitur
- ✅ Update produk berdasarkan SKU number atau nama produk
- ✅ Update ProductStock dengan quantity, quantity_real (quantity >= 0 akan diupdate)
- ✅ Update ProductPrice dengan hpp_average dan selling_price (jika > 0)
- ✅ Update product type berdasarkan tipe_produk di CSV
- ✅ Batch processing untuk performa optimal
- ✅ Transaction safety (rollback jika ada error)
- ✅ Detailed reporting (stock updates & price updates terpisah)
- ❌ TIDAK membuat produk baru (by design)

## Cara Penggunaan

### 1. Menjalankan Seeder
```bash
php artisan db:seed --class=ProductSeederNew
```

### 2. Format CSV yang Dibutuhkan
File: `database/seeders/csvs/product_new.csv`

Struktur CSV:
```csv
sku_number,name,tipe_produk,quantity,hpp_average,selling_price
ACE,ACETIN 200MG CAP 30S,Obat,40,2400,2760
ACIF,ACIFAR 400MG TAB 30S,Obat,32,1111.44,1389.3
```

### 3. Aturan Matching
Seeder akan mencari produk yang sudah ada berdasarkan:
1. **SKU Number** (prioritas utama)
2. **Nama Produk** (jika SKU tidak ditemukan)

### 4. Data yang Diupdate

#### Product Table:
- `name` (jika ada di CSV)
- `sku_number` (jika ada di CSV)
- `product_type_id` (berdasarkan tipe_produk)
- `updated_at`

#### ProductStock Table:
- `quantity` (dari CSV quantity, termasuk nilai 0)
- `quantity_real` (sama dengan quantity)
- `quantity_lock` = 0 (untuk produk baru)
- `updated_at`

#### ProductPrice Table:
- `hpp_average` (jika > 0 di CSV)
- `price` (jika selling_price > 0 di CSV)
- `recipe` (sama dengan price)
- `is_updated` = true
- `updated_at`

## Output Seeder
```
=== ProductSeederNew - Update Existing Products Only ===
📦 Cache initialized - Found 668 existing product references
Processing 330 products for updates...
📋 Batch 1/7 - Products: 49 updated, 1 skipped | Stock: 49 | Price: 49
📋 Batch 2/7 - Products: 50 updated, 0 skipped | Stock: 50 | Price: 50
📋 Batch 3/7 - Products: 49 updated, 1 skipped | Stock: 49 | Price: 49
📋 Batch 4/7 - Products: 49 updated, 1 skipped | Stock: 49 | Price: 49
📋 Batch 5/7 - Products: 50 updated, 0 skipped | Stock: 50 | Price: 50
📋 Batch 6/7 - Products: 47 updated, 3 skipped | Stock: 47 | Price: 47
📋 Batch 7/7 - Products: 30 updated, 0 skipped | Stock: 30 | Price: 30
=== Product Update Completed ===
✅ Updated: 324 products
📦 Stock Updates: 324 products
💰 Price Updates: 324 products
⚠️  Skipped (not found): 6 products
```

## Penanganan Nilai Numerik
- Support format desimal dengan koma (,) sebagai pemisah desimal
- Contoh: `1111,44` akan dikonversi ke `1111.44`
- Nilai kosong akan diisi 0
- **Quantity**: Nilai >= 0 akan diupdate (termasuk quantity 0)
- **HPP Average**: Hanya nilai > 0 yang diupdate
- **Selling Price**: Hanya nilai > 0 yang diupdate

## Error Handling
- Setiap update produk dibungkus dalam database transaction
- Jika terjadi error pada satu produk, akan rollback dan melanjutkan ke produk berikutnya
- Error akan ditampilkan di console dengan emoji ❌

## Keamanan
- Seeder ini menggunakan `WithoutModelEvents` untuk performa
- Semua update menggunakan database transaction
- Validasi data sebelum update
- Cache untuk mencegah multiple query

## Catatan Penting
1. **Seeder ini TIDAK membuat produk baru** - hanya update yang sudah ada
2. Pastikan file `product_new.csv` ada di folder `database/seeders/csvs/`
3. Pastikan Company dan Branch sudah ada di database
4. ProductType yang digunakan di CSV harus sudah ada di database

## Troubleshooting

### Error: "CSV file not found"
Pastikan file `product_new.csv` ada di `database/seeders/csvs/product_new.csv`

### Error: "Company or Branch not found"
Pastikan ada data Company dan Branch di database

### Banyak produk yang di-skip
- Periksa apakah SKU number dan nama produk di CSV sesuai dengan yang ada di database
- Case sensitive untuk matching nama produk
- Pastikan tidak ada spasi ekstra di SKU atau nama produk

## Performance
- Batch size: 50 produk per batch
- Menggunakan cache untuk data referensi
- Eager loading untuk relasi ProductStock dan ProductPrice
- Efficient CSV parsing dengan file handle
