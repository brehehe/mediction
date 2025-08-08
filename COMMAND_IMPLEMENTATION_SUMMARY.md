# IMPLEMENTASI COMMAND GENERATE TRANSACTION PRODUCT REPORT

## ✅ FITUR YANG TELAH DIIMPLEMENTASIKAN

### 1. **Command Console (GenerateTransactionProductReport.php)**

#### A. Signature & Options:
```bash
php artisan report:transaction-product [options]
```

**Options:**
- `--transaction_id=ID` - Process transaksi spesifik
- `--company_id=ID` - Process company spesifik
- `--start_date=YYYY-MM-DD` - Tanggal mulai
- `--end_date=YYYY-MM-DD` - Tanggal akhir
- `--force` - Force recreate existing records
- `--dry-run` - Preview tanpa membuat perubahan

#### B. Core Features:
- ✅ **Dual Source Processing** - Process dari TransactionRecipe dan TransactionDetail
- ✅ **Duplicate Prevention** - Cek existing records sebelum create
- ✅ **Force Recreate** - Option untuk recreate existing data
- ✅ **Dry Run Mode** - Preview mode untuk testing
- ✅ **Progress Tracking** - Progress bar dan real-time feedback
- ✅ **Error Handling** - Individual error handling per record
- ✅ **Transaction Safety** - Database transaction dengan rollback
- ✅ **Comprehensive Logging** - Log ke Laravel log system

### 2. **Calculation Logic Sesuai Original**

#### A. HPP Price Retrieval:
```php
$hppPrice = ProductPrice::where([
    'product_id' => $productId,
    'company_id' => $companyId,
    'branch_id' => $branchId,
    'is_updated' => true
])->value('hpp_average');
```

#### B. Profit & Margin Calculation:
```php
$profit = ($sellingPrice - $hppPrice) * $quantity;

if ($sellingPrice > 0 && $quantity > 0) {
    $margin = ($profit / ($sellingPrice * $quantity)) * 100;
} else {
    $margin = 0;
}

// Batasi margin ke rentang -100 s/d 100, lalu bulatkan
$margin = max(min($margin, 100), -100);
$margin = round($margin);
```

### 3. **Data Validation & Filtering**

#### A. Source Data Requirements:
- ✅ Transaction status = 'completed'
- ✅ product_id tidak null
- ✅ quantity > 0
- ✅ Product dan Transaction harus exist

#### B. Duplicate Prevention:
- ✅ TransactionRecipe: Cek `transaction_id + transaction_recipe_id + product_id`
- ✅ TransactionDetail: Cek `transaction_id + transaction_detail_id + product_id`

### 4. **Output Record Structure**

```php
TransactionProduct::create([
    'transaction_id' => $transaction->id,
    'user_id' => $transaction->patient_id,
    'user_name' => $transaction->patient_name ?? '',
    'transaction_recipe_id' => $recipe->id, // atau null untuk detail
    'transaction_detail_id' => $detail->id, // atau null untuk recipe
    'product_id' => $product->id,
    'product_name' => $product->name,
    'quantity' => $quantity,
    'price' => $sellingPrice,
    'total' => $subTotalPrice,
    'hpp_average' => $hppPrice,
    'hpp_total' => $hppPrice * $quantity,
    'profit' => $profit,
    'margin' => $margin, // Integer sesuai original
    'company_id' => $transaction->company_id,
    'order' => $record->order ?? 0,
]);
```

## 🚀 PENGGUNAAN COMMAND

### 1. **Basic Usage**
```bash
# Preview semua data
php artisan report:transaction-product --dry-run

# Generate semua data
php artisan report:transaction-product
```

### 2. **Filtered Processing**
```bash
# Transaksi spesifik
php artisan report:transaction-product --transaction_id=uuid-here

# Company dan date range
php artisan report:transaction-product --company_id=uuid-here --start_date=2025-01-01 --end_date=2025-01-31

# Force recreate
php artisan report:transaction-product --force --transaction_id=uuid-here
```

### 3. **Batch Processing**
```bash
# Process per bulan untuk data besar
php artisan report:transaction-product --start_date=2025-01-01 --end_date=2025-01-31
php artisan report:transaction-product --start_date=2025-02-01 --end_date=2025-02-28
```

