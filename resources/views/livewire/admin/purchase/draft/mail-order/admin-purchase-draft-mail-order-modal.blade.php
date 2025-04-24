<div wire:ignore.self id="modal" class="fixed inset-0 bg-overlay hidden items-center justify-center z-50 transition-opacity duration-300 ease-in-out">
    <div class="bg-white rounded-2xl shadow-2xl max-w-lg w-full transform transition-all scale-95 duration-300 ease-out animate-fade-in">
        <!-- Header -->
        <div class="flex justify-between items-center p-6 border-b">
            <div class="flex items-center gap-2">
                <svg class="w-6 h-6 text-blue-500" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M13 16h-1v-4h-1m1-4h.01M12 20.5C6.753 20.5 2.5 16.247 2.5 11S6.753 1.5 12 1.5 21.5 5.753 21.5 11 17.247 20.5 12 20.5z" />
                </svg>
                <h2 class="text-xl font-semibold text-gray-800">Modal Produk</h2>
            </div>
            <button wire:click="closeModal('modal')" class="text-gray-500 hover:text-red-500 transition-colors text-2xl leading-none cursor-pointer">
                &times;
            </button>
        </div>

        <!-- Body -->
        <div class="px-6 py-4 text-gray-600 space-y-4">
            <!-- Button Produk Baru dan Lama -->
            <div class="flex gap-4">
                <button wire:click="openModalProduct('modalProductOld')" class="flex-1 bg-yellow-500 hover:bg-yellow-600 text-white py-2 px-4 rounded-xl flex items-center justify-center gap-2 transition">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M4 6h16M4 12h16M4 18h7" />
                    </svg>
                    Produk Terdaftar
                </button>
                <button wire:click="openModalProduct('modalProductNew')" class="flex-1 bg-green-500 hover:bg-green-600 text-white py-2 px-4 rounded-xl flex items-center justify-center gap-2 transition">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 4v16m8-8H4" />
                    </svg>
                    Produk Baru
                </button>
            </div>
        </div>
    </div>
</div>

<div wire:ignore.self id="modalProductNew" class="fixed inset-0 bg-overlay hidden items-center justify-center z-50 transition-opacity duration-300 ease-in-out">
    <div class="bg-white rounded-2xl shadow-2xl max-w-full w-full h-screen flex flex-col">
        <!-- Header -->
        <div class="flex justify-between items-center p-6 border-b flex-none">
            <div class="flex items-center gap-2">
                <svg class="w-6 h-6 text-blue-500" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M13 16h-1v-4h-1m1-4h.01M12 20.5C6.753 20.5 2.5 16.247 2.5 11S6.753 1.5 12 1.5 21.5 5.753 21.5 11 17.247 20.5 12 20.5z" />
                </svg>
                <h2 class="text-xl font-semibold text-gray-800">Modal Produk Baru</h2>
            </div>
            <button wire:click="closeModalProduct('modalProductNew')" class="text-gray-500 hover:text-red-500 transition-colors text-2xl leading-none cursor-pointer">
                &times;
            </button>
        </div>

        <!-- Body -->
        <div class="px-6 py-4 text-gray-600 space-y-4 overflow-y-auto flex-grow">
            <div class="p-6 bg-white shadow rounded-lg">
                <h2 class="text-lg font-semibold text-gray-800 mb-4">Informasi Umum Produk</h2>
                <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                    <!-- SKU Number -->
                    <div>
                        <label class="block text-sm font-medium text-gray-700">SKU Number <span class="text-red-600">*</span></label>
                        <input type="text" wire:model="sku_number" placeholder="Contoh: SKU12345" class="mt-1 block w-full rounded-md border-gray-300 px-4 py-2 shadow-sm focus:border-blue-500 focus:ring-blue-500" />
                        @error('sku_number')
                            <p class="text-sm text-red-600 mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- Nama Produk -->
                    <div>
                        <label class="block text-sm font-medium text-gray-700">Nama Produk <span class="text-red-600">*</span></label>
                        <input type="text" wire:model="name" placeholder="Nama produk" class="mt-1 block w-full rounded-md border-gray-300 px-4 py-2 shadow-sm focus:border-blue-500 focus:ring-blue-500" />
                        @error('name')
                            <p class="text-sm text-red-600 mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-gray-700">Satuan Terkecil <span class="text-red-600">*</span></label>
                        <div wire:key="select-{{ rand() }}">
                            <select x-data x-ref="input" x-init="$($refs.input).selectize({
                                dropdownParent: 'body',
                                allowClear: true,
                                plugins: ['clear_button'],
                                onChange: function(e) {
                                    @this.set('unit_id', e ? e : '');
                                }
                            });" wire:model.live="unit_id" id="unit_id">
                                <option value="">-- Pilih Satuan Terkecil --</option>
                                @foreach ($units as $unit)
                                    <option value="{{ $unit['id'] }}">{{ $unit['name'] }}</option>
                                @endforeach
                            </select>
                        </div>
                        @error('unit_id')
                            <p class="text-sm text-red-600 mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- Deskripsi -->
                    <!-- Deskripsi -->
