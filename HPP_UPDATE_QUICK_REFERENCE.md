# Quick Reference - Update HPP Command

## 🚀 Command Pribadi untuk Update HPP

### Command Name
```bash
php artisan update:transaction-product-hpp
```

## 📝 Quick Examples

### 1. Preview (Dry Run) - Rekomendasi Pertama
```bash
php artisan update:transaction-product-hpp --dry-run --limit=10
```

### 2. Update Small Batch (Safe)
```bash
php artisan update:transaction-product-hpp --limit=500
```

### 3. Update untuk Company Anda
```bash
php artisan update:transaction-product-hpp --company_id=1 --limit=1000
```

### 4. Update Periode Tertentu
```bash
php artisan update:transaction-product-hpp --start_date=2024-08-01 --end_date=2024-08-31
```

### 5. Force Update (Yang Sudah Ada)
```bash
php artisan update:transaction-product-hpp --force-zero --limit=1000
```

## ⚡ Quick Workflow

### Step 1: Check Data
```bash
# Lihat berapa record yang akan diupdate
php artisan update:transaction-product-hpp --dry-run --limit=5
```

### Step 2: Small Test
```bash
# Update beberapa record dulu
php artisan update:transaction-product-hpp --limit=100
```

### Step 3: Full Update
```bash
# Update dalam batch besar
php artisan update:transaction-product-hpp --limit=2000
```

## 🎯 Target Updates

Command ini akan update:
- ✅ **hpp_average**: HPP per unit dari ProductPrice terbaru
- ✅ **hpp_total**: hpp_average × quantity
- ✅ **profit**: (selling_price - hpp_average) × quantity
- ✅ **margin**: (profit / revenue) × 100%

## 🔍 Status dari Test Hasil

Dari test dry-run terlihat:
- **Found**: 3,804 records total yang bisa diupdate
- **Target**: Record dengan `hpp_average = 0` (default)
- **Success**: Command berhasil menghitung HPP baru dari ProductPrice
- **Calculation**: Profit dan margin ter-recalculate dengan benar

## ⚠️ Safety Features

- ✅ **Dry Run**: Preview tanpa mengubah data
- ✅ **Transaction Safety**: Auto rollback jika error
- ✅ **Progress Bar**: Real-time progress
- ✅ **Logging**: Semua activity tercatat
- ✅ **Limit**: Batasi jumlah untuk menghindari timeout

## 🔧 Troubleshooting

### Jika Memory Error
```bash
php artisan update:transaction-product-hpp --limit=200
```

### Jika Timeout
```bash
php artisan update:transaction-product-hpp --limit=500 --start_date=2024-08-01 --end_date=2024-08-07
```

### Monitor Progress
```bash
# Check log file
tail -f storage/logs/laravel.log
```

## 📊 Expected Results

Setelah menjalankan command:
- HPP yang tadinya 0 akan ter-update dengan nilai dari ProductPrice
- Profit calculation akan lebih akurat
- Margin percentage akan ter-recalculate
- Report penjualan akan menampilkan data yang lebih presisi

## 🎯 Recommended Usage

1. **Pertama kali**: `--dry-run --limit=10` untuk preview
2. **Testing**: `--limit=100` untuk test kecil
3. **Production**: `--limit=1000-2000` untuk batch besar
4. **Maintenance**: Jalankan berkala untuk data baru
