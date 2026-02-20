<div>
    <div class="mb-4">
        <div class="flex items-center justify-between">
            <div>
                <h1 class="text-2xl font-bold text-[#1E3A8A]">Laporan Tindakan</h1>
            </div>
        </div>
    </div>

    {{-- Filters --}}
    <div class="bg-white/80 backdrop-blur-sm rounded-xl shadow-lg border border-gray-100 p-4 mb-4">
        <div class="grid grid-cols-1 md:grid-cols-4 gap-4">
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-2">Perawat</label>
                <select wire:model.live="nurse_id" class="form-control">
                    <option value="">Semua Perawat</option>
                    @foreach($nurses as $nurse)
                        <option value="{{ $nurse->id }}">{{ $nurse->name }}</option>
                    @endforeach
                </select>
            </div>
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-2">Dokter</label>
                <select wire:model.live="doctor_id" class="form-control">
                    <option value="">Semua Dokter</option>
                    @foreach($doctors as $doctor)
                        <option value="{{ $doctor->id }}">{{ $doctor->name }}</option>
                    @endforeach
                </select>
            </div>
             <div class="flex items-end md:col-start-4">
                {{-- Placeholder if needed, or move reset button here if added --}}
            </div>
        </div>
    </div>

    <div class="flex flex-col sm:flex-row justify-between items-start sm:items-center mb-4 gap-4">
        <div class="flex items-center">
            <span class="text-sm text-gray-700 mr-2">Tampil</span>
            <select class="mt-1 form-control" wire:model.live='perPage'>
                <option value="5">5</option>
                <option value="10">10</option>
                <option value="25">25</option>
                <option value="50">50</option>
                <option value="100">100</option>
            </select>
            <span class="text-sm text-gray-700 ml-2">data</span>
        </div>
    </div>

    <div class="bg-white/80 backdrop-blur-sm rounded-xl shadow-lg border border-gray-100 overflow-hidden mb-6">
        <div class="table-container">
            <table class="table">
                <thead>
                    <tr>
                        <th class="w-1 center">No</th>
                        <th>Tanggal</th>
                        <th>Kode Transaksi</th>
                        <th>Tindakan / Produk</th>
                        <th>Perawat</th>
                        <th>Dokter</th>
                        <th>Harga</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($details as $index => $detail)
                        <tr>
                            <td class="center">{{ $details->firstItem() + $index }}</td>
                            <td>{{ $detail->transaction ? \Carbon\Carbon::parse($detail->transaction->created_at)->locale('id')->isoFormat('D MMMM Y HH:mm') : '-' }}</td>
                            <td>{{ $detail->transaction->code ?? '-' }}</td>
                            <td>{{ $detail->product->name ?? $detail->name }}</td>
                            <td>{{ $detail->nurse->name ?? '-' }}</td>
                            <td>{{ $detail->doctor->name ?? '-' }}</td>
                            <td>{{ number_format($detail->sub_total_price, 0, ',', '.') }}</td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="no-data">Tidak ada data</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <!-- Pagination -->
        <div class="px-5 py-4 bg-gray-50/80 border-t border-gray-200">
             {{ $details->links('vendor.livewire.custom') }}
        </div>
    </div>
</div>
