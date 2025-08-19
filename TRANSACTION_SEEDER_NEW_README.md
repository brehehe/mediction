# TransactionSeederNew - Documentation

## Overview
`TransactionSeederNew` adalah seeder khusus untuk mengimport transaksi dari file CSV dengan fitur smart duplicate checking. Seeder ini akan **SKIP** transaksi yang sudah ada berdasarkan `code` dan hanya membuat transaksi baru.

## Fitur
- ✅ Smart duplicate detection berdasarkan transaction code
- ✅ Import dari 2 CSV files: transaction_new.csv dan transaction detail_new.csv
- ✅ Auto-create user/patient jika belum ada
- ✅ Auto-create product jika belum ada
- ✅ Create TransactionDetail, TransactionPayment, TransactionProduct
- ✅ Update ProductPrice otomatis
- ✅ Batch processing untuk performa optimal
- ✅ Transaction safety (rollback jika ada error)
- ❌ TIDAK update transaksi yang sudah ada (by design)

## Cara Penggunaan

### 1. Menjalankan Seeder
```bash
php artisan db:seed --class=TransactionSeederNew
```

### 2. Format CSV yang Dibutuhkan

#### File 1: `database/seeders/csvs/transaction_new.csv`
```csv
code,date,patient_name,cash,debit,sub_total
KW0000801A,2025-08-01,AN. ORLIN,670000,0,670000
KW0000802A,2025-08-01,AN. IRFAZKA,502100,0,502100
```

#### File 2: `database/seeders/csvs/transaction detail_new.csv`
```csv
code_kwintasi,keterangan,price,Qty,sub_total
KW0000801A,VAKSIN BOOSTRIX 0.5ML,400881,1,400881
KW0000802A,MAXPRO 100MG CAP 30S,21660,2,43320
```

### 3. Aturan Duplicate Detection
Seeder akan mengecek apakah transaksi dengan `code` yang sama sudah ada di database:
- **Jika SUDAH ADA**: Skip transaksi tersebut
- **Jika BELUM ADA**: Buat transaksi baru lengkap dengan detail

### 4. Data yang Dibuat

#### Transaction Table:
- `code` (dari CSV)
- `date` (konversi format dari CSV)
- `patient_id` (auto-create user jika belum ada)
- `patient_name` (dari CSV)
- `cash`, `debit`, `sub_total` (dari CSV)
- `status` = 'completed'
- `type` = 'non-resep'
- Semua field lainnya dengan default values

#### TransactionDetail Table:
- `product_id` (auto-create product jika belum ada)
- `name` (keterangan dari CSV)
- `quantity`, `price`, `sub_total_price` (dari CSV)
- `price_hpp`, `sub_total_price_hpp` (dari ProductPrice)

#### TransactionPayment Table:
- Payment method 'Tunai' jika cash > 0
- Payment method 'Kartu Debit' jika debit > 0

#### TransactionProduct Table:
- Mirror data dari TransactionDetail
- `hpp_average` = 0 (default)
- `profit` = sub_total
- `margin` = 100 (default)

#### Auto-Created Data:
- **User/Patient**: Jika patient_name belum ada
- **Product**: Jika keterangan belum ada di master product
- **ProductPrice**: Update price dari transaction detail

## Output Seeder
```
=== TransactionSeederNew - Smart Transaction Import ===
📦 Cache initialized
  - Products: 345
  - Existing Transactions: 805
  - Payment Methods: 2
Processing 84 transactions...
📋 Batch 1/2 completed - Created: 9, Skipped: 41
📋 Batch 2/2 completed - Created: 34, Skipped: 0
=== Transaction Import Completed ===
✅ Created: 43 transactions
⚠️  Skipped (already exists): 41 transactions
```

## Penanganan Data

### Format Date
- Support berbagai format: `Y-m-d`, `d-m-Y`, `d/m/Y`, `m/d/Y`
- Auto-convert ke format PostgreSQL `Y-m-d`

### Format Numeric
- Support format dengan koma sebagai pemisah desimal
- Auto-convert `1.234,56` ke `1234.56`

### User Creation
- Username: lowercase name + uniqid()
- Email: username@example.com
- Password: 12345678 (hashed)
- Role: 'Pasien'
- Type: 'patient'

### Product Creation
- Type: 'Jasa' (default)
- Unit: 'Pcs' (default)
- is_non_stock: true
- normal: 0

## Error Handling
- Setiap import transaksi dibungkus dalam database transaction
- Jika terjadi error pada satu transaksi, akan rollback dan melanjutkan ke transaksi berikutnya
- Error akan ditampilkan di console dengan emoji ❌

## Performance
- Batch size: 50 transaksi per batch
- Menggunakan cache untuk data referensi (products, transactions, users)
- Efficient CSV parsing dengan file handle
- Smart caching untuk mencegah duplicate queries

## Keamanan
- Seeder ini menggunakan `WithoutModelEvents` untuk performa
- Semua create menggunakan Eloquent models (bukan raw SQL)
- Auto-assign roles untuk user baru
- Validasi data sebelum create

## Troubleshooting

### Error: "CSV files not found"
Pastikan kedua file CSV ada:
- `database/seeders/csvs/transaction_new.csv`
- `database/seeders/csvs/transaction detail_new.csv`

### Error: "Company, Branch, or Admin User not found"
Pastikan ada data dasar di database:
- Company
- Branch
- Admin User
- PaymentMethod ('Tunai', 'Kartu Debit')

### Banyak transaksi yang di-skip
- Normal jika menjalankan seeder berkali-kali
- Seeder hanya membuat transaksi baru, tidak update yang sudah ada
- Cek apakah code transaksi di CSV sesuai format

### Performance Issues
- Jika data sangat besar, pertimbangkan untuk memecah CSV menjadi beberapa file
- Monitor memory usage saat import data besar
- Gunakan `--memory=512M` jika diperlukan: `php -dmemory_limit=512M artisan db:seed --class=TransactionSeederNew`

## Catatan Penting
1. **Seeder ini TIDAK mengupdate transaksi yang sudah ada** - hanya create yang baru
2. Pastikan kedua file CSV tersedia dan format sesuai
3. Transaction code harus unique untuk duplicate detection
4. Semua transaksi akan dibuat dengan status 'completed'
5. Patient baru akan dibuat otomatis jika nama belum ada
6. Product baru akan dibuat otomatis jika nama belum ada di master