<div class="md:col-span-3">
    <label class="block text-sm font-medium text-gray-700">Deskripsi</label>
    <textarea wire:model="description" placeholder="Deskripsi produk..." class="mt-1 block w-full rounded-md border-gray-300 px-4 py-2 shadow-sm focus:border-blue-500 focus:ring-blue-500"></textarea>
</div>
                </div>
            </div>

            <!-- SECTION 2: Detail Kategori & Lokasi -->
            <div class="p-6 bg-white shadow rounded-lg">
                <h2 class="text-lg font-semibold text-gray-800 mb-4">Kategori & Lokasi Produk</h2>
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <!-- Kategori Produk -->
                    <div>
                        <label class="block text-sm font-medium text-gray-700">
                            Kategori Produk <span class="text-red-600">*</span>
                        </label>

                        <div class="flex items-center gap-2">
                            <div class="flex-1" wire:key="select-{{ rand() }}">
                                <select x-data x-ref="input" x-init="$($refs.input).selectize({
                                    dropdownParent: 'body',
                                    allowClear: true,
                                    plugins: ['clear_button'],
                                    onChange: function(e) {
                                        @this.set('product_category_id', e ? e : '');
                                    }
                                });" wire:model.live="product_category_id" id="product_category_id">
                                    <option value="">-- Pilih Kategori Produk --</option>
                                    @foreach ($productCategorys as $productCategory)
                                        <option value="{{ $productCategory['id'] }}">{{ $productCategory['name'] }}</option>
                                    @endforeach
                                </select>
                            </div>

                            <!-- Tombol Tambah -->
                            <button type="button" wire:click="openModalCategory('modalCategory')" class="px-2 py-2 bg-blue-500 text-white text-sm rounded hover:bg-blue-600">
                                + Tambah
                            </button>
                        </div>

                        @error('product_category_id')
                            <p class="text-sm text-red-600 mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- Pabrik Produk -->
                    <div>
                        <label class="block text-sm font-medium text-gray-700">
                            Pabrik Produk (Opsional)
                        </label>

                        <div class="flex items-center gap-2">
                            <div class="flex-1" wire:key="select-{{ rand() }}">
                                <select x-data x-ref="input" x-init="$($refs.input).selectize({
                                    dropdownParent: 'body',
                                    allowClear: true,
                                    plugins: ['clear_button'],
                                    onChange: function(e) {
                                        @this.set('product_factory_id', e ? e : '');
                                    }
                                });" wire:model.live="product_factory_id" id="product_factory_id">
                                    <option value="">-- Pilih Pabrik Produk --</option>
                                    @foreach ($productFactorys as $productFactory)
                                        <option value="{{ $productFactory['id'] }}">{{ $productFactory['name'] }}</option>
                                    @endforeach
                                </select>
                            </div>

                            <!-- Tombol Tambah -->
                            <button type="button" wire:click="openModalFactory('modalFactory')" class="px-2 py-2 bg-blue-500 text-white text-sm rounded hover:bg-blue-600">
                                + Tambah
                            </button>
                        </div>

                        @error('product_factory_id')
                            <p class="text-sm text-red-600 mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- Rak Produk -->
                    <div>
                        <label class="block text-sm font-medium text-gray-700">
                            Rak Produk <span class="text-red-600">*</span>
                        </label>

                        <div class="flex items-center gap-2">
                            <div class="flex-1" wire:key="select-{{ rand() }}">
                                <select x-data x-ref="input" x-init="$($refs.input).selectize({
                                    dropdownParent: 'body',
                                    allowClear: true,
                                    plugins: ['clear_button'],
                                    onChange: function(e) {
                                        @this.set('product_rack_id', e ? e : '');
                                    }
                                });" wire:model.live="product_rack_id" id="product_rack_id">
                                    <option value="">-- Pilih Rak Produk --</option>
                                    @foreach ($productRacks as $productRack)
                                        <option value="{{ $productRack['id'] }}">{{ $productRack['name'] }}</option>
                                    @endforeach
                                </select>
                            </div>

                            <!-- Tombol Tambah -->
                            <button type="button" wire:click="openModalRack('modalRack')" class="px-2 py-2 bg-blue-500 text-white text-sm rounded hover:bg-blue-600">
                                + Tambah
                            </button>
                        </div>

                        @error('product_rack_id')
                            <p class="text-sm text-red-600 mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- Tipe Produk -->
                    <div>
                        <label class="block text-sm font-medium text-gray-700">Tipe Produk <span class="text-red-600">*</span></label>
                        <div wire:key="select-{{ rand() }}">
                            <select x-data x-ref="input" x-init="$($refs.input).selectize({
                                dropdownParent: 'body',
                                allowClear: true,
                                plugins: ['clear_button'],
                                onChange: function(e) {
                                    @this.set('product_type_id', e ? e : '');
                                }
                            });" wire:model.live="product_type_id" id="product_type_id">
                                <option value="">-- Pilih Tipe Produk --</option>
                                @foreach ($productTypes as $productType)
                                    <option value="{{ $productType['id'] }}">{{ $productType['name'] }}</option>
                                @endforeach
                            </select>
                        </div>
                        @error('product_type_id')
                            <p class="text-sm text-red-600 mt-1">{{ $message }}</p>
                        @enderror
                    </div>
                </div>
            </div>

            <!-- SECTION 3: Detail Stok & Obat -->
            <div class="p-6 bg-white shadow rounded-lg">
                <h2 class="text-lg font-semibold text-gray-800 mb-4">Stok & Informasi Obat</h2>
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    {{-- <!-- Deviasi Harga -->
                    <div>
                        <label class="block text-sm font-medium text-gray-700">Deviasi Harga Jual <span class="text-red-600">*</span></label>
                        <input type="number" wire:model="sale_price_deviation" placeholder="Contoh: 1000" class="mt-1 block w-full rounded-md border-gray-300 px-4 py-2 shadow-sm focus:border-blue-500 focus:ring-blue-500" />
                        @error('sale_price_deviation')
                            <p class="text-sm text-red-600 mt-1">{{ $message }}</p>
                        @enderror
                    </div> --}}

                    <!-- Narkotika -->
                    <div>
                        <div class="flex items-center mt-6">
                            <input type="checkbox" wire:model="is_narcotics" class="rounded border-gray-300 text-blue-600 focus:ring-blue-500" />
                            <label class="ml-2 block text-sm text-gray-700">Narkotika</label>
                        </div>
                        @error('is_narcotics')
                            <p class="text-sm text-red-600 mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- Dosis -->
                    <div>
                        <label class="block text-sm font-medium text-gray-700">Dosis Obat <span class="text-red-600">*</span></label>
                        <input type="number" wire:model="medicine_dosage" placeholder="Contoh: 500" class="mt-1 block w-full rounded-md border-gray-300 px-4 py-2 shadow-sm focus:border-blue-500 focus:ring-blue-500" />
                        @error('medicine_dosage')
                            <p class="text-sm text-red-600 mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- Satuan Dosis -->
                    <div>
                        <label class="block text-sm font-medium text-gray-700">Satuan Dosis <span class="text-red-600">*</span></label>
                        <input type="text" wire:model="dosage_unit" placeholder="Contoh: mg, ml" class="mt-1 block w-full rounded-md border-gray-300 px-4 py-2 shadow-sm focus:border-blue-500 focus:ring-blue-500" />
                        @error('dosage_unit')
                            <p class="text-sm text-red-600 mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- Minimum - Safety - Maximum Stock -->
                    <div>
                        <label class="block text-sm font-medium text-gray-700">Stok Request <span class="text-red-600">*</span></label>
                        <input type="number" wire:model="stock" placeholder="Contoh: 10" class="mt-1 block w-full rounded-md border-gray-300 px-4 py-2 shadow-sm focus:border-blue-500 focus:ring-blue-500" />
                        @error('stock')
                            <p class="text-sm text-red-600 mt-1">{{ $message }}</p>
                        @enderror
                    </div>
                </div>
            </div>
        </div>

        <div class="p-4 border-t flex justify-end space-x-2">
            <button wire:click="closeModalProduct('modalProductNew')" class="cursor-pointer px-4 py-2 text-sm font-medium text-gray-700 bg-white border border-gray-300 rounded-lg hover:bg-gray-100 transition">
                Batal
            </button>
            <button wire:click="saveProduct" class="cursor-pointer px-6 py-2 text-sm font-semibold text-white bg-blue-600 rounded-lg hover:bg-blue-700 transition">
                Simpan Produk
            </button>
        </div>

    </div>
