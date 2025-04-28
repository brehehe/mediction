<div>
    @include('livewire.admin.purchase.draft.mail-order.admin-purchase-draft-mail-order-modal')
    <div class="mb-6">
        <div class="flex items-center justify-between">
            <div>
                <h1 class="text-2xl font-bold text-[#1E3A8A]">Draft Surat Pesanan</h1>
                <p class="text-gray-600">Kelola jadwal praktik dokter di klinik Anda.</p>
            </div>
            <div>
                <button wire:click="openModal('modal')" class="btn btn-warning">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24"
                        stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4" />
                    </svg>
                    Pilih Produk
                </button>
                <button wire:click="save()" class="btn btn-primary">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24"
                        stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4" />
                    </svg>
                    Buat Surat Pesanan
                </button>
            </div>
        </div>
    </div>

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
            <input type="text" class="form-control pl-8 py-2 text-sm w-full" placeholder="Cari Sesuatu..."
                wire:model.live='search'>
            <div class="absolute inset-y-0 left-0 flex items-center pl-3 pointer-events-none">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4 text-gray-400" fill="none" viewBox="0 0 24 24"
                    stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                        d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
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
                        <th>Min Request Order</th>
                        <th>Satuan Order</th>
                        <th>Quantity Order</th>
                        <th>Quantity Diterima</th>
                        @if (Auth::user()->company->is_main)
                            <th>Perusahaan</th>
                        @endif
                    </tr>
                </thead>
                <tbody>
                    @forelse ($purchaseRequisitionItems as $index => $purchaseRequisitionItem)
                        @php
                            $itemId = $purchaseRequisitionItem->id; // UUID
                        @endphp
                        <tr>
                            <td class="center">
                                <input type="checkbox" value="{{ $purchaseRequisitionItem->id }}"
                                    wire:model.live="selected">
                            </td>
                            <td>{{ $purchaseRequisitionItem->product_name }}</td>
                            <td>
                                <div class="flex items-center gap-1">
                                    <span>@number($purchaseRequisitionItem->quantity)</span>
                                    <span
                                        class="text-gray-500 text-sm">/{{ $purchaseRequisitionItem->product->unit->name ?? '-' }}</span>
                                </div>
                            </td>
                            <td>
                                <div class="flex items-center gap-1">
                                    <div wire:key="select-{{ rand() }}">
                                        <select x-data x-ref="input" x-init="$nextTick(() => {
                                            $($refs.input).selectize({
                                                dropdownParent: 'body',
                                                allowClear: true,
                                                {{-- plugins: ['clear_button'], --}}
                                                onChange: function(value) {
                                                    @this.set('selectedUnitIds.{{ $itemId }}', value || '');
                                                    @this.call('updateSelectedUnit', '{{ $itemId }}', value);
                                                }
                                            });
                                        })"
                                            id="unit_id_{{ $itemId }}" style="width: 250px;">
                                            <option value="">-- Pilih Satuan Terkecil --</option>
                                            @foreach ($purchaseRequisitionItem->product->productUnits as $productUnit)
                                                <option value="{{ $productUnit->id }}" @selected(($selectedUnitIds[$itemId] ?? '') == $productUnit->id)>
                                                    {{ $productUnit->quantity }} /
                                                    {{ $purchaseRequisitionItem->product->unit->name ?? '-' }}
                                                </option>
                                            @endforeach
                                        </select>
                                    </div>
                                    <button type="button"
                                        wire:click="openModalProductUnit('{{ $purchaseRequisitionItem->id }}')"
                                        class="mt-1 px-4 py-2 bg-yellow-500 text-white rounded hover:bg-yellow-600 flex items-center space-x-1">
                                        <!-- Ikon + -->
                                        <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none"
                                            viewBox="0 0 24 24" stroke="currentColor">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                d="M12 5v14m7-7H5" />
                                        </svg>
                                        <span>Tambah</span>
                                    </button>
                                </div>
                            </td>
                            <td>
                                <div class="flex items-center gap-1">
                                    <span>@number($purchaseRequisitionItem->quantity_detail)</span>
                                    <span
                                        class="text-gray-500 text-sm">/{{ $purchaseRequisitionItem->productUnit->unit->name ?? '-' }}</span>
                                </div>
                            </td>
                            <td>
                                <div class="flex items-center gap-1">
                                    <span>@number($purchaseRequisitionItem->quantity_real)</span>
                                    <span
                                        class="text-gray-500 text-sm">/{{ $purchaseRequisitionItem->product->unit->name ?? '-' }}</span>
                                </div>
                            </td>
                            @if (Auth::user()->company->is_main)
                                <td>{{ $purchaseRequisitionItem->company->name }}</td>
                            @endif
                        </tr>
                    @empty
                        <tr>
                            <td colspan="{{ Auth::user()->company->is_main ? 7 : 6 }}" class="no-data">Tidak ada data
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        <div class="px-5 py-4 bg-gray-50/80 border-t border-gray-200">
            <div class="flex items-center justify-between">
                <div class="text-sm text-gray-700">
                    Menampilkan <span class="font-medium">{{ $purchaseRequisitionItems->firstItem() }}</span> sampai
                    <span class="font-medium">{{ $purchaseRequisitionItems->lastItem() }}</span> dari <span
                        class="font-medium">{{ $purchaseRequisitionItems->total() }}</span> hasil
                </div>
                <div>
                    <nav class="relative z-0 inline-flex rounded-md shadow-sm -space-x-px" aria-label="Pagination">
                        {{ $purchaseRequisitionItems->links('vendor.livewire.custom') }}
                        <!-- Menampilkan pagination -->
                    </nav>
                </div>
            </div>
        </div>
    </div>
    {{-- <div wire:loading wire:target='openModal'>
        @include('layout.loading')
    </div> --}}
</div>
