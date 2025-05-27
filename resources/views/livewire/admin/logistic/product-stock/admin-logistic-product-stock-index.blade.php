<div>
    <div class="mb-6">
        <div class="flex items-center justify-between">
            <div>
                <h1 class="text-2xl font-bold text-[#1E3A8A]">Stok Produk</h1>
                {{-- <p class="text-gray-600">Kelola produk yang tersedia di toko Anda dengan mudah.</p> --}}
            </div>
            {{-- <div>
                <button wire:click="createProduct()" class="btn btn-primary">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4" />
                    </svg>
                    Tambah Produk
                </button>
            </div> --}}
        </div>
    </div>

    <!-- Table Controls -->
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

    <!-- Table Section -->
    <div class="bg-white/80 backdrop-blur-sm rounded-xl shadow-lg border border-gray-100 overflow-hidden mb-6">
        <div class="table-container">
            <table class="table">
                <thead>
                    <tr>
                        <th class="w-1 center">No</th>
                        <th>Sku Number</th>
                        <th>Nama Produk</th>
                        <th>Minimum Stock</th>
                        <th>Safety Stock</th>
                        <th>Maximum Stock</th>
                        <th>Quantity</th>
                        {{-- @if (Auth::user()->company->is_main)
                            <th>Perusahaan</th>
                        @endif --}}
                    </tr>
                </thead>
                <tbody>
                    @forelse ($products as $index => $product)
                        <tr>
                            <td class="center">{{ $products->firstItem() + $index }}</td>
                            <td>{{ $product?->sku_number ?? '-' }}</td>
                            <td>{{ $product?->name ?? '-' }}</td>
                            <td>{{ $product?->minimun_stock ?? 0 }}</td>
                            <td>{{ $product?->safety_stock ?? 0 }}</td>
                            <td>{{ $product?->maximum_stock ?? 0 }}</td>
                            <td>
                                <div class="flex items-center gap-1">
                                    <span>@number($product?->productStock?->quantity ?? 0)</span>
                                    <span class="text-gray-500 text-sm">/{{ $product->unit->name ?? '-' }}</span>
                                </div>
                            </td>
                            {{-- @if (Auth::user()->company->is_main)
                                <td>{{ $product->company->name }}</td>
                            @endif --}}
                        </tr>
                    @empty
                        <tr>
                            <td colspan="{{ Auth::user()->company->is_main ? 6 : 5 }}" class="no-data">Tidak ada data</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <!-- Pagination -->
        <div class="px-5 py-4 bg-gray-50/80 border-t border-gray-200">
            <div class="flex items-center justify-between">
                <div class="text-sm text-gray-700">
                    Menampilkan <span class="font-medium">{{ $products->firstItem() }}</span> sampai <span class="font-medium">{{ $products->lastItem() }}</span> dari <span class="font-medium">{{ $products->total() }}</span> hasil
                </div>
                <div>
                    <nav class="relative z-0 inline-flex rounded-md shadow-sm -space-x-px" aria-label="Pagination">
                        {{ $products->links('vendor.livewire.custom') }} <!-- Menampilkan pagination -->
                    </nav>
                </div>
            </div>
        </div>

    </div>
</div>