</div>

<div wire:ignore.self id="modalProductOld" class="fixed inset-0 bg-overlay hidden items-center justify-center z-50 transition-opacity duration-300 ease-in-out">
    <div class="bg-white rounded-2xl shadow-2xl max-w-full w-full transform transition-all scale-95 duration-300 ease-out animate-fade-in">
        <!-- Header -->
        <div class="flex justify-between items-center p-6 border-b">
            <div class="flex items-center gap-2">
                <svg class="w-6 h-6 text-blue-500" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M13 16h-1v-4h-1m1-4h.01M12 20.5C6.753 20.5 2.5 16.247 2.5 11S6.753 1.5 12 1.5 21.5 5.753 21.5 11 17.247 20.5 12 20.5z" />
                </svg>
                <h2 class="text-xl font-semibold text-gray-800">Modal Produk Terdaftar</h2>
            </div>
            <button wire:click="closeModalProduct('modalProductOld')" class="text-gray-500 hover:text-red-500 transition-colors text-2xl leading-none cursor-pointer">
                &times;
            </button>
        </div>

        <!-- Body -->
        <div class="max-h-[70vh] overflow-y-auto px-6 py-4 text-gray-600 space-y-4">
            <!-- Button Produk Baru dan Lama -->
            <div class="flex gap-4">
                <button class="flex-1 bg-yellow-500 hover:bg-yellow-600 text-white py-2 px-4 rounded-xl flex items-center justify-center gap-2 transition">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M4 6h16M4 12h16M4 18h7" />
                    </svg>
                    Produk Terdaftar
                </button>
                <button class="flex-1 bg-green-500 hover:bg-green-600 text-white py-2 px-4 rounded-xl flex items-center justify-center gap-2 transition">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 4v16m8-8H4" />
                    </svg>
                    Produk Baru
                </button>
            </div>
        </div>
    </div>
