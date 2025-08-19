# Top Products dan Charts Features

## Fitur yang Ditambahkan

### 1. Top 10 Produk Terlaris
- Menampilkan daftar 10 produk terlaris berdasarkan total penjualan
- Ranking 1-3 mendapat highlight khusus (warna kuning)
- Menampilkan:
  - Nama produk
  - Jumlah quantity terjual
  - Total penjualan (Rupiah)
  - Jumlah transaksi

### 2. Chart Penjualan Top 5 Produk
- Chart berbentuk doughnut/donut chart
- Menampilkan top 5 produk terlaris
- Interactive tooltip menampilkan:
  - Nama produk
  - Total penjualan dalam format Rupiah
  - Quantity terjual
- Chart otomatis update ketika filter diubah

### 3. Summary Cards
- **Total Produk Terjual**: Jumlah keseluruhan quantity produk yang terjual
- **Total Penjualan**: Total revenue dari penjualan produk
- **Total Transaksi**: Jumlah transaksi yang melibatkan produk
- **Rata-rata per Transaksi**: Nilai rata-rata per transaksi

### 4. Export Functionality (Coming Soon)
- Tombol export untuk download data top products dalam format CSV
- Method `exportTopProducts()` sudah tersedia di component

## Filter yang Didukung
Semua fitur akan otomatis ter-filter berdasarkan:
- **Tanggal**: Dari tanggal dan sampai tanggal
- **Tipe Transaksi**: Non Resep, Resep, Konsultasi
- **Pabrik**: Filter berdasarkan pabrik produk
- **Produk**: Filter produk spesifik

## Technical Implementation

### Livewire Component
- File: `app/Livewire/Admin/Report/SaleProduct/AdminReportSaleProductIndex.php`
- Method `getTopProducts()`: Query top products dengan agregasi
- Method `buildChartData()`: Generate data untuk Chart.js
- Property `$chartData`: Menyimpan data chart yang reactive

### View Template
- File: `resources/views/livewire/admin/report/sale-product/admin-report-sale-product-index.blade.php`
- Grid layout responsif (2 kolom untuk desktop, 1 kolom untuk mobile)
- Chart.js integration dengan dynamic canvas ID
- Event listener untuk Livewire updates

### JavaScript Chart
- Library: Chart.js
- Type: Doughnut chart
- Responsive dan interactive
- Auto-update saat filter berubah
- Fallback message untuk data kosong

## Data Source
- Hanya menampilkan transaksi dengan status **'completed'**
- Data diambil dari tabel `transaction_products` dengan relasi ke `transactions`
- Agregasi berdasarkan:
  - `SUM(quantity)` untuk total quantity
  - `SUM(total)` untuk total penjualan
  - `COUNT(*)` untuk jumlah transaksi

## Browser Compatibility
- Mendukung semua browser modern yang support Chart.js
- Responsive design untuk desktop dan mobile
- Graceful fallback untuk error handling
