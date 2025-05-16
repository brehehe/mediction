<div>
    @include('livewire.admin.logistic.import-stock-product.admin-logistic-import-stock-product-modal')
    <div class="mb-4">
        <div class="flex items-center justify-between">
            <div>
                <h1 class="text-2xl font-bold text-[#1E3A8A]">Import Stok Barang</h1>
                {{-- <p class="text-gray-600">Kelola jadwal praktik dokter di klinik Anda.</p> --}}
            </div>
            <div>
                <a href="{{ asset('import/product.xlsx') }}" download class="btn btn-success">
                    <!-- Font Awesome Download Icon -->
                    <i class="fa-solid fa-download text-xl me-1"></i>
                    Download
                </a>
                <button wire:click="openModal('modal')" class="btn btn-warning">
                    <!-- Font Awesome Import Icon -->
                    <i class="fa-solid fa-file-import text-xl me-1"></i>
                    Import
                </button>
                <button wire:click="confirmSave()" class="btn btn-primary" {{ !empty($importStockProducts) ? '' : 'disabled' }}>
                    <!-- Font Awesome File Icon -->
                    <i class="fa-solid fa-file-lines text-xl me-1"></i>
                    Simpan
                </button>
            </div>
        </div>
    </div>
    <div class="bg-white/80 backdrop-blur-sm rounded-xl shadow-lg border border-gray-100 overflow-hidden mb-6">
        <div class="table-container">
            <table class="table">
                <thead>
                    <tr>
                        <th class="w-1 center">No</th>
                        <th style="width: 200px;">SKU Number</th>
                        <th>Nama Produk</th>
                        <th>Kategori</th>
                        <th>Rak</th>
                        <th>Tipe</th>
                        <th>Quantity</th>
                        <th>HPP Average</th>
                        <th>Harga Jual</th>
                        <th>Harga Resep</th>
                        <th class="w-1 center">Action</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($importStockProducts as $key => $importStockProduct)
                        <tr>
                            <td class="w-1 center">{{ $key + 1 }}</td>
                            <td>{{ $importStockProduct['sku_number'] }}</td>
                            <td>{{ $importStockProduct['product_name'] ?? '-' }}</td>
                            <td>
                                <div wire:key="select-{{ rand() }}">
                                    <select x-data x-ref="input" x-init="$($refs.input).selectize({
                                        dropdownParent: 'body',
                                        allowClear: true,
                                        plugins: ['clear_button'],
                                        onChange: function(e) {
                                            @this.set('importStockProducts.{{ $key }}.product_category_id', e ? e : '');
                                        }
                                    });" wire:model.live="importStockProducts.{{ $key }}.product_category_id" id="importStockProducts.{{ $key }}.product_category_id" style="width: 200px;">
                                        <option value="">-- Pilih Kategori --</option>
                                        @foreach ($productCategories as $productCategorie)
                                            <option value="{{ $productCategorie['id'] }}">{{ $productCategorie['name'] }}</option>
                                        @endforeach
                                    </select>
                                </div>
                            </td>
                            <td>
                                <div wire:key="select-{{ rand() }}">
                                    <select x-data x-ref="input" x-init="$($refs.input).selectize({
                                        dropdownParent: 'body',
                                        allowClear: true,
                                        plugins: ['clear_button'],
                                        onChange: function(e) {
                                            @this.set('importStockProducts.{{ $key }}.product_rack_id', e ? e : '');
                                        }
                                    });" wire:model.live="importStockProducts.{{ $key }}.product_rack_id" id="importStockProducts.{{ $key }}.product_rack_id" style="width: 200px;">
                                        <option value="">-- Pilih Rak --</option>
                                        @foreach ($productRacks as $productRack)
                                            <option value="{{ $productRack['id'] }}">{{ $productRack['name'] }}</option>
                                        @endforeach
                                    </select>
                                </div>
                            </td>
                            <td>
                                <div wire:key="select-{{ rand() }}">
                                    <select x-data x-ref="input" x-init="$($refs.input).selectize({
                                        dropdownParent: 'body',
                                        allowClear: true,
                                        plugins: ['clear_button'],
                                        onChange: function(e) {
                                            @this.set('importStockProducts.{{ $key }}.product_type_id', e ? e : '');
                                        }
                                    });" wire:model.live="importStockProducts.{{ $key }}.product_type_id" id="importStockProducts.{{ $key }}.product_type_id" style="width: 200px;">
                                        <option value="">-- Pilih Tipe --</option>
                                        @foreach ($productTypes as $productType)
                                            <option value="{{ $productType['id'] }}">{{ $productType['name'] }}</option>
                                        @endforeach
                                    </select>
                                </div>
                            </td>
                            <td>
                                <input type="text" style="width: 150px;" onkeyup="convertToRupiah(this);" wire:model.lazy='importStockProducts.{{ $key }}.quantity' class="block w-full rounded-md border-gray-300 px-4 py-2 pr-10 shadow-sm focus:border-blue-500 focus:ring-blue-500">
                                @error('importStockProducts.{{ $key }}.quantity')
                                    <span class="text-red-500 text-sm">{{ $message }}</span>
                                @enderror
                            </td>
                            <td>
                                <input type="text" style="width: 150px;" onkeyup="convertToRupiah(this);" wire:model.lazy='importStockProducts.{{ $key }}.hpp_average' class="block w-full rounded-md border-gray-300 px-4 py-2 pr-10 shadow-sm focus:border-blue-500 focus:ring-blue-500">
                                @error('importStockProducts.{{ $key }}.hpp_average')
                                    <span class="text-red-500 text-sm">{{ $message }}</span>
                                @enderror
                            </td>
                            <td>
                                <input type="text" style="width: 150px;" onkeyup="convertToRupiah(this);" wire:model.lazy='importStockProducts.{{ $key }}.selling_price' class="block w-full rounded-md border-gray-300 px-4 py-2 pr-10 shadow-sm focus:border-blue-500 focus:ring-blue-500">
                                @error('importStockProducts.{{ $key }}.selling_price')
                                    <span class="text-red-500 text-sm">{{ $message }}</span>
                                @enderror
                            </td>
                            <td>
                                <input type="text" style="width: 150px;" onkeyup="convertToRupiah(this);" wire:model.lazy='importStockProducts.{{ $key }}.selling_price_recipe' class="block w-full rounded-md border-gray-300 px-4 py-2 pr-10 shadow-sm focus:border-blue-500 focus:ring-blue-500">
                                @error('importStockProducts.{{ $key }}.selling_price_recipe')
                                    <span class="text-red-500 text-sm">{{ $message }}</span>
                                @enderror
                            </td>
                            <td class="center">
                                <div class="flex items-center">
                                    <button class="btn btn-icon text-red-600 hover:text-red-800 transition-colors delete-btn" wire:click="confirmDelete('{{ $key }}')">
                                        <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" />
                                        </svg>
                                    </button>
                                </div>
                            </td>
                        @empty
                        <tr>
                            <td colspan="7" class="text-center">Tidak ada data</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