</div>

<div wire:ignore.self id="modalCategory" class="fixed inset-0 bg-overlay hidden items-center justify-center z-50 transition-opacity duration-300 ease-in-out">
    <div class="bg-white rounded-2xl shadow-2xl max-w-lg w-full transform transition-all scale-95 duration-300 ease-out animate-fade-in">
        <!-- Header -->
        <div class="flex justify-between items-center p-6 border-b">
            <div class="flex items-center gap-2">
                <svg class="w-6 h-6 text-blue-500" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M13 16h-1v-4h-1m1-4h.01M12 20.5C6.753 20.5 2.5 16.247 2.5 11S6.753 1.5 12 1.5 21.5 5.753 21.5 11 17.247 20.5 12 20.5z" />
                </svg>
                <h2 class="text-xl font-semibold text-gray-800">Modal Kategori Produk</h2>
            </div>
            <button wire:click="closeModalCategory('modalCategory')" class="text-gray-500 hover:text-red-500 transition-colors text-2xl leading-none cursor-pointer">
                &times;
            </button>
        </div>

        <!-- Body -->
        <div class="px-6 py-4 text-gray-600">
            <div class="mb-4">
                <label for="name_category" class="block text-sm font-medium text-gray-700">Nama Kategori <span class="text-red-600">*</span></label>
                <input type="text" id="name_category" wire:model.defer="name_category" placeholder="Masukkan nama Kategori Produk" class="mt-1 block w-full rounded-md border-gray-300 px-4 py-2 shadow-sm focus:border-blue-500 focus:ring-blue-500">
                @error('name_category')
                    <p class="text-sm text-red-600 mt-1">{{ $message }}</p>
                @enderror
            </div>

            <div class="mb-4">
                <label for="description_category" class="block text-sm font-medium text-gray-700">Deskripsi</label>
                <textarea id="description_category" wire:model.defer="description_category" rows="3" placeholder="Tambahkan deskripsi Kategori Produk" class="mt-1 block w-full rounded-md border-gray-300 px-4 py-2 shadow-sm focus:border-blue-500 focus:ring-blue-500"></textarea>
                @error('description_category')
                    <p class="text-sm text-red-600 mt-1">{{ $message }}</p>
                @enderror
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-4 mb-4">
                <div>
                    <label for="normal_category" class="block text-sm font-medium text-gray-700">
                        Normal
                    </label>
                    <div class="relative mt-1">
                        <input type="number" id="normal_category" wire:model.defer="normal_category" placeholder="Normal" min="0" max="100" oninput="this.value = this.value.slice(0, 3); if (this.value > 100) this.value = 100;" class="block w-full rounded-md border-gray-300 px-4 py-2 pr-10 shadow-sm focus:border-blue-500 focus:ring-blue-500" />
                        <div class="absolute inset-y-0 right-0 flex items-center p-2 pointer-events-none text-gray-500 text-sm">
                            %
                        </div>
                    </div>
                    @error('normal_category')
                        <p class="text-sm text-red-600 mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label for="recipe_category" class="block text-sm font-medium text-gray-700">
                        Recipe
                    </label>
                    <div class="relative mt-1">
                        <input type="number" id="recipe_category" wire:model.defer="recipe_category" placeholder="Recipe" min="0" max="100" oninput="this.value = this.value.slice(0, 3); if (this.value > 100) this.value = 100;" class="block w-full rounded-md border-gray-300 px-4 py-2 pr-10 shadow-sm focus:border-blue-500 focus:ring-blue-500" />
                        <div class="absolute inset-y-0 right-0 flex items-center p-2 pointer-events-none text-gray-500 text-sm">
                            %
                        </div>
                    </div>
                    @error('recipe_category')
                        <p class="text-sm text-red-600 mt-1">{{ $message }}</p>
                    @enderror
                </div>
            </div>
            <div>
                <label for="price_category" class="block text-sm font-medium text-gray-700">
                    Harga Kategori
                </label>
                <div class="relative mt-1">
                    <div class="absolute inset-y-0 left-0 flex items-center p-3 pointer-events-none text-gray-500 text-sm">
                        Rp
                    </div>
                    <input type="text" onkeyup="convertToRupiah(this);" id="price_category" wire:model.defer="price_category" placeholder="Masukkan harga kategori (+10000)" class="block w-full rounded-md border-gray-300 px-4 py-2 pl-10 shadow-sm focus:border-blue-500 focus:ring-blue-500" />
                </div>
                <div class="mt-1 text-sm text-gray-500">
                    * Tambahkan harga untuk menambahkan harga jual produk
                </div>
                @error('price_category')
                    <p class="text-sm text-red-600 mt-1">{{ $message }}</p>
                @enderror
            </div>

        </div>

        <!-- Footer -->
        <div class="flex justify-end gap-2 px-6 py-4 border-t">
            <button wire:click="closeModalCategory('modalCategory')" class="px-4 py-2 bg-gray-200 hover:bg-gray-300 text-gray-800 rounded-lg shadow transition cursor-pointer">
                Batal
            </button>
            <button wire:click='submitCategory()' class="px-4 py-2 bg-blue-600 hover:bg-blue-700 text-white rounded-lg shadow transition">
                Simpan
            </button>
        </div>
    </div>
