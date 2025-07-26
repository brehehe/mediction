# 🚀 Optimasi Seeding CSV untuk 1 Juta Data

## 📊 Perbandingan Performa

| Method | Estimasi Waktu (1M data) | Memory Usage | Complexity | Rekomendasi |
|--------|---------------------------|--------------|------------|-------------|
| **Original (create)** | 8-12 jam | Tinggi | Rendah | ❌ Tidak direkomendasikan |
| **Bulk Insert** | 2-5 menit | Sedang | Sedang | ✅ Direkomendasikan |
| **League CSV** | 3-6 menit | Rendah | Sedang | ✅ Untuk file besar |
| **LOAD DATA INFILE** | 30-60 detik | Sangat Rendah | Tinggi | ⭐ Tercepat (MySQL only) |
| **Queue Jobs** | 1-3 menit | Rendah | Tinggi | ⚡ Parallel processing |

## 🛠️ Method 1: Bulk Insert (Direkomendasikan)

### Keunggulan:
- ✅ **Sangat cepat** - 1000x lebih cepat dari create()
- ✅ **Memory efficient** dengan chunking
- ✅ **Cross-database** compatibility
- ✅ **Progress tracking** dengan progress bar
- ✅ **Error handling** yang baik

### Cara Penggunaan:
```bash
# Menggunakan seeder yang sudah diupdate
php artisan db:seed --class=CodeSeeder

# Atau menggunakan command custom
php artisan import:observation-codes /path/to/file.csv --method=bulk --chunk-size=1000
```

### Optimasi Tambahan:
```php
// Dalam seeder, tambahkan konfigurasi ini untuk performa maksimal
DB::statement('SET autocommit=0;');
DB::statement('SET unique_checks=0;');
DB::statement('SET foreign_key_checks=0;');

// Proses bulk insert...

DB::statement('SET foreign_key_checks=1;');
DB::statement('SET unique_checks=1;');
DB::statement('SET autocommit=1;');
```

## ⚡ Method 2: LOAD DATA INFILE (Tercepat)

### Keunggulan:
- 🚀 **Tercepat** - Native MySQL operation
- 💾 **Memory usage minimal**
- 🎯 **Direct file to database** transfer

### Persyaratan:
- Hanya untuk **MySQL/MariaDB**
- File harus **accessible** oleh MySQL server
- User harus punya **FILE privilege**

### Setup MySQL:
```sql
-- Grant privilege (sebagai admin)
GRANT FILE ON *.* TO 'your_user'@'localhost';

-- Enable local_infile
SET GLOBAL local_infile = 1;
```

### Format CSV yang dibutuhkan:
```csv
LOINC_NUM,LONG_COMMON_NAME
"1001-7","Erythrocyte sedimentation rate"
"1002-5","Leukocyte esterase"
```

## 🔄 Method 3: Queue Jobs (Parallel Processing)

### Keunggulan:
- 🎯 **Parallel processing** - Multiple workers
- 📊 **Scalable** - Bisa handle file gigantic
- 🔄 **Resumable** - Jika ada yang gagal, bisa retry
- 📈 **Monitoring** - Track progress per chunk

### Setup Queue:
```bash
# Install Redis (recommended)
composer require predis/predis

# Update .env
QUEUE_CONNECTION=redis

# Run workers (multiple terminals)
php artisan queue:work --queue=default --tries=3
php artisan queue:work --queue=default --tries=3
php artisan queue:work --queue=default --tries=3
```

### Penggunaan:
```bash
# Split dan process dengan jobs
php artisan import:observation-codes /path/to/file.csv --method=jobs --chunk-size=5000

# Monitor jobs
php artisan queue:monitor
```

## 📝 Method 4: League CSV (Memory Efficient)

### Keunggulan:
- 💾 **Memory efficient** untuk file besar
- 🔧 **Feature rich** - Validasi, transformasi
- 🛡️ **Error handling** yang robust

### Install:
```bash
composer require league/csv
```

### Penggunaan:
```bash
php artisan import:observation-codes /path/to/file.csv --method=league --chunk-size=1000
```

## 🔧 Tips Optimasi Database

### 1. Konfigurasi MySQL untuk Import Besar:
```sql
-- Increase buffer sizes
SET GLOBAL innodb_buffer_pool_size = 2G;
SET GLOBAL bulk_insert_buffer_size = 256M;
SET GLOBAL myisam_sort_buffer_size = 128M;

-- Disable logging temporarily
SET GLOBAL general_log = 'OFF';
SET GLOBAL slow_query_log = 'OFF';
```

### 2. Index Strategy:
```php
// Hapus index sebelum import
Schema::table('master_observation_codes', function (Blueprint $table) {
    $table->dropIndex('code_index'); // jika ada
});

// Import data...

// Tambah index setelah import
Schema::table('master_observation_codes', function (Blueprint $table) {
    $table->index('code');
});
```