## 📊 OUTPUT & MONITORING

### 1. **Progress Display**
```
Processing TransactionRecipe data...
Found 1250 transaction recipes to process
████████████████████████████████████████ 100% (1250/1250)

Processing TransactionDetail data...
Found 2340 transaction details to process
████████████████████████████████████████ 100% (2340/2340)
```

### 2. **Summary Report**
```
=== TRANSACTION PRODUCT GENERATION SUMMARY ===
Execution time: 45.67 seconds
Processed records: 3590
Created records: 3590
Skipped records: 0
Error records: 0
=== END SUMMARY ===
```

### 3. **Error Reporting**
- Real-time error display during processing
- Continuation meski ada error individual
- Detailed error logging ke Laravel log

## 🔧 ADVANCED FEATURES

### 1. **Dry Run Mode**
```bash
php artisan report:transaction-product --dry-run --start_date=2025-01-01 --end_date=2025-01-07
# Output: "This was a dry run - no changes were made to the database."
```

### 2. **Force Recreate**
```bash
php artisan report:transaction-product --force --transaction_id=specific-id
# Akan delete existing records dan create ulang
```

### 3. **Memory & Performance Optimization**
```bash
# Increase memory limit
php -d memory_limit=1G artisan report:transaction-product

# Disable time limit
php -d max_execution_time=0 artisan report:transaction-product
```

## 🗂️ DOKUMENTASI & EXAMPLES

### 1. **Files Created:**
- `app/Console/Commands/GenerateTransactionProductReport.php` - Main command
- `TRANSACTION_PRODUCT_COMMAND_DOCS.md` - Comprehensive documentation
- `app/Console/Commands/Examples/TransactionProductCommandExamples.php` - Usage examples

### 2. **Documentation Coverage:**
- ✅ Complete command reference
- ✅ All options explained with examples
- ✅ Troubleshooting guide
- ✅ Performance optimization tips
- ✅ Validation queries
- ✅ Best practices

## ✅ TESTING & VALIDATION

### 1. **Command Registration**
```bash
php artisan list | grep report
# Output: report:transaction-product  Generate TransactionProduct records...
```

### 2. **Help Documentation**
```bash
php artisan report:transaction-product --help
# Shows all options and descriptions
```

### 3. **Validation Queries**
```sql
-- Count comparison
SELECT
  (SELECT COUNT(*) FROM transaction_recipes WHERE product_id IS NOT NULL AND quantity > 0) as recipe_count,
  (SELECT COUNT(*) FROM transaction_products WHERE transaction_recipe_id IS NOT NULL) as product_recipe_count;

-- Data integrity check
SELECT tp.*, tr.quantity as recipe_qty, td.quantity as detail_qty
FROM transaction_products tp
LEFT JOIN transaction_recipes tr ON tp.transaction_recipe_id = tr.id
LEFT JOIN transaction_details td ON tp.transaction_detail_id = td.id
WHERE tp.quantity != COALESCE(tr.quantity, td.quantity, 0);
```

## 🎯 HASIL AKHIR

### ✅ **Command Siap Production:**
1. **Robust Error Handling** - Tidak akan crash meski ada error individual
2. **Transaction Safety** - Database transaction dengan rollback
3. **Duplicate Prevention** - Tidak akan create duplicate records
4. **Memory Efficient** - Process with pagination dan eager loading
5. **Comprehensive Logging** - Full audit trail
6. **Flexible Filtering** - Multiple filter options
7. **Progress Tracking** - Real-time feedback
8. **Dry Run Mode** - Safe testing

### ✅ **Calculation Accuracy:**
- HPP price dari ProductPrice sesuai company/branch
- Profit calculation: `(sellingPrice - hppPrice) * quantity`
- Margin calculation: Persentase dengan limit -100 to 100, rounded
- Format sesuai dengan method `createTransactionProduct` original

### ✅ **Data Integrity:**
- Cek existing records mencegah duplicate
- Validasi source data requirements
- Proper field mapping sesuai migration
- Preserve timestamps dari source records

**Kesimpulan:** Command telah siap untuk production use dengan semua fitur yang diminta - dapat memproses data dari TransactionRecipe dan TransactionDetail, menghitung profit/margin dengan akurat, dan mencegah duplicate records.
