<div>
    <div class="mb-4">
        <div class="flex items-center justify-between">
            <div>
                <h1 class="text-2xl font-bold text-[#1E3A8A]">Defecta</h1>
            </div>
            <div>
                <button wire:click="confirmReject()" class="mt-1 px-4 py-2 bg-red-500 text-white rounded-md hover:bg-red-600 focus:outline-none">
                    <i class="fa-solid fa-circle-xmark text-xl me-1"></i>
                    Reject
                </button>
                <button wire:click="confirmSave()" class="mt-1 px-4 py-2 bg-blue-500 text-white rounded-md hover:bg-blue-600 focus:outline-none">
                    <i class="fa-solid fa-file-lines text-xl me-1"></i>
                    Terima
                </button>
            </div>
        </div>
    </div>

    <!-- Filter Section -->
    <div class="flex flex-col sm:flex-row justify-between items-start sm:items-center mb-4 gap-4">
        <div class="flex items-center">
            <span class="text-sm text-gray-700 mr-2">Tampil</span>
            <select class="form-control text-sm py-1 px-2 pr-8 w-16" wire:model.live='perPage'>
                <option value="5">5</option>
                <option value="10">10</option>
                <option value="25">25</option>
                <option value="50">50</option>
                <option value="100">100</option>
            </select>
            <span class="text-sm text-gray-700 ml-2">data</span>
        </div>

        <div class="relative w-full sm:w-64">
            <input type="text" class="form-control pl-8 pr-4 py-2 text-sm w-full" placeholder="Cari Sesuatu..." wire:model.live='search'>
            <div class="absolute inset-y-0 left-0 flex items-center pl-3 pointer-events-none">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4 text-gray-400" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
                </svg>
            </div>
        </div>
    </div>
    <div class="bg-white/80 backdrop-blur-sm rounded-xl shadow-lg border border-gray-100 overflow-hidden mb-6">
        <div class="table-container">
            <table class="table">
                <thead>
                    <tr>
                        <th class="w-1 center">
                            <input type="checkbox" wire:model.live="selectAll">
                        </th>
                        <th>Produk</th>
                        <th>Max Stok</th>
                        <th>Stok Saat Ini</th>
                        <th>Stok Permintaan</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($defectas as $defecta)
                        <tr>
                            <td class="center">
                                <input type="checkbox" value="{{ $defecta->id }}" wire:model.live="selected">
                            </td>
                            <td>{{ $defecta->product->name }}</td>
                            <td>{{ $defecta->product->maximum_stock }}</td>
                            <td>{{ $defecta->productStock->quantity }}</td>
                            <td>{{ $defecta->minimum_stock }}</td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="text-center text-gray-500">Tidak ada data ditemukan.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        <div class="px-5 py-4 bg-gray-50/80 border-t border-gray-200">
            <div class="flex items-center justify-between">
                <div class="text-sm text-gray-700">
                    Menampilkan <span class="font-medium">{{ $defectas->firstItem() }}</span> sampai
                    <span class="font-medium">{{ $defectas->lastItem() }}</span> dari <span class="font-medium">{{ $defectas->total() }}</span> hasil
                </div>
                <div>
                    <nav class="relative z-0 inline-flex rounded-md shadow-sm -space-x-px" aria-label="Pagination">
                        {{ $defectas->links('vendor.livewire.custom') }}
                        <!-- Menampilkan pagination -->
                    </nav>
                </div>
            </div>
        </div>
    </div>
</div>
