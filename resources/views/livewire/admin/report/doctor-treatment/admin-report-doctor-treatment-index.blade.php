<div>
    <div class="mb-4">
        <div class="flex items-center justify-between">
            <div>
                <h1 class="text-2xl font-bold text-[#1E3A8A]">
                    Laporan Rekap Perawatan Dokter
                </h1>
            </div>
            <div>
                <button
                    wire:click="exportExcel"
                    wire:loading.attr="disabled"
                    class="inline-flex items-center gap-1.5 px-4 py-2 text-sm font-semibold text-white bg-emerald-600 hover:bg-emerald-700 rounded-lg transition-colors shadow-sm disabled:opacity-50">
                    <i class="fa-solid fa-file-excel" wire:loading.remove wire:target="exportExcel"></i>
                    <i class="fa-solid fa-spinner fa-spin" wire:loading wire:target="exportExcel"></i>
                    Export Excel
                </button>
            </div>
        </div>
    </div>

    {{-- Filters --}}
    <div class="bg-white/80 backdrop-blur-sm rounded-xl shadow-lg border border-gray-100 p-4 mb-4">
        <div class="grid grid-cols-1 md:grid-cols-4 gap-4 items-end">
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-2">Tipe Filter</label>
                <select wire:model.live="filter_type" class="form-control w-full">
                    <option value="range">Rentang Tanggal</option>
                    <option value="monthly">Bulanan</option>
                    <option value="yearly">Tahunan</option>
                </select>
            </div>

            @if($filter_type === 'range')
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">Tanggal Mulai</label>
                    <input type="date" wire:model.live="start_date" class="form-control w-full" />
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">Tanggal Selesai</label>
                    <input type="date" wire:model.live="end_date" class="form-control w-full" />
                </div>
            @elseif($filter_type === 'monthly')
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">Bulan</label>
                    <select wire:model.live="month" class="form-control w-full">
                        @foreach($monthsList as $num => $name)
                            <option value="{{ $num }}">{{ $name }}</option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">Tahun</label>
                    <select wire:model.live="year" class="form-control w-full">
                        @foreach($years as $yr)
                            <option value="{{ $yr }}">{{ $yr }}</option>
                        @endforeach
                    </select>
                </div>
            @elseif($filter_type === 'yearly')
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">Tahun</label>
                    <select wire:model.live="year" class="form-control w-full">
                        @foreach($years as $yr)
                            <option value="{{ $yr }}">{{ $yr }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="hidden md:block"></div>
            @endif

            @if(!$isDoctor)
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">Pilih Dokter</label>
                    <select wire:model.live="doctor_id" class="form-control w-full">
                        <option value="">Semua Dokter</option>
                        @foreach($doctors as $doc)
                            <option value="{{ $doc['id'] }}">{{ $doc['name'] }}</option>
                        @endforeach
                    </select>
                </div>
            @else
                <div class="hidden md:block"></div>
            @endif
        </div>
    </div>

    {{-- Statistics Cards --}}
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-6 gap-4 mb-6">
        <div class="bg-gradient-to-br from-blue-500 to-blue-600 text-white p-4 rounded-xl shadow-lg flex items-center justify-between hover:scale-[1.01] transition-transform duration-200">
            <div>
                <h5 class="text-xs font-medium text-blue-100 uppercase tracking-wider">Total Kunjungan</h5>
                <h3 class="text-2xl font-extrabold mt-1">{{ $totalKunjungan }}</h3>
            </div>
            <div class="p-2.5 bg-blue-400/30 rounded-lg">
                <i class="fa-solid fa-hospital-user text-xl"></i>
            </div>
        </div>
        <div class="bg-gradient-to-br from-emerald-500 to-emerald-600 text-white p-4 rounded-xl shadow-lg flex items-center justify-between hover:scale-[1.01] transition-transform duration-200">
            <div>
                <h5 class="text-xs font-medium text-emerald-100 uppercase tracking-wider">Total Tagihan</h5>
                <h3 class="text-2xl font-extrabold mt-1">Rp {{ number_format($totalNetBilling, 0, ',', '.') }}</h3>
            </div>
            <div class="p-2.5 bg-emerald-400/30 rounded-lg">
                <i class="fa-solid fa-cash-register text-xl"></i>
            </div>
        </div>
        <div class="bg-gradient-to-br from-green-600 to-green-700 text-white p-4 rounded-xl shadow-lg flex items-center justify-between hover:scale-[1.01] transition-transform duration-200">
            <div>
                <h5 class="text-xs font-medium text-green-100 uppercase tracking-wider">Terbayar</h5>
                <h3 class="text-2xl font-extrabold mt-1">Rp {{ number_format($totalTerbayar, 0, ',', '.') }}</h3>
            </div>
            <div class="p-2.5 bg-green-500/30 rounded-lg">
                <i class="fa-solid fa-circle-check text-xl"></i>
            </div>
        </div>
        <div class="bg-gradient-to-br from-amber-500 to-amber-600 text-white p-4 rounded-xl shadow-lg flex items-center justify-between hover:scale-[1.01] transition-transform duration-200">
            <div>
                <h5 class="text-xs font-medium text-amber-100 uppercase tracking-wider">Sisa Pembayaran</h5>
                <h3 class="text-2xl font-extrabold mt-1">Rp {{ number_format($totalSisaPembayaran, 0, ',', '.') }}</h3>
            </div>
            <div class="p-2.5 bg-amber-400/30 rounded-lg">
                <i class="fa-solid fa-wallet text-xl"></i>
            </div>
        </div>
        <div class="bg-gradient-to-br from-violet-500 to-violet-600 text-white p-4 rounded-xl shadow-lg flex items-center justify-between hover:scale-[1.01] transition-transform duration-200">
            <div>
                <h5 class="text-xs font-medium text-violet-100 uppercase tracking-wider">
                    {{ $isDoctor ? 'Jumlah Pasien' : 'Dokter Aktif' }}
                </h5>
                <h3 class="text-2xl font-extrabold mt-1">
                    {{ $dokterAktif }} {{ $isDoctor ? 'Pasien' : 'Dokter' }}
                </h3>
            </div>
            <div class="p-2.5 bg-violet-400/30 rounded-lg">
                <i class="fa-solid fa-user-doctor text-xl"></i>
            </div>
        </div>
        <div class="bg-gradient-to-br from-amber-500 to-amber-600 text-white p-4 rounded-xl shadow-lg flex items-center justify-between hover:scale-[1.01] transition-transform duration-200">
            <div>
                <h5 class="text-xs font-medium text-amber-100 uppercase tracking-wider">Pasien Baru</h5>
                <h3 class="text-2xl font-extrabold mt-1">
                    {{ $pasienBaru }} Pasien
                </h3>
            </div>
            <div class="p-2.5 bg-amber-400/30 rounded-lg">
                <i class="fa-solid fa-user-plus text-xl"></i>
            </div>
        </div>
    </div>

    {{-- Charts Section --}}
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6 mb-6">
        <div class="lg:col-span-2 bg-white/80 backdrop-blur-sm rounded-xl shadow-lg border border-gray-100 p-6">
            <h3 class="text-lg font-bold text-gray-800 mb-4">
                <i class="fa-solid fa-chart-line text-[#1E3A8A] mr-2"></i>Tren Pendapatan Tindakan
            </h3>
            <div style="height: 260px;" class="relative">
                <canvas id="trendChart" wire:ignore></canvas>
            </div>
        </div>
        <div class="bg-white/80 backdrop-blur-sm rounded-xl shadow-lg border border-gray-100 p-6">
            <h3 class="text-lg font-bold text-gray-800 mb-4">
                <i class="fa-solid fa-chart-pie text-[#1E3A8A] mr-2"></i>Top 5 Perawatan Terlaris
            </h3>
            <div style="height: 260px;" class="relative flex items-center justify-center">
                <canvas id="topActionsChart" wire:ignore></canvas>
            </div>
        </div>
    </div>

    {{-- Main Table --}}
    <div class="bg-white/80 backdrop-blur-sm rounded-xl shadow-lg border border-gray-100 overflow-hidden mb-6">
        <div class="flex flex-col sm:flex-row justify-between items-start sm:items-center px-6 py-4 border-b border-gray-100 gap-4 bg-gray-50/50">
            <div>
                <h3 class="text-lg font-bold text-gray-800">
                    Rincian Rekap Perawatan
                </h3>
            </div>
            <div class="flex items-center">
                <span class="text-sm text-gray-600 mr-2">Tampil</span>
                <select class="form-control" wire:model.live='perPage'>
                    <option value="5">5</option>
                    <option value="10">10</option>
                    <option value="25">25</option>
                    <option value="50">50</option>
                    <option value="100">100</option>
                </select>
                <span class="text-sm text-gray-600 ml-2">data</span>
            </div>
        </div>

        <div class="table-container">
            <table class="table">
                <thead>
                    <tr>
                        <th class="w-1 center">No</th>
                        <th>Nama Dokter</th>
                        <th>Nomer Transaksi</th>
                        <th>Nama Pasien</th>
                        <th>Poli</th>
                        <th>Tanggal</th>
                        <th>Jam Masuk</th>
                        <th class="text-right">Tarif (Gross)</th>
                        <th class="text-right">Diskon</th>
                        <th class="text-right">Grand Total</th>
                        <th class="text-right">Terbayar</th>
                        <th class="text-right">Sisa Pembayaran</th>
                        <th class="center w-1">Detail</th>
                    </tr>
                </thead>
                @forelse ($recap as $index => $trx)
                    <tbody x-data="{ open: false }" wire:key="trx-{{ $trx->id }}">
                        <tr>
                            <td class="center">{{ $recap->firstItem() + $index }}</td>
                            <td class="font-semibold text-gray-900">{{ $trx->doctor->name ?? '-' }}</td>
                            <td class="font-mono font-semibold text-[#1E3A8A]">{{ $trx->code }}</td>
                            <td class="text-gray-900">{{ $trx->patient->name ?? $trx->patient_name ?? '-' }}</td>
                            <td>
                                <span class="bg-blue-50 text-[#1E3A8A] text-xs font-semibold px-2.5 py-0.5 rounded border border-blue-100">
                                    {{ $trx->location->name ?? '-' }}
                                </span>
                            </td>
                            <td>{{ $trx->date ? \Carbon\Carbon::parse($trx->date)->locale('id')->isoFormat('D MMMM Y') : '-' }}</td>
                            <td><span class="font-mono text-xs font-semibold text-gray-700 bg-gray-100 px-2 py-1 rounded"><i class="fa-regular fa-clock mr-1"></i>{{ $trx->created_at ? $trx->created_at->format('H:i') : '-' }}</span></td>
                            <td class="text-right font-medium text-gray-900">Rp {{ number_format(($trx->total_action_price ?? 0) + ($trx->total_action_discount ?? 0), 0, ',', '.') }}</td>
                            <td class="text-right font-medium text-red-600">Rp {{ number_format($trx->total_action_discount ?? 0, 0, ',', '.') }}</td>
                            <td class="text-right font-semibold text-emerald-700">Rp {{ number_format($trx->total_action_price ?? 0, 0, ',', '.') }}</td>
                            <td class="text-right font-semibold text-green-700">Rp {{ number_format($trx->payment_amount ?? 0, 0, ',', '.') }}</td>
                            <td class="text-right font-semibold {{ ($trx->remaining_bill ?? 0) > 0 ? 'text-amber-600' : 'text-gray-500' }}">Rp {{ number_format($trx->remaining_bill ?? 0, 0, ',', '.') }}</td>
                            <td class="center">
                                <button
                                    @click="open = !open"
                                    class="inline-flex items-center gap-1 px-3 py-1.5 text-xs font-semibold text-[#1E3A8A] bg-blue-50 hover:bg-blue-100 rounded-lg transition-colors border border-blue-200">
                                    <i class="fa-solid" :class="open ? 'fa-chevron-up' : 'fa-chevron-down'"></i>
                                    <span x-text="open ? 'Tutup' : 'Buka'">Buka</span>
                                </button>
                            </td>
                        </tr>
                        <tr x-show="open" x-cloak class="bg-gray-50/50">
                            <td colspan="13" class="p-4">
                                <div class="border border-gray-200 rounded-xl bg-white overflow-hidden shadow-sm p-4 space-y-4">
                                    {{-- Rincian Tindakan --}}
                                    <div>
                                        <h6 class="text-xs font-bold text-gray-700 uppercase tracking-wider mb-2 flex items-center gap-1.5">
                                            <i class="fa-solid fa-stethoscope text-blue-600"></i> Rincian Perawatan / Tindakan
                                        </h6>
                                        <div class="border border-gray-200 rounded-lg overflow-hidden">
                                            <table class="w-full text-sm text-left text-gray-500">
                                                <thead class="text-xs text-gray-700 uppercase bg-gray-50 border-b">
                                                    <tr>
                                                        <th class="px-4 py-2">Nama Perawatan / Tindakan</th>
                                                        <th class="px-4 py-2 text-center">Quantity</th>
                                                        <th class="px-4 py-2 text-right">Tarif (Gross)</th>
                                                        <th class="px-4 py-2 text-right">Diskon</th>
                                                        <th class="px-4 py-2 text-right">Total Akhir</th>
                                                    </tr>
                                                </thead>
                                                <tbody>
                                                    @foreach($trx->transactionDetails as $detail)
                                                        <tr class="border-b border-gray-100 last:border-0 hover:bg-gray-50/60">
                                                            <td class="px-4 py-2 font-medium text-gray-900">
                                                                {{ $detail->product->name ?? $detail->name }}
                                                            </td>
                                                            <td class="px-4 py-2 text-center font-medium">
                                                                {{ (int) $detail->quantity }}
                                                            </td>
                                                            <td class="px-4 py-2 text-right font-medium text-gray-900">
                                                                Rp {{ number_format($detail->sub_total_price + ($detail->discount ?? 0), 0, ',', '.') }}
                                                            </td>
                                                            <td class="px-4 py-2 text-right font-medium text-red-600">
                                                                Rp {{ number_format($detail->discount ?? 0, 0, ',', '.') }}
                                                            </td>
                                                            <td class="px-4 py-2 text-right font-semibold text-emerald-700">
                                                                Rp {{ number_format($detail->sub_total_price, 0, ',', '.') }}
                                                            </td>
                                                        </tr>
                                                    @endforeach
                                                </tbody>
                                            </table>
                                        </div>
                                    </div>

                                    {{-- Rincian Pembayaran / Termin --}}
                                    <div>
                                        <h6 class="text-xs font-bold text-gray-700 uppercase tracking-wider mb-2 flex items-center gap-1.5">
                                            <i class="fa-solid fa-credit-card text-emerald-600"></i> Rincian Pembayaran & Termin
                                        </h6>
                                        <div class="border border-gray-200 rounded-lg overflow-hidden">
                                            <table class="w-full text-sm text-left text-gray-500">
                                                <thead class="text-xs text-gray-700 uppercase bg-gray-50 border-b">
                                                    <tr>
                                                        <th class="px-4 py-2">Jenis / Termin</th>
                                                        <th class="px-4 py-2">Metode Pembayaran</th>
                                                        <th class="px-4 py-2">Tanggal Bayar</th>
                                                        <th class="px-4 py-2 text-right">Nominal Terbayar</th>
                                                    </tr>
                                                </thead>
                                                <tbody>
                                                    @forelse($trx->transactionPayments as $pIndex => $payment)
                                                        <tr class="border-b border-gray-100 last:border-0 hover:bg-gray-50/60">
                                                            <td class="px-4 py-2 font-semibold">
                                                                @if($payment->is_down_payment || ($trx->is_pending_payment && $pIndex === 0))
                                                                    <span class="px-2 py-0.5 bg-amber-100 text-amber-800 rounded text-xs font-semibold">DP (Down Payment)</span>
                                                                @else
                                                                    <span class="px-2 py-0.5 bg-blue-100 text-blue-800 rounded text-xs font-semibold">Termin {{ $pIndex + 1 }}</span>
                                                                @endif
                                                            </td>
                                                            <td class="px-4 py-2 text-gray-900 font-medium">
                                                                {{ $payment->paymentMethod->name ?? 'Cash / Tunai' }}
                                                                @if($payment->description)
                                                                    <span class="text-xs text-gray-400 block font-normal">{{ $payment->description }}</span>
                                                                @endif
                                                            </td>
                                                            <td class="px-4 py-2 text-gray-600 text-xs font-mono">
                                                                {{ $payment->created_at ? $payment->created_at->format('d/m/Y H:i') : '-' }}
                                                            </td>
                                                            <td class="px-4 py-2 text-right font-bold text-emerald-700">
                                                                Rp {{ number_format($payment->payment_amount ?? 0, 0, ',', '.') }}
                                                            </td>
                                                        </tr>
                                                    @empty
                                                        <tr class="border-b border-gray-100">
                                                            <td colspan="4" class="px-4 py-2 text-gray-700 font-medium">
                                                                <span class="px-2 py-0.5 bg-green-100 text-green-800 rounded text-xs font-semibold mr-2">Pelunasan Langsung</span>
                                                                Total Terbayar: <strong class="text-emerald-700">Rp {{ number_format($trx->payment_amount ?? 0, 0, ',', '.') }}</strong>
                                                            </td>
                                                        </tr>
                                                    @endforelse
                                                </tbody>
                                                <tfoot class="bg-gray-50 text-xs font-bold text-gray-800 border-t">
                                                    <tr>
                                                        <td colspan="3" class="px-4 py-2 text-right uppercase tracking-wider">Total Terbayar / Sisa Pembayaran:</td>
                                                        <td class="px-4 py-2 text-right">
                                                            <span class="text-emerald-700">Rp {{ number_format($trx->payment_amount ?? 0, 0, ',', '.') }}</span>
                                                            @if(($trx->remaining_bill ?? 0) > 0)
                                                                <span class="text-amber-700 ml-3">(Sisa: Rp {{ number_format($trx->remaining_bill, 0, ',', '.') }})</span>
                                                            @else
                                                                <span class="text-green-700 ml-3">(Lunas)</span>
                                                            @endif
                                                        </td>
                                                    </tr>
                                                </tfoot>
                                            </table>
                                        </div>
                                    </div>
                                </div>
                            </td>
                        </tr>
                    </tbody>
                @empty
                    <tbody>
                        <tr>
                            <td colspan="13" class="text-center text-gray-500 py-6">Data rekap perawatan tidak ditemukan.</td>
                        </tr>
                    </tbody>
                @endforelse
            </table>
        </div>

        <div class="px-5 py-4 bg-gray-50/80 border-t border-gray-200">
            <div class="flex items-center justify-between">
                <div class="text-sm text-gray-700">
                    Menampilkan <span class="font-medium">{{ $recap->firstItem() ?? 0 }}</span> sampai <span
                        class="font-medium">{{ $recap->lastItem() ?? 0 }}</span> dari <span
                        class="font-medium">{{ $recap->total() ?? 0 }}</span> hasil
                </div>
                <div>
                    <nav class="relative z-0 inline-flex rounded-md shadow-sm -space-x-px" aria-label="Pagination">
                        {{ $recap->links('vendor.livewire.custom') }}
                    </nav>
                </div>
            </div>
        </div>
    </div>
</div>

@push('scripts')
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <script>
        document.addEventListener('livewire:initialized', () => {
            const trendCtx = document.getElementById('trendChart').getContext('2d');
            const topCtx = document.getElementById('topActionsChart').getContext('2d');

            let trendChart = new Chart(trendCtx, {
                type: 'line',
                data: {
                    labels: {!! json_encode($trendLabels) !!},
                    datasets: [{
                        label: 'Pendapatan Perawatan',
                        data: {!! json_encode($trendValues) !!},
                        backgroundColor: 'rgba(59, 130, 246, 0.1)',
                        borderColor: 'rgb(59, 130, 246)',
                        borderWidth: 2,
                        tension: 0.3,
                        fill: true
                    }]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    plugins: {
                        legend: { display: false },
                        tooltip: {
                            callbacks: {
                                label: function(context) {
                                    return 'Total: Rp ' + context.parsed.y.toLocaleString('id-ID');
                                }
                            }
                        }
                    },
                    scales: {
                        y: {
                            beginAtZero: true,
                            ticks: {
                                callback: function(value) {
                                    return 'Rp ' + value.toLocaleString('id-ID');
                                }
                            }
                        }
                    }
                }
            });

            let topChart = new Chart(topCtx, {
                type: 'doughnut',
                data: {
                    labels: {!! json_encode($chartLabels) !!},
                    datasets: [{
                        data: {!! json_encode($chartData) !!},
                        backgroundColor: [
                            'rgba(59, 130, 246, 0.8)',
                            'rgba(16, 185, 129, 0.8)',
                            'rgba(245, 158, 11, 0.8)',
                            'rgba(139, 92, 246, 0.8)',
                            'rgba(239, 68, 68, 0.8)'
                        ],
                        borderWidth: 1
                    }]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    plugins: {
                        legend: {
                            position: 'bottom',
                            labels: {
                                boxWidth: 12,
                                font: { size: 11 }
                            }
                        }
                    }
                }
            });

            Livewire.on('trendChartUpdated', (data) => {
                let chartsData = data[0];
                trendChart.data.labels = chartsData.labels;
                trendChart.data.datasets[0].data = chartsData.values;
                trendChart.update();

                topChart.data.labels = chartsData.topLabels;
                topChart.data.datasets[0].data = chartsData.topValues;
                topChart.update();
            });
        });
    </script>
@endpush
