<div>
    <div class="mb-4">
        <div class="flex items-center justify-between">
            <div>
                <h1 class="text-2xl font-bold text-[#1E3A8A]">Detail Penjualan</h1>
            </div>
        </div>
    </div>
    <div class="space-y-6 mb-6">
        <!-- SECTION 1: Informasi Umum Produk -->
        <div class="p-6 bg-white shadow rounded-lg">
            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                <div>
                    <label class="block text-sm font-medium text-gray-700">Kode</label>
                    <input type="text" value="{{ $transaction->code ?? '' }}" placeholder="Contoh: Kode" disabled class="mt-1 form-control" />
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700">Pasien</label>
                    <input type="text" value="{{ $transaction->patient_name ?? '' }}" placeholder="Contoh: Pasien" disabled class="mt-1 form-control" />
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700">Tanggal</label>
                    <input type="text" value="{{ $transaction->created_at->format('Y-m-d') ?? '' }}" placeholder="Contoh: Tanggal" disabled class="mt-1 form-control" />
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700">Tipe</label>
                    <input type="text" value="{{ Str::title(Str::replace('-', ' ', $transaction->type)) ?? '' }}" placeholder="Contoh: Tipe" disabled class="mt-1 form-control" />
                </div>
            </div>
        </div>
    </div>
    <div class="bg-white/80 backdrop-blur-sm rounded-xl shadow-lg border border-gray-100 overflow-hidden mb-6">
        <div class="table-container">
            <table class="table">
                <thead>
                    <tr>
                        <th class="w-1 center">No</th>
                        <th>Produk </th>
                        <th>Harga</th>
                        <th>Quantity</th>
                        <th>Total</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($transaction->transactionDetails as $item)
                        <tr>
                            <td class="center">{{ $loop->iteration }}</td>
                            <td>{{ $item->product->name }}</td>
                            <td>Rp {{ number_format($item->price, 0, ',', '.') }}</td>
                            <td>{{ $item->quantity }}</td>
                            <td>Rp {{ number_format($item->sub_total_price, 0, ',', '.') }}</td>
                        </tr>
                    @endforeach
                </tbody>
                <tfoot>
                    <tr>
                        <th colspan="4" class="right font-bold">Sub Total</th>
                        <th class="font-bold">Rp {{ number_format($transaction->sub_total_price, 0, ',', '.') }}</th>
                    </tr>
                    <tr>
                        <th colspan="4" class="right font-bold">Diskon</th>
                        <th class="font-bold">Rp {{ number_format($transaction->discount_value, 0, ',', '.') }}</th>
                    </tr>
                    <tr>
                        <th colspan="4" class="right font-bold">Grand Total</th>
                        <th class="font-bold">Rp {{ number_format($transaction->grand_total_price, 0, ',', '.') }}</th>
                    </tr>
                </tfoot>
            </table>
        </div>
    </div>
</div>
