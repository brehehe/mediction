<div>
    @include('livewire.admin.purchase.mail-order.create.admin-purchase-mail-order-create-modal')
    <div class="mb-4">
        <div class="flex items-center justify-between">
            <div>
                <h1 class="text-2xl font-bold text-[#1E3A8A]">Surat Pesanan</h1>
            </div>
            <button wire:click="save" class="btn btn-primary">
                Buat Surat Pesanan
            </button>
        </div>
    </div>
    <div class="bg-white/80 backdrop-blur-sm rounded-xl p-5 shadow-lg border border-gray-100 mb-6">
        <div class="grid grid-cols-1 gap-4">
            <div>
                <label class="block text-sm font-medium text-gray-700">
                    Supplier <span class="text-red-600">*</span>
                </label>

                <div class="flex items-center gap-2">
                    <div class="flex-1" wire:key="select-{{ rand() }}">
                        <select class="mt-1 form-control" x-data x-ref="input" x-init="$($refs.input).selectize({
                                    dropdownParent: 'body',
                                    allowClear: true,
                                    plugins: ['clear_button'],
                                    onChange: function(e) {
                                        @this.set('supplier_id', e ? e : '');
                                    }
                                });" wire:model.live="supplier_id" id="supplier_id">
                            <option value="">-- Pilih Supplier --</option>
                            @foreach ($suppliers as $key_supplier => $supplier)
                            <option value="{{ $key_supplier }}">{{ $supplier }}</option>
                            @endforeach
                        </select>
                    </div>
                    <!-- Tombol Buka Modal Supplier -->
                    <button type="button" wire:click="openModalSupplier()"
                        class="mt-1 px-4 py-2 h-965 bg-green-500 text-white rounded hover:bg-green-600 flex items-center gap-2">
                        <i class="fa-solid fa-plus text-white text-lg"></i> <!-- Icon Plus dari Font Awesome -->
                    </button>
                </div>

                @error('supplier_id')
                <p class="text-sm text-red-600 mt-1">{{ $message }}</p>
                @enderror
            </div>
        </div>
    </div>
    <div class="mb-4">
        <div class="flex items-center justify-between">
            <div>
                <h1 class="text-2xl font-bold text-[#1E3A8A]">Surat Pesanan</h1>
            </div>
            <div>
                <button wire:click="createDetail()" class="btn btn-warning">
                    <!-- Font Awesome File Icon -->
                    <i class="fa-solid fa-circle-plus text-xl me-1"></i>
                    Tambah Surat Pesanan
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
                        <th>Produk</th>
                        <th>Min Request Order</th>
                        <th class="w-1 center">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($details as $index => $detail)
                    <tr>
                        <td class="center">{{ $index + 1 }}</td>
                        <td>
                            <div wire:key="select-{{ rand() }}">
                                <select class="mt-1 form-control" x-data x-ref="input" x-init="$($refs.input).selectize({
                                            dropdownParent: 'body',
                                            allowClear: true,
                                            plugins: ['clear_button'],
                                            onChange: function(e) {
                                                @this.set('details.{{ $index }}.product_id', e ? e : '')
                                            }
                                        });" wire:model.live="details.{{ $index }}.product_id"
                                    id="details.{{ $index }}.product_id">
                                    <option value="">-- Pilih Produk --</option>
                                    @foreach ($products as $key_product => $product)
                                    <option value="{{ $key_product }}">{{ $product }}</option>
                                    @endforeach
                                </select>
                            </div>
                            @error('details.' . $index . '.product_id')
                            <p class="text-sm text-red-600 mt-1">{{ $message }}</p>
                            @enderror
                        </td>
                        <td>
                            <input type="number" wire:model.lazy="details.{{ $index }}.quantity"
                                class="mt-1 form-control" placeholder="Masukkan Quantity" />
                            @error('details.' . $index . '.quantity')
                            <p class="text-sm text-red-600 mt-1">{{ $message }}</p>
                            @enderror
                        </td>
                        <td>
                            <div class="mt-1 flex rounded-md shadow-sm">
                                <span
                                    class="inline-flex items-center rounded-l-md border border-r-0 border-gray-300 bg-gray-100 px-3 text-gray-500 text-sm">
                                    Rp
                                </span>
                                <input type="text" onkeyup="convertToRupiah(this)"
                                    wire:model.lazy='details.{{ $index }}.sub_total' class="form-control rounded-l-none"
                                    placeholder="0" />
                            </div>
                            @error('details.' . $index . '.sub_total')
                            <p class="text-sm text-red-600 mt-1">{{ $message }}</p>
                            @enderror
                        </td>
                        <td>
                            <div class="flex items-center gap-1">
                                <span>@number($purchaseRequisitionItem->quantity_detail)</span>
                                <span class="text-gray-500 text-sm">/{{
                                    $purchaseRequisitionItem->productUnit->unit->name ?? '-' }}</span>
                            </div>
                        </td>
                        <td>
                            <div class="flex items-center gap-1">
                                <span>@number($purchaseRequisitionItem->quantity_real)</span>
                                <span class="text-gray-500 text-sm">/{{ $purchaseRequisitionItem->product->unit->name ??
                                    '-' }}</span>
                            </div>
                        </td>
                        {{-- <td>Rp{{ number_format($detail['sub_total_price'] ?? 0, 0, ',', '.') }}</td> --}}
                        <td class="center">
                            <button class="btn btn-icon text-red-600 hover:text-red-800 transition-colors delete-btn"
                                wire:click="confirmDelete('{{ $index }}')">
                                <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24"
                                    stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" />
                                </svg>
                            </button>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="6" class="text-center">Tidak ada data paket.</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
