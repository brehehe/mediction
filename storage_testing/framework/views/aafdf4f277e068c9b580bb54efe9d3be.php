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

            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($filter_type === 'range'): ?>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">Tanggal Mulai</label>
                    <input type="date" wire:model.live="start_date" class="form-control w-full" />
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">Tanggal Selesai</label>
                    <input type="date" wire:model.live="end_date" class="form-control w-full" />
                </div>
            <?php elseif($filter_type === 'monthly'): ?>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">Bulan</label>
                    <select wire:model.live="month" class="form-control w-full">
                        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::openLoop(); ?><?php endif; ?><?php $__currentLoopData = $monthsList; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $num => $name): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::startLoop($loop->index); ?><?php endif; ?>
                            <option value="<?php echo e($num); ?>"><?php echo e($name); ?></option>
                        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::endLoop(); ?><?php endif; ?><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::closeLoop(); ?><?php endif; ?>
                    </select>
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">Tahun</label>
                    <select wire:model.live="year" class="form-control w-full">
                        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::openLoop(); ?><?php endif; ?><?php $__currentLoopData = $years; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $yr): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::startLoop($loop->index); ?><?php endif; ?>
                            <option value="<?php echo e($yr); ?>"><?php echo e($yr); ?></option>
                        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::endLoop(); ?><?php endif; ?><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::closeLoop(); ?><?php endif; ?>
                    </select>
                </div>
            <?php elseif($filter_type === 'yearly'): ?>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">Tahun</label>
                    <select wire:model.live="year" class="form-control w-full">
                        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::openLoop(); ?><?php endif; ?><?php $__currentLoopData = $years; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $yr): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::startLoop($loop->index); ?><?php endif; ?>
                            <option value="<?php echo e($yr); ?>"><?php echo e($yr); ?></option>
                        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::endLoop(); ?><?php endif; ?><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::closeLoop(); ?><?php endif; ?>
                    </select>
                </div>
                <div class="hidden md:block"></div>
            <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>

            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if(!$isDoctor): ?>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">Pilih Dokter</label>
                    <select wire:model.live="doctor_id" class="form-control w-full">
                        <option value="">Semua Dokter</option>
                        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::openLoop(); ?><?php endif; ?><?php $__currentLoopData = $doctors; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $doc): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::startLoop($loop->index); ?><?php endif; ?>
                            <option value="<?php echo e($doc['id']); ?>"><?php echo e($doc['name']); ?></option>
                        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::endLoop(); ?><?php endif; ?><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::closeLoop(); ?><?php endif; ?>
                    </select>
                </div>
            <?php else: ?>
                <div class="hidden md:block"></div>
            <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
        </div>
    </div>

    
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-6 gap-4 mb-6">
        <div class="bg-gradient-to-br from-blue-500 to-blue-600 text-white p-4 rounded-xl shadow-lg flex items-center justify-between hover:scale-[1.01] transition-transform duration-200">
            <div>
                <h5 class="text-xs font-medium text-blue-100 uppercase tracking-wider">Total Tindakan</h5>
                <h3 class="text-2xl font-extrabold mt-1"><?php echo e($totalTindakan); ?></h3>
            </div>
            <div class="p-2.5 bg-blue-400/30 rounded-lg">
                <i class="fa-solid fa-stethoscope text-xl"></i>
            </div>
        </div>
        <div class="bg-gradient-to-br from-emerald-500 to-emerald-600 text-white p-4 rounded-xl shadow-lg flex items-center justify-between hover:scale-[1.01] transition-transform duration-200">
            <div>
                <h5 class="text-xs font-medium text-emerald-100 uppercase tracking-wider">Tarif (Gross)</h5>
                <h3 class="text-2xl font-extrabold mt-1">Rp <?php echo e(number_format($totalBilling, 0, ',', '.')); ?></h3>
            </div>
            <div class="p-2.5 bg-emerald-400/30 rounded-lg">
                <i class="fa-solid fa-cash-register text-xl"></i>
            </div>
        </div>
        <div class="bg-gradient-to-br from-rose-500 to-rose-600 text-white p-4 rounded-xl shadow-lg flex items-center justify-between hover:scale-[1.01] transition-transform duration-200">
            <div>
                <h5 class="text-xs font-medium text-rose-100 uppercase tracking-wider">Total Diskon</h5>
                <h3 class="text-2xl font-extrabold mt-1">Rp <?php echo e(number_format($totalDiscount, 0, ',', '.')); ?></h3>
            </div>
            <div class="p-2.5 bg-rose-400/30 rounded-lg">
                <i class="fa-solid fa-tags text-xl"></i>
            </div>
        </div>
        <div class="bg-gradient-to-br from-indigo-500 to-indigo-600 text-white p-4 rounded-xl shadow-lg flex items-center justify-between hover:scale-[1.01] transition-transform duration-200">
            <div>
                <h5 class="text-xs font-medium text-indigo-100 uppercase tracking-wider">Total Akhir (Net)</h5>
                <h3 class="text-2xl font-extrabold mt-1">Rp <?php echo e(number_format($totalNetBilling, 0, ',', '.')); ?></h3>
            </div>
            <div class="p-2.5 bg-indigo-400/30 rounded-lg">
                <i class="fa-solid fa-wallet text-xl"></i>
            </div>
        </div>
        <div class="bg-gradient-to-br from-violet-500 to-violet-600 text-white p-4 rounded-xl shadow-lg flex items-center justify-between hover:scale-[1.01] transition-transform duration-200">
            <div>
                <h5 class="text-xs font-medium text-violet-100 uppercase tracking-wider">
                    <?php echo e($isDoctor ? 'Jumlah Pasien' : 'Dokter Aktif'); ?>

                </h5>
                <h3 class="text-2xl font-extrabold mt-1">
                    <?php echo e($dokterAktif); ?> <?php echo e($isDoctor ? 'Pasien' : 'Dokter'); ?>

                </h3>
            </div>
            <div class="p-2.5 bg-violet-400/30 rounded-lg">
                <i class="fa-solid fa-user-doctor text-xl"></i>
            </div>
        </div>
        <div class="bg-gradient-to-br from-amber-500 to-amber-600 text-white p-4 rounded-xl shadow-lg flex items-center justify-between hover:scale-[1.01] transition-transform duration-200">
            <div>
                <h5 class="text-xs font-medium text-amber-100 uppercase tracking-wider">Tindakan Terbanyak</h5>
                <h3 class="text-sm font-extrabold mt-1 truncate max-w-[140px]" title="<?php echo e($tindakanTerbanyak); ?>">
                    <?php echo e($tindakanTerbanyak); ?>

                </h3>
            </div>
            <div class="p-2.5 bg-amber-400/30 rounded-lg">
                <i class="fa-solid fa-ranking-star text-xl"></i>
            </div>
        </div>
    </div>

    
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
                        <th>Poli</th>
                        <th>Tanggal</th>
                        <th class="text-right">Tarif (Gross)</th>
                        <th class="text-right">Diskon</th>
                        <th class="text-right">Total Akhir</th>
                        <th class="center w-1">Detail</th>
                    </tr>
                </thead>
                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::openLoop(); ?><?php endif; ?><?php $__empty_1 = true; $__currentLoopData = $recap; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $index => $trx): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::startLoop($loop->index); ?><?php endif; ?>
                    <tbody x-data="{ open: false }" <?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::$currentLoop['key'] = 'trx-'.e($trx->id).''; ?>wire:key="trx-<?php echo e($trx->id); ?>">
                        <tr>
                            <td class="center"><?php echo e($recap->firstItem() + $index); ?></td>
                            <td class="font-semibold text-gray-900"><?php echo e($trx->doctor->name ?? '-'); ?></td>
                            <td class="font-mono font-semibold text-[#1E3A8A]"><?php echo e($trx->code); ?></td>
                            <td>
                                <span class="bg-blue-50 text-[#1E3A8A] text-xs font-semibold px-2.5 py-0.5 rounded border border-blue-100">
                                    <?php echo e($trx->location->name ?? '-'); ?>

                                </span>
                            </td>
                            <td><?php echo e($trx->date ? \Carbon\Carbon::parse($trx->date)->locale('id')->isoFormat('D MMMM Y') : '-'); ?></td>
                            <td class="text-right font-medium text-gray-900">Rp <?php echo e(number_format(($trx->total_action_price ?? 0) + ($trx->total_action_discount ?? 0), 0, ',', '.')); ?></td>
                            <td class="text-right font-medium text-red-600">Rp <?php echo e(number_format($trx->total_action_discount ?? 0, 0, ',', '.')); ?></td>
                            <td class="text-right font-semibold text-emerald-700">Rp <?php echo e(number_format($trx->total_action_price ?? 0, 0, ',', '.')); ?></td>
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
                            <td colspan="9" class="p-4">
                                <div class="border border-gray-200 rounded-lg bg-white overflow-hidden shadow-sm">
                                    <table class="w-full text-sm text-left text-gray-500">
                                        <thead class="text-xs text-gray-700 uppercase bg-gray-50">
                                            <tr>
                                                <th class="px-4 py-2">Nama Perawatan / Tindakan</th>
                                                <th class="px-4 py-2 text-center">Quantity</th>
                                                <th class="px-4 py-2 text-right">Tarif (Gross)</th>
                                                <th class="px-4 py-2 text-right">Diskon</th>
                                                <th class="px-4 py-2 text-right">Total Akhir</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::openLoop(); ?><?php endif; ?><?php $__currentLoopData = $trx->transactionDetails; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $detail): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::startLoop($loop->index); ?><?php endif; ?>
                                                <tr class="border-b border-gray-100 last:border-0">
                                                    <td class="px-4 py-2 font-medium text-gray-900">
                                                        <?php echo e($detail->product->name ?? $detail->name); ?>

                                                    </td>
                                                    <td class="px-4 py-2 text-center">
                                                        <?php echo e((int) $detail->quantity); ?>

                                                    </td>
                                                    <td class="px-4 py-2 text-right font-medium text-gray-900">
                                                        Rp <?php echo e(number_format($detail->sub_total_price + ($detail->discount ?? 0), 0, ',', '.')); ?>

                                                    </td>
                                                    <td class="px-4 py-2 text-right font-medium text-red-600">
                                                        Rp <?php echo e(number_format($detail->discount ?? 0, 0, ',', '.')); ?>

                                                    </td>
                                                    <td class="px-4 py-2 text-right font-semibold text-emerald-700">
                                                        Rp <?php echo e(number_format($detail->sub_total_price, 0, ',', '.')); ?>

                                                    </td>
                                                </tr>
                                            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::endLoop(); ?><?php endif; ?><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::closeLoop(); ?><?php endif; ?>
                                        </tbody>
                                    </table>
                                </div>
                            </td>
                        </tr>
                    </tbody>
                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::endLoop(); ?><?php endif; ?><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::closeLoop(); ?><?php endif; ?>
                    <tbody>
                        <tr>
                            <td colspan="9" class="text-center text-gray-500 py-6">Data rekap perawatan tidak ditemukan.</td>
                        </tr>
                    </tbody>
                <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
            </table>
        </div>

        <div class="px-5 py-4 bg-gray-50/80 border-t border-gray-200">
            <div class="flex items-center justify-between">
                <div class="text-sm text-gray-700">
                    Menampilkan <span class="font-medium"><?php echo e($recap->firstItem() ?? 0); ?></span> sampai <span
                        class="font-medium"><?php echo e($recap->lastItem() ?? 0); ?></span> dari <span
                        class="font-medium"><?php echo e($recap->total() ?? 0); ?></span> hasil
                </div>
                <div>
                    <nav class="relative z-0 inline-flex rounded-md shadow-sm -space-x-px" aria-label="Pagination">
                        <?php echo e($recap->links('vendor.livewire.custom')); ?>

                    </nav>
                </div>
            </div>
        </div>
    </div>
</div>

<?php $__env->startPush('scripts'); ?>
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <script>
        document.addEventListener('livewire:initialized', () => {
            const trendCtx = document.getElementById('trendChart').getContext('2d');
            const topCtx = document.getElementById('topActionsChart').getContext('2d');

            let trendChart = new Chart(trendCtx, {
                type: 'line',
                data: {
                    labels: <?php echo json_encode($trendLabels); ?>,
                    datasets: [{
                        label: 'Pendapatan Perawatan',
                        data: <?php echo json_encode($trendValues); ?>,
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
                    labels: <?php echo json_encode($chartLabels); ?>,
                    datasets: [{
                        data: <?php echo json_encode($chartData); ?>,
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
<?php $__env->stopPush(); ?><?php /**PATH /var/www/html/mediction/rahmie.mediction.id/resources/views/livewire/admin/report/doctor-treatment/admin-report-doctor-treatment-index.blade.php ENDPATH**/ ?>