### 3. Transaction Batching:
```php
DB::transaction(function () use ($dataChunk) {
    DB::table('master_observation_codes')->insert($dataChunk);
}, 3); // Max 3 retry attempts
```

## 📊 Monitoring & Progress Tracking

### 1. Progress Bar pada Console:
```php
$progressBar = $this->output->createProgressBar($totalRecords);
$progressBar->setFormat('verbose');
$progressBar->start();

// Dalam loop
$progressBar->advance($batchSize);
$progressBar->setMessage("Processing batch $currentBatch/$totalBatches");
```

### 2. Memory Monitoring:
```php
echo "Memory usage: " . round(memory_get_usage(true) / 1024 / 1024, 2) . " MB\n";
echo "Peak memory: " . round(memory_get_peak_usage(true) / 1024 / 1024, 2) . " MB\n";
```

### 3. Database Statistics:
```php
$beforeCount = MasterObservationCode::count();
// Import process...
$afterCount = MasterObservationCode::count();
$imported = $afterCount - $beforeCount;
echo "Imported: {$imported} records\n";
```

## 🚨 Error Handling & Recovery

### 1. Checksum Validation:
```php
// Hitung total baris di file
$expectedCount = $this->countFileLines($file) - 1; // minus header

// Bandingkan dengan database
$actualCount = MasterObservationCode::count();

if ($expectedCount !== $actualCount) {
    $this->error("Mismatch! Expected: {$expectedCount}, Actual: {$actualCount}");
}
```

### 2. Duplicate Detection:
```php
// Cek duplicate sebelum insert
$existingCodes = MasterObservationCode::pluck('code')->toArray();
$dataChunk = array_filter($dataChunk, function($item) use ($existingCodes) {
    return !in_array($item['code'], $existingCodes);
});
```

### 3. Rollback Strategy:
```php
try {
    DB::beginTransaction();

    // Backup existing data
    $backupTable = 'master_observation_codes_backup_' . date('Y_m_d_H_i_s');
    DB::statement("CREATE TABLE {$backupTable} AS SELECT * FROM master_observation_codes");

    // Import process...

    DB::commit();

    // Cleanup backup after successful import
    DB::statement("DROP TABLE {$backupTable}");

} catch (\Exception $e) {
    DB::rollback();
    $this->error("Import failed: " . $e->getMessage());

    // Restore from backup if needed
    // DB::statement("INSERT INTO master_observation_codes SELECT * FROM {$backupTable}");
}
```

## 🎯 Best Practices

### 1. Pre-Processing:
```bash
# Validate CSV format
head -n 5 your_file.csv

# Check file size
du -h your_file.csv

# Count lines
wc -l your_file.csv
```

### 2. Environment Setup:
```bash
# Increase PHP limits
php -d memory_limit=2G -d max_execution_time=0 artisan import:observation-codes file.csv
```

### 3. Database Preparation:
```sql
-- Optimize table for bulk insert
ALTER TABLE master_observation_codes ENGINE=MyISAM;

-- After import, convert back to InnoDB
ALTER TABLE master_observation_codes ENGINE=InnoDB;
```

## 📈 Performa Testing

### Benchmark Command:
```bash
# Test dengan file kecil dulu
time php artisan import:observation-codes test_1000.csv --method=bulk

# Scale up
time php artisan import:observation-codes test_10000.csv --method=bulk
time php artisan import:observation-codes test_100000.csv --method=bulk
```

### Monitoring Tools:
```bash
# Monitor MySQL process
mysqladmin -u root -p processlist

# Monitor system resources
htop
iotop -o
```

## 🚀 Rekomendasi Final

### Untuk File < 100K records:
- Gunakan **Bulk Insert** method
- Chunk size: 1000-2000

### Untuk File 100K - 1M records:
- Gunakan **LOAD DATA INFILE** (MySQL) atau **Bulk Insert**
- Chunk size: 5000-10000

### Untuk File > 1M records:
- Gunakan **Queue Jobs** dengan **Bulk Insert**
- Chunk size: 10000-50000
- Multiple workers

### Emergency Fast Import:
```bash
# Untuk situasi darurat (fastest possible)
php artisan import:observation-codes file.csv --method=load-data --truncate
```

---

## 💡 Tips Tambahan

1. **Test dulu** dengan sample data kecil
2. **Backup database** sebelum import besar
3. **Monitor memory** dan disk space
4. **Schedule import** pada jam low-traffic
5. **Validate results** setelah import

Dengan implementasi di atas, import 1 juta data bisa selesai dalam **1-5 menit** dibanding **8-12 jam** dengan method lama! 🚀
