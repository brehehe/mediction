# Dokumentasi Template Resep Obat

## 📋 Deskripsi

Template ini menyediakan dua jenis tampilan resep obat:

1. **Resep Asli** - Template resep obat standar untuk pencetakan resep
2. **Copy Resep** - Template khusus untuk salinan resep yang sudah ditebus

## 🎨 Fitur Template

### Resep Asli (`prescription.blade.php`)

-   **Header**: Logo klinik, judul resep, nomor resep
-   **Info Dokter**: Nama, spesialisasi, SIP, STR
-   **Info Pasien**: Data lengkap pasien dan diagnosis
-   **Tabel Obat**: Daftar obat dengan dosis dan aturan pakai
-   **Catatan**: Instruksi khusus untuk pasien
-   **Tanda Tangan**: Dokter dan apoteker

### Copy Resep (`prescription-copy.blade.php`)

-   **Indikator Copy**: Badge "COPY RESEP" yang mencolok
-   **Watermark**: Tulisan "COPY RESEP" di background
-   **Peringatan**: Notifikasi bahwa ini adalah copy dan tidak dapat ditebus
-   **Ketentuan**: Aturan penggunaan copy resep
-   **Warna Merah**: Skema warna khusus untuk membedakan dari resep asli

## 🚀 Cara Penggunaan

### 1. Routes

```php
// Daftar resep
Route::get('/prescription', 'PrescriptionController@index')->name('user.prescription.index');

// Lihat resep
Route::get('/prescription/view/{id}', 'PrescriptionController@show')->name('user.prescription.show');

// Cetak resep
Route::get('/prescription/print/{id}', 'PrescriptionController@print')->name('user.prescription.print');

// Lihat copy resep
Route::get('/prescription/copy/{id}', 'PrescriptionController@showCopy')->name('user.prescription.copy');

// Cetak copy resep
Route::get('/prescription/print-copy/{id}', 'PrescriptionController@printCopy')->name('user.prescription.print-copy');
```

### 2. Controller Usage

```php
// Menampilkan resep
public function show($transactionId)
{
    $transaction = Transaction::with(['patient', 'doctor', 'poly'])->findOrFail($transactionId);
    $prescriptionData = $this->preparePrescriptionData($transaction);

    return view('layout.receipt.prescription', $prescriptionData);
}

// Menampilkan copy resep
public function showCopy($transactionId)
{
    $transaction = Transaction::with(['patient', 'doctor', 'poly'])->findOrFail($transactionId);
    $prescriptionData = $this->preparePrescriptionData($transaction);
    $prescriptionData['isCopy'] = true;

    return view('layout.receipt.prescription-copy', $prescriptionData);
}
```

### 3. Blade Template Usage

```php
// Dalam view list resep
<a href="{{ route('user.prescription.print', $prescription->id) }}"
   class="btn btn-primary" target="_blank">
    <i class="fas fa-print"></i> Cetak Resep
</a>

<a href="{{ route('user.prescription.print-copy', $prescription->id) }}"
   class="btn btn-danger" target="_blank">
    <i class="fas fa-file-pdf"></i> Cetak Copy
</a>
```

### 4. JavaScript Usage

```javascript
// Cetak resep
function printPrescription(transactionId) {
    window.open(`/user/prescription/print/${transactionId}`, "_blank");
}

// Cetak copy resep
function printCopy(transactionId) {
    window.open(`/user/prescription/print-copy/${transactionId}`, "_blank");
}
```

## 📱 Responsive Design

-   **Desktop**: Layout penuh dengan grid yang optimal
-   **Mobile**: Responsif untuk viewing (bukan untuk print)
-   **Print**: Optimized untuk kertas A4

## 🎯 Customization

### Mengubah Logo/Header

```php
// Dalam template blade
<div class="logo-placeholder">
    <img src="{{ asset('logo/clinic-logo.png') }}" alt="Logo" style="max-width: 100%; height: auto;">
</div>
```

