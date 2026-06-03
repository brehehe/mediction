<div>
    <div class="mb-4">
        <div class="flex items-center justify-between">
            <div>
                <h1 class="text-2xl font-bold text-[#1E3A8A]">
                    @if($isSingleView)
                        Laporan Pendapatan Dokter: <span class="text-gray-800 font-semibold">{{ $selectedDoctorName }}</span>
                    @else
                        Laporan Pendapatan Dokter (Seluruh Dokter)
                    @endif
                </h1>
            </div>
            <div>
                @if($isSingleView && !auth()->user()->hasRole('Dokter'))
                    <button
                        wire:click="clearDoctor"
                        class="inline-flex items-center gap-1.5 px-4 py-2 text-sm font-semibold text-[#1E3A8A] bg-blue-50 hover:bg-blue-100 rounded-lg transition-colors border border-blue-200">
                        <i class="fa-solid fa-arrow-left"></i>
                        Kembali Ke Ringkasan
                    </button>
                @endif
            </div>
        </div>
    </div>

    {{-- Filters --}}
    <div class="bg-white/80 backdrop-blur-sm rounded-xl shadow-lg border border-gray-100 p-4 mb-4">
        <div class="grid grid-cols-1 md:grid-cols-4 gap-4 items-end">
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-2">Tanggal Mulai</label>
                <input type="date" wire:model.live="start_date" class="form-control w-full" />
            </div>
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-2">Tanggal Selesai</label>
                <input type="date" wire:model.live="end_date" class="form-control w-full" />
            </div>
            @if(!$isSingleView && !auth()->user()->hasRole('Dokter'))
                <div class="md:col-span-2">
                    <label class="block text-sm font-medium text-gray-700 mb-2">Cari Dokter</label>
                    <div class="relative">
                        <input type="text" wire:model.live.debounce.300ms="search" class="form-control w-full pl-10" placeholder="Cari nama dokter..." />
                        <div class="absolute inset-y-0 left-0 flex items-center pl-3 pointer-events-none">
                            <i class="fas fa-search h-3 w-3 text-gray-400"></i>
                        </div>
                    </div>
                </div>
            @else
                <div class="md:col-span-2">
                    <label class="block text-sm font-medium text-gray-700 mb-2">Cari Transaksi / Pasien</label>
                    <div class="relative">
                        <input type="text" wire:model.live.debounce.300ms="search" class="form-control w-full pl-10" placeholder="Cari kode transaksi, nama pasien..." />
                        <div class="absolute inset-y-0 left-0 flex items-center pl-3 pointer-events-none">
                            <i class="fas fa-search h-3 w-3 text-gray-400"></i>
                        </div>
                    </div>
                </div>
            @endif
        </div>
    </div>

    {{-- Statistics Cards --}}
    @if($isSingleView)
        <div class="grid grid-cols-1 md:grid-cols-3 gap-4 mb-6">
            <div class="bg-gradient-to-br from-blue-500 to-blue-600 text-white p-6 rounded-2xl shadow-lg flex items-center justify-between hover:scale-[1.01] transition-transform duration-200">
                <div>
                    <h5 class="text-sm font-medium text-blue-100 uppercase tracking-wider">Total Transaksi</h5>
                    <h3 class="text-3xl font-extrabold mt-1">{{ $totalTransactions }}</h3>
                </div>
                <div class="p-3 bg-blue-400/30 rounded-xl">
                    <i class="fa-solid fa-file-invoice text-2xl"></i>
                </div>
            </div>
            <div class="bg-gradient-to-br from-emerald-500 to-emerald-600 text-white p-6 rounded-2xl shadow-lg flex items-center justify-between hover:scale-[1.01] transition-transform duration-200">
                <div>
                    <h5 class="text-sm font-medium text-emerald-100 uppercase tracking-wider">Total Tagihan Pasien</h5>
                    <h3 class="text-3xl font-extrabold mt-1">Rp {{ number_format($totalBilling, 0, ',', '.') }}</h3>
                </div>
                <div class="p-3 bg-emerald-400/30 rounded-xl">
                    <i class="fa-solid fa-cash-register text-2xl"></i>
                </div>
            </div>
            <div class="bg-gradient-to-br from-indigo-500 to-indigo-600 text-white p-6 rounded-2xl shadow-lg flex items-center justify-between hover:scale-[1.01] transition-transform duration-200">
                <div>
                    <h5 class="text-sm font-medium text-indigo-100 uppercase tracking-wider">Pendapatan Dokter</h5>
                    <h3 class="text-3xl font-extrabold mt-1">Rp {{ number_format($totalIncentive, 0, ',', '.') }}</h3>
                </div>
                <div class="p-3 bg-indigo-400/30 rounded-xl">
                    <i class="fa-solid fa-coins text-2xl"></i>
                </div>
            </div>
        </div>
    @else
        <div class="grid grid-cols-1 md:grid-cols-3 gap-4 mb-6">
            <div class="bg-gradient-to-br from-blue-500 to-blue-600 text-white p-6 rounded-2xl shadow-lg flex items-center justify-between hover:scale-[1.01] transition-transform duration-200">
                <div>
                    <h5 class="text-sm font-medium text-blue-100 uppercase tracking-wider">Total Transaksi</h5>
                    <h3 class="text-3xl font-extrabold mt-1">{{ $overallTransactions }}</h3>
                </div>
                <div class="p-3 bg-blue-400/30 rounded-xl">
                    <i class="fa-solid fa-file-invoice text-2xl"></i>
                </div>
            </div>
            <div class="bg-gradient-to-br from-emerald-500 to-emerald-600 text-white p-6 rounded-2xl shadow-lg flex items-center justify-between hover:scale-[1.01] transition-transform duration-200">
                <div>
                    <h5 class="text-sm font-medium text-emerald-100 uppercase tracking-wider">Total Tagihan Pasien</h5>
                    <h3 class="text-3xl font-extrabold mt-1">Rp {{ number_format($overallBilling, 0, ',', '.') }}</h3>
                </div>
                <div class="p-3 bg-emerald-400/30 rounded-xl">
                    <i class="fa-solid fa-cash-register text-2xl"></i>
                </div>
            </div>
            <div class="bg-gradient-to-br from-indigo-500 to-indigo-600 text-white p-6 rounded-2xl shadow-lg flex items-center justify-between hover:scale-[1.01] transition-transform duration-200">
                <div>
                    <h5 class="text-sm font-medium text-indigo-100 uppercase tracking-wider">Total Pendapatan Dokter</h5>
                    <h3 class="text-3xl font-extrabold mt-1">Rp {{ number_format($overallIncentives, 0, ',', '.') }}</h3>
                </div>
                <div class="p-3 bg-indigo-400/30 rounded-xl">
                    <i class="fa-solid fa-coins text-2xl"></i>
                </div>
            </div>
        </div>
    @endif

    {{-- Chart Section --}}
    @if($isSingleView)
        <div x-data="{
            chart: null,
            init() {
                const ctx = document.getElementById('trendChart')?.getContext('2d');
                if (!ctx) return;
                this.chart = new Chart(ctx, {
                    type: 'line',
                    data: {
                        labels: {{ json_encode($chartLabels ?? []) }},
                        datasets: [
                            {
                                label: 'Total Tagihan Pasien',
                                data: {{ json_encode($chartBillingData ?? []) }},
                                borderColor: '#3B82F6',
                                backgroundColor: 'rgba(59, 130, 246, 0.1)',
                                borderWidth: 2,
                                tension: 0.3,
                                fill: true
                            },
                            {
                                label: 'Pendapatan Dokter',
                                data: {{ json_encode($chartIncentiveData ?? []) }},
                                borderColor: '#10B981',
                                backgroundColor: 'rgba(16, 185, 129, 0.1)',
                                borderWidth: 2,
                                tension: 0.3,
                                fill: true
                            }
                        ]
                    },
                    options: {
                        responsive: true,
                        maintainAspectRatio: false,
                        scales: {
                            y: {
                                beginAtZero: true,
                                ticks: {
                                    callback: function(value) {
                                        return 'Rp ' + value.toLocaleString('id-ID');
                                    }
                                }
                            }
                        },
                        plugins: {
                            legend: {
                                display: true,
                                position: 'top'
                            },
                            tooltip: {
                                callbacks: {
                                    label: function(context) {
                                        return context.dataset.label + ': Rp ' + context.parsed.y.toLocaleString('id-ID');
                                    }
                                }
                            }
                        }
                    }
                });

                this.$wire.on('chartDataUpdated', (event) => {
                    const data = event[0];
                    if (this.chart) {
                        this.chart.data.labels = data.labels;
                        this.chart.data.datasets[0].data = data.billing;
                        this.chart.data.datasets[1].data = data.incentive;
                        this.chart.update();
                    }
                });
            }
        }" wire:ignore class="bg-white rounded-2xl shadow-lg border border-gray-100 p-6 mb-6">
            <h3 class="text-lg font-bold text-gray-800 mb-4">
                <i class="fa-solid fa-chart-line text-[#1E3A8A] mr-2"></i>Tren Pendapatan & Tagihan
            </h3>
            <div class="h-[300px] relative">
                <canvas id="trendChart"></canvas>
            </div>
        </div>
    @else
        <div x-data="{
            chart: null,
            init() {
                const ctx = document.getElementById('comparisonChart')?.getContext('2d');
                if (!ctx) return;
                this.chart = new Chart(ctx, {
                    type: 'bar',
                    data: {
                        labels: {{ json_encode($topDoctorsLabels ?? []) }},
                        datasets: [{
                            label: 'Total Pendapatan',
                            data: {{ json_encode($topDoctorsIncentives ?? []) }},
                            backgroundColor: 'rgba(99, 102, 241, 0.7)',
                            borderColor: 'rgb(99, 102, 241)',
                            borderWidth: 1,
                            borderRadius: 6
                        }]
                    },
                    options: {
                        responsive: true,
                        maintainAspectRatio: false,
                        scales: {
                            y: {
                                beginAtZero: true,
                                ticks: {
                                    callback: function(value) {
                                        return 'Rp ' + value.toLocaleString('id-ID');
                                    }
                                }
                            }
                        },
                        plugins: {
                            legend: {
                                display: true,
                                position: 'top'
                            },
                            tooltip: {
                                callbacks: {
                                    label: function(context) {
                                        return 'Pendapatan: Rp ' + context.parsed.y.toLocaleString('id-ID');
                                    }
                                }
                            }
                        }
                    }
                });

                this.$wire.on('comparisonChartDataUpdated', (event) => {
                    const data = event[0];
                    if (this.chart) {
                        this.chart.data.labels = data.labels;
                        this.chart.data.datasets[0].data = data.incentives;
                        this.chart.update();
                    }
                });
            }
        }" wire:ignore class="bg-white rounded-2xl shadow-lg border border-gray-100 p-6 mb-6">
            <h3 class="text-lg font-bold text-gray-800 mb-4">
                <i class="fa-solid fa-chart-bar text-[#1E3A8A] mr-2"></i>Perbandingan Pendapatan Dokter (Top 10)
            </h3>
            <div class="h-[300px] relative">
                <canvas id="comparisonChart"></canvas>
            </div>
        </div>
    @endif

    {{-- Main Tables --}}
    <div class="bg-white/80 backdrop-blur-sm rounded-xl shadow-lg border border-gray-100 overflow-hidden mb-6">
        <div class="flex flex-col sm:flex-row justify-between items-start sm:items-center px-6 py-4 border-b border-gray-100 gap-4 bg-gray-50/50">
            <div>
                <h3 class="text-lg font-bold text-gray-800">
                    @if($isSingleView)
                        Rincian Transaksi
                    @else
                        Rangkuman per Dokter
                    @endif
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

        @if($isSingleView)
            <div class="table-container">
                <table class="table">
                    <thead>
                        <tr>
                            <th class="w-1 center">No</th>
                            <th>Kode Transaksi</th>
                            <th>Tanggal</th>
                            <th>Pasien</th>
                            <th>Poliklinik</th>
                            <th class="text-right">Total Transaksi</th>
                            <th class="text-right">Pendapatan Dokter</th>
                            <th class="center w-1">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($transactions as $index => $trx)
                            <tr>
                                <td class="center">{{ $transactions->firstItem() + $index }}</td>
                                <td class="font-mono font-semibold text-[#1E3A8A]">{{ $trx->code }}</td>
                                <td>{{ $trx->date ? \Carbon\Carbon::parse($trx->date)->locale('id')->isoFormat('D MMMM Y') : '-' }}</td>
                                <td>{{ $trx->patient->name ?? '-' }}</td>
                                <td>
                                    <span class="bg-blue-50 text-[#1E3A8A] text-xs font-semibold px-2.5 py-0.5 rounded border border-blue-100">
                                        {{ $trx->location->name ?? '-' }}
                                    </span>
                                </td>
                                <td class="text-right font-medium text-gray-900">Rp {{ number_format($trx->grand_total_price, 0, ',', '.') }}</td>
                                <td class="text-right font-bold text-emerald-600">Rp {{ number_format($trx->doctor_incentive, 0, ',', '.') }}</td>
                                <td class="center">
                                    <button
                                        wire:click="openTransactionDetail('{{ $trx->id }}')"
                                        class="inline-flex items-center gap-1 px-3 py-1.5 text-xs font-semibold text-white bg-[#1E3A8A] hover:bg-blue-800 rounded-lg transition-colors">
                                        <i class="fa-solid fa-arrow-up-right-from-square"></i>
                                        Buka
                                    </button>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="8" class="text-center text-gray-500 py-6">Data transaksi tidak ditemukan.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
            <div class="px-5 py-4 bg-gray-50/80 border-t border-gray-200">
                <div class="flex items-center justify-between">
                    <div class="text-sm text-gray-700">
                        Menampilkan <span class="font-medium">{{ $transactions->firstItem() }}</span> sampai <span
                            class="font-medium">{{ $transactions->lastItem() }}</span> dari <span
                            class="font-medium">{{ $transactions->total() }}</span> hasil
                    </div>
                    <div>
                        <nav class="relative z-0 inline-flex rounded-md shadow-sm -space-x-px" aria-label="Pagination">
                            {{ $transactions->links('vendor.livewire.custom') }}
                        </nav>
                    </div>
                </div>
            </div>
        @else
            <div class="table-container">
                <table class="table">
                    <thead>
                        <tr>
                            <th class="w-1 center">No</th>
                            <th>Nama Dokter</th>
                            <th class="text-center">Total Kunjungan / Transaksi</th>
                            <th class="text-right">Total Billing Pasien</th>
                            <th class="text-right">Total Pendapatan Dokter</th>
                            <th class="center w-1">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($doctorsData as $index => $doc)
                            <tr>
                                <td class="center">{{ $doctorsData->firstItem() + $index }}</td>
                                <td class="font-semibold text-gray-900">{{ $doc->name }}</td>
                                <td class="text-center">
                                    <span class="bg-blue-100 text-blue-800 text-xs font-semibold px-2.5 py-0.5 rounded">
                                        {{ $doc->transaction_count }} Kali
                                    </span>
                                </td>
                                <td class="text-right font-medium text-gray-900">Rp {{ number_format($doc->total_billing, 0, ',', '.') }}</td>
                                <td class="text-right font-bold text-indigo-600">Rp {{ number_format($doc->total_incentive, 0, ',', '.') }}</td>
                                <td class="center">
                                    <button
                                        wire:click="selectDoctor('{{ $doc->id }}')"
                                        class="inline-flex items-center gap-1 px-3 py-1.5 text-xs font-semibold text-white bg-[#1E3A8A] hover:bg-blue-800 rounded-lg transition-colors">
                                        <i class="fa-solid fa-list-ul"></i>
                                        Lihat Detail
                                    </button>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="text-center text-gray-500 py-6">Data dokter tidak ditemukan.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
            <div class="px-5 py-4 bg-gray-50/80 border-t border-gray-200">
                <div class="flex items-center justify-between">
                    <div class="text-sm text-gray-700">
                        Menampilkan <span class="font-medium">{{ $doctorsData->firstItem() }}</span> sampai <span
                            class="font-medium">{{ $doctorsData->lastItem() }}</span> dari <span
                            class="font-medium">{{ $doctorsData->total() }}</span> hasil
                    </div>
                    <div>
                        <nav class="relative z-0 inline-flex rounded-md shadow-sm -space-x-px" aria-label="Pagination">
                            {{ $doctorsData->links('vendor.livewire.custom') }}
                        </nav>
                    </div>
                </div>
            </div>
        @endif
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
