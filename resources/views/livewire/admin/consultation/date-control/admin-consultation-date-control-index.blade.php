<div>
    <div class="mb-4">
        <div class="flex items-center justify-between">
            <div>
                <h1 class="text-2xl font-bold text-[#1E3A8A]">Jadwal Kontrol Dokter</h1>
            </div>
        </div>
    </div>
    <div class="space-y-6 mb-6">
        <!-- SECTION 1: Informasi Umum Produk -->
        <div class="p-6 bg-white shadow rounded-lg">
            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                <div>
                    <label class="block text-sm font-medium text-gray-700">Dari Tanggal</label>
                    <input type="date" wire:model.live="filterStartDate" placeholder="Contoh: Dari Tanggal"
                        class="mt-1 form-control" />
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700">Sampai Tanggal</label>
                    <input type="date" wire:model.live="filterEndDate" placeholder="Contoh: Sampai Tanggal"
                        class="mt-1 form-control" />
                </div>
            </div>
            <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                <div>
                    <label for="filterDoctor" class="block text-sm font-medium text-gray-700">Dokter</label>
                    <div wire:key="select-{{ rand() }}">
                        <select class="mt-1 form-control" x-data x-ref="input" x-init="$($refs.input).selectize({
                            dropdownParent: 'body',
                            allowClear: true,
                            plugins: ['clear_button'],
                            onChange: function(e) {
                                @this.set('filterDoctor', e ? e : null);
                            }
                        });"
                            wire:model.lazy="filterDoctor" id="filterDoctor">
                            <option value="">-- Pilih Dokter --</option>
                            @foreach ($doctors as $key_doctor => $doctor)
                                <option value="{{ $key_doctor }}">{{ $doctor }}</option>
                            @endforeach
                        </select>
                    </div>
                </div>
                <div>
                    <label for="filterPatient" class="block text-sm font-medium text-gray-700">Dokter</label>
                    <div wire:key="select-{{ rand() }}">
                        <select class="mt-1 form-control" x-data x-ref="input" x-init="$($refs.input).selectize({
                            dropdownParent: 'body',
                            allowClear: true,
                            plugins: ['clear_button'],
                            onChange: function(e) {
                                @this.set('filterPatient', e ? e : null);
                            }
                        });"
                            wire:model.lazy="filterPatient" id="filterPatient">
                            <option value="">-- Pilih Pasien --</option>
                            @foreach ($patients as $key_patient => $patient)
                                <option value="{{ $key_patient }}">{{ $patient }}</option>
                            @endforeach
                        </select>
                    </div>
                </div>
                <div>
                    <label for="filterLocation" class="block text-sm font-medium text-gray-700">Lokasi</label>
                    <div wire:key="select-{{ rand() }}">
                        <select class="mt-1 form-control" x-data x-ref="input" x-init="$($refs.input).selectize({
                            dropdownParent: 'body',
                            allowClear: true,
                            plugins: ['clear_button'],
                            onChange: function(e) {
                                @this.set('filterLocation', e ? e : null);
                            }
                        });"
                            wire:model.lazy="filterLocation" id="filterLocation">
                            <option value="">-- Pilih Lokasi --</option>
                            @foreach ($locations as $key_location => $location)
                                <option value="{{ $key_location }}">{{ $location }}</option>
                            @endforeach
                        </select>
                    </div>
                </div>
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

        <div class="relative w-full sm:w-64">
            <input type="text" class="mt-1 form-control-search" placeholder="Cari Sesuatu..."
                wire:model.live='search'>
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
                        <th>Pasien</th>
                        <th>Dokter</th>
                        <th>Poli</th>
                        <th>Tanggal</th>
                        <th>Deskripsi</th>
                        <th>Tindakan</th>
                        <th>Status</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($userControlDoctors as $index => $transaction)
                        <tr>
                            <td class="center">{{ $userControlDoctors->firstItem() + $index }}</td>
                            <td>
                                <p>{{ $transaction?->controlDoctor?->doctor?->name ?? '-' }}</p>
                            </td>
                            <td>
                                <p>{{ $transaction?->controlDoctor?->location?->name ?? '-' }}</p>
                            </td>
                            <td>
                                <p>{{ $transaction?->description ?? '-' }}</p>
                            </td>
                            <td>
                                @foreach ($transaction?->pro as $product)
                                    <p>{{ $product?->name ?? '-' }}</p>
                                @endforeach
                            </td>
                            <td>
                                <p>{{ $transaction?->controlDoctor?->date ?? '-' }}</p>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="10" class="no-data">Tidak ada data
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <!-- Pagination -->
        <div class="px-5 py-4 bg-gray-50/80 border-t border-gray-200">
            <div class="flex items-center justify-between">
                <div class="text-sm text-gray-700">
                    Menampilkan <span class="font-medium">{{ $userControlDoctors->firstItem() }}</span> sampai <span
                        class="font-medium">{{ $userControlDoctors->lastItem() }}</span> dari <span
                        class="font-medium">{{ $userControlDoctors->total() }}</span> hasil
                </div>
                <div>
                    <nav class="relative z-0 inline-flex rounded-md shadow-sm -space-x-px" aria-label="Pagination">
                        {{ $userControlDoctors->links('vendor.livewire.custom') }} <!-- Menampilkan pagination -->
                    </nav>
                </div>
            </div>
        </div>
    </div>
</div>
