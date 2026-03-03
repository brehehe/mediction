<div>
    <div class="mb-4">
        <div class="flex items-center justify-between">
            <div>
                <h1 class="text-2xl font-bold text-[#1E3A8A]">Monitor Absensi Pegawai</h1>
            </div>
        </div>
    </div>

    <!-- Status Tabs -->
    <div class="mb-6 border-b border-gray-200">
        <ul class="flex flex-wrap -mb-px text-sm font-medium text-center text-gray-500">
            <li class="mr-2">
                <button wire:click="$set('filterStatus', 'all')" class="inline-flex p-4 border-b-2 rounded-t-lg group {{ $filterStatus === 'all' ? 'text-blue-600 border-blue-600 active' : 'border-transparent hover:text-gray-600 hover:border-gray-300' }}">Seluruh Data</button>
            </li>
            <li class="mr-2">
                <button wire:click="$set('filterStatus', 'present')" class="inline-flex p-4 border-b-2 rounded-t-lg group {{ $filterStatus === 'present' ? 'text-blue-600 border-blue-600 active' : 'border-transparent hover:text-gray-600 hover:border-gray-300' }}">Hadir</button>
            </li>
            <li class="mr-2">
                <button wire:click="$set('filterStatus', 'late')" class="inline-flex p-4 border-b-2 rounded-t-lg group {{ $filterStatus === 'late' ? 'text-blue-600 border-blue-600 active' : 'border-transparent hover:text-gray-600 hover:border-gray-300' }}">Terlambat</button>
            </li>
            <li class="mr-2">
                <button wire:click="$set('filterStatus', 'absent')" class="inline-flex p-4 border-b-2 rounded-t-lg group {{ $filterStatus === 'absent' ? 'text-blue-600 border-blue-600 active' : 'border-transparent hover:text-gray-600 hover:border-gray-300' }}">Tidak Hadir/Alfa</button>
            </li>
            <li class="mr-2">
                <button wire:click="$set('filterStatus', 'left_early')" class="inline-flex p-4 border-b-2 rounded-t-lg group {{ $filterStatus === 'left_early' ? 'text-blue-600 border-blue-600 active' : 'border-transparent hover:text-gray-600 hover:border-gray-300' }}">Pulang Cepat</button>
            </li>
        </ul>
    </div>

    <!-- Table Controls -->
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

        <div class="relative w-full sm:w-64">
            <input type="text" class="mt-1 form-control-search" placeholder="Cari Nama Pegawai..."
                wire:model.live.debounce.300ms='search'>
            <div class="absolute inset-y-0 left-0 flex items-center pl-3 pointer-events-none">
                <i class="fas fa-search h-3 w-3 text-gray-400"></i>
            </div>
        </div>
    </div>

    <!-- Table Section -->
    <div class="bg-white/80 backdrop-blur-sm rounded-xl shadow-lg border border-gray-100 overflow-hidden mb-6">
        <div class="table-container">
            <table class="table">
                <thead>
                    <tr>
                        <th class="w-1 center">No</th>
                        <th>Pegawai</th>
                        <th>Tanggal</th>
                        <th>Clock In</th>
                        <th>Lokasi In</th>
                        <th>Clock Out</th>
                        <th>Lokasi Out</th>
                        <th class="center">Status</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($attendances as $index => $record)
                    <tr>
                        <td class="center">{{ $attendances->firstItem() + $index }}</td>
                        <td class="font-medium">{{ $record->user->name ?? '-' }}</td>
                        <td>{{ \Carbon\Carbon::parse($record->date)->format('d M Y') }}</td>
                        <td>
                            {{ $record->clock_in_time ? \Carbon\Carbon::parse($record->clock_in_time)->format('H:i') : '-' }}
                        </td>
                        <td class="text-xs max-w-[200px] truncate" title="{{ $record->location }}">{{ $record->location ?? '-' }}</td>
                        <td>
                            {{ $record->clock_out_time ? \Carbon\Carbon::parse($record->clock_out_time)->format('H:i') : '-' }}
                        </td>
                        <td class="text-xs max-w-[200px] truncate" title="{{ $record->clock_out_location }}">{{ $record->clock_out_location ?? '-' }}</td>
                        <td class="center">
                            @php
                                $statusColors = [
                                    'present' => 'bg-green-100 text-green-800 border border-green-200',
                                    'late' => 'bg-yellow-100 text-yellow-800 border border-yellow-200',
                                    'absent' => 'bg-red-100 text-red-800 border border-red-200',
                                    'left_early' => 'bg-orange-100 text-orange-800 border border-orange-200',
                                ];
                            @endphp
                            <span class="px-3 py-1 rounded-full text-xs font-semibold {{ $statusColors[$record->status] ?? 'bg-gray-100 text-gray-800 border border-gray-200' }}">
                                {{ ucfirst($record->status) }}
                            </span>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="8" class="no-data">Tidak ada data absensi.</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <!-- Pagination -->
        <div class="px-5 py-4 bg-gray-50/80 border-t border-gray-200">
            <div class="flex items-center justify-between">
                <div class="text-sm text-gray-700">
                    Menampilkan <span class="font-medium">{{ $attendances->firstItem() ?? 0 }}</span> sampai <span
                        class="font-medium">{{ $attendances->lastItem() ?? 0 }}</span> dari <span
                        class="font-medium">{{ $attendances->total() ?? 0 }}</span> hasil
                </div>
                <div>
                    <nav class="relative z-0 inline-flex rounded-md shadow-sm -space-x-px" aria-label="Pagination">
                        {{ $attendances->links('vendor.livewire.custom') }}
                    </nav>
                </div>
            </div>
        </div>
    </div>
</div>