</div>


<div wire:ignore.self id="modalRack" class="fixed inset-0 bg-overlay hidden items-center justify-center z-50 transition-opacity duration-300 ease-in-out">
    <div class="bg-white rounded-2xl shadow-2xl max-w-lg w-full transform transition-all scale-95 duration-300 ease-out animate-fade-in">
        <!-- Header -->
        <div class="flex justify-between items-center p-6 border-b">
            <div class="flex items-center gap-2">
                <svg class="w-6 h-6 text-blue-500" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M13 16h-1v-4h-1m1-4h.01M12 20.5C6.753 20.5 2.5 16.247 2.5 11S6.753 1.5 12 1.5 21.5 5.753 21.5 11 17.247 20.5 12 20.5z" />
                </svg>
                <h2 class="text-xl font-semibold text-gray-800">Modal Rak</h2>
            </div>
            <button wire:click="closeModalRack('modalRack')" class="text-gray-500 hover:text-red-500 transition-colors text-2xl leading-none cursor-pointer">
                &times;
            </button>
        </div>

        <!-- Body -->
        <div class="px-6 py-4 text-gray-600">
            <div class="mb-4">
                <label for="name_rack" class="block text-sm font-medium text-gray-700">Nama Rak <span class="text-red-600">*</span></label>
                <input type="text" id="name_rack" wire:model.defer="name_rack" placeholder="Masukkan nama rak" class="mt-1 block w-full rounded-md border-gray-300 px-4 py-2 shadow-sm focus:border-blue-500 focus:ring-blue-500">
                @error('name_rack')
                    <p class="text-sm text-red-600 mt-1">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label for="description_rack" class="block text-sm font-medium text-gray-700">Deskripsi</label>
                <textarea id="description_rack" wire:model.defer="description_rack" rows="3" placeholder="Tambahkan deskripsi rak" class="mt-1 block w-full rounded-md border-gray-300 px-4 py-2 shadow-sm focus:border-blue-500 focus:ring-blue-500"></textarea>
                @error('description_rack')
                    <p class="text-sm text-red-600 mt-1">{{ $message }}</p>
                @enderror
            </div>
        </div>

        <!-- Footer -->
        <div class="flex justify-end gap-2 px-6 py-4 border-t">
            <button wire:click="closeModalRack('modalRack')" class="px-4 py-2 bg-gray-200 hover:bg-gray-300 text-gray-800 rounded-lg shadow transition cursor-pointer">
                Batal
            </button>
            <button wire:click='submitRack' class="px-4 py-2 bg-blue-600 hover:bg-blue-700 text-white rounded-lg shadow transition">
                Simpan
            </button>
        </div>
    </div>
