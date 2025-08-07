# Fitur Diskon Otomatis dari Deposit

## Deskripsi
Fitur ini memungkinkan sistem untuk secara otomatis menerapkan diskon pada transaksi berdasarkan nilai deposit yang tersedia. Ketika transaksi memiliki `deposit_id`, sistem akan:

1. Menggunakan `grand_total_price` dari deposit sebagai nilai diskon otomatis
2. Menonaktifkan field promosi dan diskon manual
3. Mengatur diskon sebagai nilai rupiah (bukan persentase)

## Implementasi

### 1. Perubahan di AdminSalePosRecipeIndex.php

#### Properties Baru:
```php
public $has_deposit = false;
public $deposit_discount_amount = 0;
```

#### Method Baru:
```php
public function checkDepositDiscount()
{
    if ($this->transaction && $this->transaction->deposit_id) {
        $deposit = $this->transaction->deposit;
        if ($deposit && $deposit->grand_total_price > 0) {
            $this->has_deposit = true;
            $this->deposit_discount_amount = $deposit->grand_total_price;
            
            // Set discount as rupiah amount equal to deposit total
            $this->discount_type = 'rupiah';
            $this->discount = number_format($this->deposit_discount_amount, 0, ',', '.');
            
            // Disable promotion selection since deposit takes priority
            $this->promotion_simplified_id = null;
        }
    }
}
```

#### Modifikasi Method Existing:
- `updatedDiscountType()`: Mencegah perubahan tipe diskon ketika ada deposit
- `updatedDiscount()`: Mencegah perubahan manual nilai diskon ketika ada deposit  
- `updatedPromotionSimplifiedId()`: Mencegah penggunaan promosi ketika ada deposit

### 2. Perubahan di View (admin-sale-pos-recipe-index.blade.php)

#### Bagian Promosi:
- Menambahkan kondisi `{{ $has_deposit ? 'disabled' : '' }}` pada select promosi
- Menampilkan pesan khusus ketika deposit aktif
- Menampilkan informasi deposit dengan styling khusus

#### Bagian Diskon:
- Menambahkan kondisi `{{ $has_deposit ? 'readonly' : '' }}` pada input diskon
- Menonaktifkan opsi persentase ketika ada deposit
- Menampilkan pesan informatif bahwa diskon diatur otomatis

## Cara Penggunaan

1. **Buat Transaksi dengan Deposit:**
   ```php
   $transaction = Transaction::create([
       'deposit_id' => $deposit->id,
       // ... field lainnya
   ]);
   ```

2. **Sistem Otomatis:**
   - Ketika component dimount, sistem akan mendeteksi deposit
   - Diskon akan diatur otomatis sesuai nilai `grand_total_price` deposit
   - Field promosi dan diskon manual akan dinonaktifkan

## Interface User

### Ketika Ada Deposit:
- **Promosi:** Field disabled dengan pesan "Nonaktif karena deposit"
- **Diskon:** Field readonly dengan nilai otomatis dari deposit
- **Styling:** Warna orange untuk menandakan mode deposit aktif

### Ketika Tidak Ada Deposit:
- Semua field promosi dan diskon berfungsi normal
- User dapat memilih promosi atau mengatur diskon manual

## Validasi

### Frontend:
- Field disabled/readonly mencegah perubahan manual
- Pesan informatif menjelaskan status deposit

### Backend:
- Method `updatedDiscount()` mengkembalikan nilai ke deposit amount jika diubah
- Method `updatedPromotionSimplifiedId()` mengosongkan promosi jika ada deposit

## Log

Sistem mencatat aktivitas deposit discount:
```php
Log::info('Deposit discount applied', [
    'transaction_id' => $this->transaction_id,
    'deposit_id' => $this->transaction->deposit_id,
    'deposit_amount' => $this->deposit_discount_amount
]);
```

## Testing

### Scenario 1: Transaksi dengan Deposit
1. Buat transaction dengan deposit_id
2. Akses halaman POS resep
3. Verifikasi:
   - Field promosi disabled
   - Field diskon readonly dengan nilai deposit
   - Diskon tipe otomatis "rupiah"

### Scenario 2: Transaksi tanpa Deposit  
1. Buat transaction tanpa deposit_id
2. Akses halaman POS resep
3. Verifikasi:
   - Field promosi dan diskon normal
   - Dapat memilih promosi
   - Dapat mengatur diskon manual

### Scenario 3: Update Nilai Deposit
1. Ubah nilai grand_total_price deposit
2. Refresh halaman POS
3. Verifikasi diskon otomatis terupdate

## Dependencies

- Model `Deposit` dengan relasi ke `Transaction`
- Field `deposit_id` di tabel `transactions`
- Import `App\Models\Deposit\Deposit` di component

## Notes

- Deposit discount memiliki prioritas tertinggi (override promosi)
- Hanya tipe diskon "rupiah" yang didukung untuk deposit
- Sistem mencegah manipulasi manual ketika deposit aktif
- Logging untuk audit trail dan debugging