### Mengubah Warna Theme

```css
/* Untuk resep asli - biru */
.prescription-container {
    border: 2px solid #2196f3;
}

/* Untuk copy resep - merah */
.prescription-container {
    border: 2px solid #ff5722;
}
```

### Menambah Field Custom

```php
// Dalam controller
$prescriptionData = [
    'custom_field' => 'custom_value',
    // ... data lainnya
];
```

## 📊 Data Structure

### Prescription Data Format

```php
[
    'prescription' => [
        'number' => 'RCP-2025-0001',
        'date' => '16/07/2025',
        'time' => '14:06:42',
        'consultation_code' => 'POLI0001'
    ],
    'clinic' => [
        'name' => 'Klinik Sehat Mandiri',
        'address' => 'Jl. Kesehatan No. 123',
        'phone' => '(021) 1234-5678'
    ],
    'doctor' => [
        'name' => 'Dr. Ahmad Santoso, Sp.PD',
        'specialization' => 'Spesialis Penyakit Dalam',
        'sip' => '503/SIP/2023/DINKES-JKT',
        'str' => '11234567890123'
    ],
    'patient' => [
        'name' => 'Budi Santoso',
        'age' => '35 Tahun',
        'gender' => 'Laki-laki',
        'address' => 'Jl. Mawar No. 45',
        'phone' => '0812-3456-7890',
        'diagnosis' => 'Hipertensi Grade 1'
    ],
    'medicines' => [
        [
            'no' => 1,
            'name' => 'Amlodipine 5mg',
            'details' => 'Tablet, Generik',
            'dosage' => '1 x 1',
            'quantity' => '30 tablet',
            'instruction' => 'Diminum 1 tablet sehari...'
        ]
    ]
]
```

## 🔒 Security Features

-   **Permission Check**: Validasi akses sebelum menampilkan resep
-   **Company Isolation**: Resep hanya dapat dilihat dalam company yang sama
-   **Role-based Access**: Berbeda akses untuk dokter, apoteker, admin, dan pasien

## 📄 Print Features

-   **Auto-print**: JavaScript untuk auto-print
-   **Print Styles**: CSS khusus untuk print
-   **Paper Size**: A4 portrait orientation
-   **Watermark**: Untuk copy resep

## 🛠️ Installation & Setup

1. **Copy files** ke lokasi yang tepat:

    ```
    resources/views/layout/receipt/prescription.blade.php
    resources/views/layout/receipt/prescription-copy.blade.php
    resources/views/admin/prescription/index.blade.php
    app/Http/Controllers/Admin/Prescription/PrescriptionController.php
    public/js/prescription-print.js
    ```

2. **Add routes** ke `routes/web.php`

3. **Include JavaScript** dalam layout:

    ```html
    <script src="{{ asset('js/prescription-print.js') }}"></script>
    ```

4. **Add navigation** menu jika diperlukan

## 📝 Example Usage

```php
// Dalam Livewire component atau controller
public function printPrescription($transactionId) {
    return redirect()->route('user.prescription.print', $transactionId);
}

public function printCopy($transactionId) {
    return redirect()->route('user.prescription.print-copy', $transactionId);
}
```

## 🎨 Styling Guidelines

### Colors

-   **Primary**: #2196F3 (Blue)
-   **Copy**: #ff5722 (Red/Orange)
-   **Success**: #4CAF50 (Green)
-   **Warning**: #ff9800 (Orange)

### Typography

-   **Headers**: Arial, Bold, 18-24px
-   **Body**: Arial, Regular, 10-11px
-   **Labels**: Arial, Semi-bold, 9-10px

### Spacing

-   **Margins**: 8-20px
-   **Padding**: 8-15px
-   **Gaps**: 15-20px

## 📞 Support

Jika ada pertanyaan atau butuh customization lebih lanjut, silakan hubungi tim development.