</div>

<div wire:ignore.self id="modalFactory" class="fixed inset-0 bg-overlay hidden items-center justify-center z-50 transition-opacity duration-300 ease-in-out">
    <div class="bg-white rounded-2xl shadow-2xl max-w-lg w-full transform transition-all scale-95 duration-300 ease-out animate-fade-in">
        <!-- Header -->
        <div class="flex justify-between items-center p-6 border-b">
            <div class="flex items-center gap-2">
                <svg class="w-6 h-6 text-blue-500" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M13 16h-1v-4h-1m1-4h.01M12 20.5C6.753 20.5 2.5 16.247 2.5 11S6.753 1.5 12 1.5 21.5 5.753 21.5 11 17.247 20.5 12 20.5z" />
                </svg>
                <h2 class="text-xl font-semibold text-gray-800">Modal Pabrik</h2>
            </div>
            <button wire:click="closeModalFactory('modalFactory')" class="text-gray-500 hover:text-red-500 transition-colors text-2xl leading-none cursor-pointer">
                &times;
            </button>
        </div>

        <!-- Body -->
        <div class="px-6 py-4 text-gray-600">
            <div class="mb-4">
                <label for="name_factory" class="block text-sm font-medium text-gray-700">Nama Pabrik <span class="text-red-600">*</span></label>
                <input type="text" id="name_factory" wire:model.defer="name_factory" placeholder="Masukkan nama Pabrik" class="mt-1 block w-full rounded-md border-gray-300 px-4 py-2 shadow-sm focus:border-blue-500 focus:ring-blue-500">
                @error('name_factory')
                    <p class="text-sm text-red-600 mt-1">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label for="description_factory" class="block text-sm font-medium text-gray-700">Deskripsi</label>
                <textarea id="description_factory" wire:model.defer="description_factory" rows="3" placeholder="Tambahkan deskripsi Pabrik" class="mt-1 block w-full rounded-md border-gray-300 px-4 py-2 shadow-sm focus:border-blue-500 focus:ring-blue-500"></textarea>
                @error('description_factory')
                    <p class="text-sm text-red-600 mt-1">{{ $message }}</p>
                @enderror
            </div>
        </div>

        <!-- Footer -->
        <div class="flex justify-end gap-2 px-6 py-4 border-t">
            <button wire:click="closeModalFactory('modalFactory')" class="px-4 py-2 bg-gray-200 hover:bg-gray-300 text-gray-800 rounded-lg shadow transition cursor-pointer">
                Batal
            </button>
            <button wire:click='submitFactory' class="px-4 py-2 bg-blue-600 hover:bg-blue-700 text-white rounded-lg shadow transition">
                Simpan
            </button>
        </div>
    </div>
</div>
