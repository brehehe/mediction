<div>
    <div class="mb-6">
        <div class="flex items-center justify-between">
            <div>
                <h1 class="text-2xl font-bold text-[#1E3A8A]">Tambah Produk</h1>
                <p class="text-gray-600">Kelola produk yang tersedia di toko Anda dengan mudah.</p>
            </div>
            <div>
                <button wire:click="createProduct()" class="inline-flex items-center px-4 py-2 bg-blue-600 text-white text-sm font-medium rounded-md shadow hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4 mr-1" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4" />
                    </svg>
                    Simpan Produk
                </button>
            </div>
        </div>
    </div>
    <div class="p-6 bg-white shadow rounded-lg">
        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
            <!-- SKU Number -->
            <div>
                <label class="block text-sm font-medium text-gray-700">SKU Number</label>
                <input type="text" wire:model="sku_number" placeholder="Contoh: SKU12345" class="mt-1 block w-full rounded-md border-gray-300 px-4 py-2 shadow-sm focus:border-blue-500 focus:ring-blue-500" />
            </div>

            <!-- Product Name -->
            <div>
                <label class="block text-sm font-medium text-gray-700">Nama Produk</label>
                <input type="text" wire:model="name" placeholder="Nama produk" class="mt-1 block w-full rounded-md border-gray-300 px-4 py-2 shadow-sm focus:border-blue-500 focus:ring-blue-500" />
            </div>

            <!-- Description -->
            <div class="md:col-span-2">
                <label class="block text-sm font-medium text-gray-700">Deskripsi</label>
                <textarea wire:model="description" placeholder="Deskripsi produk..." class="mt-1 block w-full rounded-md border-gray-300 px-4 py-2 shadow-sm focus:border-blue-500 focus:ring-blue-500"></textarea>
            </div>

            <!-- Kategori -->
            {{-- <div>
                <label class="block text-sm font-medium text-gray-700">Kategori Produk</label>
                <select wire:model="product_category_id" class="mt-1 block w-full rounded-md border-gray-300 px-4 py-2 shadow-sm focus:border-blue-500 focus:ring-blue-500">
                    <option value="">-- Pilih Kategori --</option>
                    @foreach ($productCategorys as $productCategory)
                        <option value="{{ $productCategory['id'] }}">{{ $productCategory['name'] }}</option>
                    @endforeach
                </select>
            </div> --}}
            <div>
                <label class="block text-sm font-medium text-gray-700">Kategori Produk</label>
                <div wire:key="select-{{ rand() }}">
                    <!-- Jalur Registrasi -->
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
            </div>

            <div>
                <label class="block text-sm font-medium text-gray-700">Pabrik Produk (Opsional)</label>
                <div wire:key="select-{{ rand() }}">
                    <!-- Jalur Registrasi -->
                    <select x-data x-ref="input" x-init="$($refs.input).selectize({
                        dropdownParent: 'body',
                        allowClear: true,
                        plugins: ['clear_button'],
                        onChange: function(e) {
                            @this.set('product_category_id', e ? e : '');
                        }
                    });" wire:model.live="product_category_id" id="product_category_id">
                        <option value="">-- Pilih Pabrik Produk --</option>
                        @foreach ($productFactorys as $productFactory)
                            <option value="{{ $productFactory['id'] }}">{{ $productFactory['name'] }}</option>
                        @endforeach
                    </select>
                </div>
            </div>

            <div>
                <label class="block text-sm font-medium text-gray-700">Rak Produk</label>
                <div wire:key="select-{{ rand() }}">
                    <!-- Jalur Registrasi -->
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
            </div>

            <!-- Tipe Produk -->
            <div>
                <label class="block text-sm font-medium text-gray-700">Tipe Produk</label>
                <div wire:key="select-{{ rand() }}">
                    <!-- Jalur Registrasi -->
                    <select x-data x-ref="input" x-init="$($refs.input).selectize({
                        dropdownParent: 'body',
                        allowClear: true,
                        plugins: ['clear_button'],
                        onChange: function(e) {
                            @this.set('product_rack_id', e ? e : '');
                        }
                    });" wire:model.live="product_rack_id" id="product_rack_id">
                        <option value="">-- Pilih Tipe Produk --</option>
                        @foreach ($productTypes as $productType)
                            <option value="{{ $productType['id'] }}">{{ $productType['name'] }}</option>
                        @endforeach
                    </select>
                </div>
            </div>

            {{-- <div>
                <label class="block text-sm font-medium text-gray-700">Tipe Produk</label>
                <div wire:key="select-{{ rand() }}">
                    <!-- Jalur Registrasi -->
                    <select wire:model.live="registration_path" id="registration_path" x-data x-ref="input" x-init="$($refs.input).selectize({
                        dropdownParent: 'body',
                        allowClear: true,
                        plugins: ['clear_button'],
                        onChange: function(e) {
                            @this.set('registration_path', e ? e : '');
                        }
                    });" wire:model.live="registration_path" id="registration_path">
                        <option value="">-- Pilih Pelanggan --</option>
                        <option value="9c4cf6d7-fb55-4861-b565-ad2e9b4fe988">Ir Soekarno - Pelanggan</option>
                        <option value="9c690f73-d4c5-4365-98cd-ea20fae97501">Abdulloh - Pelanggan</option>
                        <option value="9c94a50c-9d01-47c7-b2c9-ecceb70338fd">bu ade - Pelanggan</option>
                        <option value="9ca4b413-ca82-42a8-bd4f-cde4dd4c0f32">Tes Pelanggan - Pelanggan</option>
                        <option value="9ca5ac49-82fe-4da6-9dac-c65e90d68067">Coba Pelanggan Baru - Pelanggan</option>
                        <option value="9ca62316-92d5-4f43-b8c9-d815918c31a3">Test 123 - Pelanggan</option>
                        <option value="9ca629d5-a250-41a1-b212-37ec25e79bc4">Elon Mask - Pelanggan</option>
                        <option value="9ca62afa-dd7d-4663-a07f-c84c779c7bc8">Mark Zukenburg - Pelanggan</option>
                        <option value="9cbd58b8-d4cd-4793-95a0-6a4443464918">Test pelanggan baru - Pelanggan</option>
                        <option value="9cbd6e8e-e801-48ab-ab7c-696a744b0db7">Test 456 - Pelanggan</option>
                    </select>
                </div>
            </div> --}}

            <div>
                <label class="block text-sm font-medium text-gray-700">Deviasi Harga Jual</label>
                <input type="number" wire:model="sale_price_deviation" placeholder="Contoh: 1000" class="mt-1 block w-full rounded-md border-gray-300 px-4 py-2 shadow-sm focus:border-blue-500 focus:ring-blue-500" />
            </div>

            <!-- Narkotika -->
            <div class="flex items-center mt-6">
                <input type="checkbox" wire:model="is_narcotics" class="rounded border-gray-300 text-blue-600 focus:ring-blue-500" />
                <label class="ml-2 block text-sm text-gray-700">Narkotika</label>
            </div>

            <!-- Dosis -->
            <div>
                <label class="block text-sm font-medium text-gray-700">Dosis Obat</label>
                <input type="number" wire:model="medicine_dosage" placeholder="Contoh: 500" class="mt-1 block w-full rounded-md border-gray-300 px-4 py-2 shadow-sm focus:border-blue-500 focus:ring-blue-500" />
            </div>

            <!-- Satuan Dosis -->
            <div>
                <label class="block text-sm font-medium text-gray-700">Satuan Dosis</label>
                <input type="text" wire:model="dosage_unit" placeholder="Contoh: mg, ml" class="mt-1 block w-full rounded-md border-gray-300 px-4 py-2 shadow-sm focus:border-blue-500 focus:ring-blue-500" />
            </div>

            <!-- Minimum Stock -->
            <div>
                <label class="block text-sm font-medium text-gray-700">Stok Minimum</label>
                <input type="number" wire:model="minimun_stock" placeholder="Contoh: 10" class="mt-1 block w-full rounded-md border-gray-300 px-4 py-2 shadow-sm focus:border-blue-500 focus:ring-blue-500" />
            </div>

            <!-- Safety Stock -->
            <div>
                <label class="block text-sm font-medium text-gray-700">Stok Aman</label>
                <input type="number" wire:model="safety_stock" placeholder="Contoh: 20" class="mt-1 block w-full rounded-md border-gray-300 px-4 py-2 shadow-sm focus:border-blue-500 focus:ring-blue-500" />
            </div>

            <!-- Maximum Stock -->
            <div>
                <label class="block text-sm font-medium text-gray-700">Stok Maksimum</label>
                <input type="number" wire:model="maximum_stock" placeholder="Contoh: 100" class="mt-1 block w-full rounded-md border-gray-300 px-4 py-2 shadow-sm focus:border-blue-500 focus:ring-blue-500" />
            </div>

            <!-- Reorder Level -->
            <div>
                <label class="block text-sm font-medium text-gray-700">Level Pemesanan Ulang</label>
                <input type="number" wire:model="reorder_level" placeholder="Contoh: 30" class="mt-1 block w-full rounded-md border-gray-300 px-4 py-2 shadow-sm focus:border-blue-500 focus:ring-blue-500" />
            </div>

            <!-- Reorder Quantity -->
            <div>
                <label class="block text-sm font-medium text-gray-700">Jumlah Pemesanan Ulang</label>
                <input type="number" wire:model="reorder_quantity" placeholder="Contoh: 50" class="mt-1 block w-full rounded-md border-gray-300 px-4 py-2 shadow-sm focus:border-blue-500 focus:ring-blue-500" />
            </div>

            <!-- Reorder Time -->
            <div>
                <label class="block text-sm font-medium text-gray-700">Waktu Pemesanan Ulang (hari)</label>
                <input type="number" wire:model="reorder_time" placeholder="Contoh: 7" class="mt-1 block w-full rounded-md border-gray-300 px-4 py-2 shadow-sm focus:border-blue-500 focus:ring-blue-500" />
            </div>
        </div>

    </div>
</div>
