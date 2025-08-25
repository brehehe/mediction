# Deposit Detail Component Usage Example

## Component: AdminMasterDepositDetailIndex

Komponen ini sekarang mendukung dua mode berbeda: **create** dan **view** berdasarkan route yang diakses.

### 1. Routes yang Tersedia

```php
// routes/web.php

// Route untuk membuat deposit baru
Route::get('/user/master/deposit/create', 'Deposit\Detail\AdminMasterDepositDetailIndex')
    ->name('user.master.deposit.create');

// Route untuk melihat dan mengedit detail deposit
Route::get('/user/master/deposit/detail/{id}', 'Deposit\Detail\AdminMasterDepositDetailIndex')
    ->name('user.master.deposit.detail');

// Route untuk daftar deposit
Route::get('/user/master/deposit', 'Deposit\AdminMasterDepositIndex')
    ->name('user.master.deposit');
```

### 2. Cara Penggunaan dari AdminMasterDepositIndex

```php
// Di AdminMasterDepositIndex.php

public function createDeposit()
{
    return redirect()->route('user.master.deposit.create');
}

public function editDeposit($id)
{
    return redirect()->route('user.master.deposit.detail', ['id' => $id]);
}
```

### 3. Mode Create (Route: /user/master/deposit/create)

**Diakses melalui:**
- URL: `/user/master/deposit/create`
- Route name: `user.master.deposit.create`

**Fitur:**
- Form untuk membuat deposit baru
- Field: Kode deposit (auto-generated), pasien, tipe user, quantity, judul, deskripsi
- Validasi form yang proper
- Setelah berhasil dibuat, otomatis redirect ke mode view

### 4. Mode View (Route: /user/master/deposit/detail/{id})

**Diakses melalui:**
- URL: `/user/master/deposit/detail/{deposit_id}`
- Route name: `user.master.deposit.detail`
- Parameter: `id` (deposit ID)

**Fitur:**
- Tampilan detail deposit yang sudah ada
- Tabel items dengan operasi CRUD
- Tabel payments dengan operasi CRUD
- Summary card dengan kalkulasi real-time
- Tombol untuk menambah item dan pembayaran

### 5. Component Mount Logic

Component secara otomatis mendeteksi mode berdasarkan route:

```php
public function mount($id = null)
{
    // Determine mode based on route
    $routeName = request()->route()->getName();

    if ($routeName === 'user.master.deposit.create') {
        $this->mode = 'create';
        $this->mountCreateMode();
    } else {
        $this->mode = 'view';
        $this->mountViewMode($id);
    }
}
```

### 6. Navigation Functions

```php
// Redirect ke create mode
public function switchToCreateMode()
{
    return redirect()->route('user.master.deposit.create');
}

// Redirect ke view mode dengan deposit ID
public function switchToViewMode($depositId = null)
{
    if ($depositId) {
        return redirect()->route('user.master.deposit.detail', ['id' => $depositId]);
    }
    return redirect()->route('user.master.deposit');
}
```

### 7. Alur Kerja

#### Create Flow:
1. User klik "Buat Deposit" dari halaman index
2. Redirect ke `/user/master/deposit/create`
3. Component otomatis masuk mode 'create'
4. User mengisi form deposit dasar
5. Klik "Buat Deposit" → deposit tersimpan
6. Otomatis redirect ke `/user/master/deposit/detail/{id}` (mode view)
7. User bisa menambah items dan payments

#### View Flow:
1. User klik deposit dari halaman index
2. Redirect ke `/user/master/deposit/detail/{id}`
3. Component otomatis masuk mode 'view'
4. Menampilkan detail deposit berdasarkan ID
5. User bisa menambah/edit/hapus items dan payments
6. Melihat summary real-time

### 8. Contoh Blade Template

```blade
<!-- resources/views/admin/deposit/index.blade.php -->
<div>
    <!-- Tombol Create -->
    <a href="{{ route('user.master.deposit.create') }}" class="btn btn-primary">
        Buat Deposit Baru
    </a>

    <!-- Tabel Deposits -->
    @foreach($deposits as $deposit)
        <tr>
            <td>{{ $deposit->code }}</td>
            <td>{{ $deposit->patient->name }}</td>
            <td>
                <a href="{{ route('user.master.deposit.detail', $deposit->id) }}"
                   class="btn btn-sm btn-info">
                    Lihat Detail
                </a>
            </td>
        </tr>
    @endforeach
</div>
```

### 9. URL Examples

```
# Create deposit
GET /user/master/deposit/create

# View deposit detail
GET /user/master/deposit/detail/123

# List deposits
GET /user/master/deposit
```

### 10. Benefits of This Approach

- **SEO Friendly**: URLs yang jelas dan berbeda untuk create vs view
- **Bookmarkable**: User bisa bookmark URL specific untuk deposit tertentu
- **REST-like**: Mengikuti konvensi REST untuk resource management
- **Simple Navigation**: Tidak perlu parameter mode yang membingungkan
- **Auto-detection**: Component otomatis mendeteksi mode dari route
