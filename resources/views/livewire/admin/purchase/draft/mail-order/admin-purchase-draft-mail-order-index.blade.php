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
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4" />
                    </svg>
                    Buat Produk
                </button>
                <button wire:click="save()" class="btn btn-primary">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4" />
                    </svg>
                    Buat Surat Pesanan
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
                        <th>Satuan Order</th>
                        <th>Quantity Order</th>
                        <th>Quantity Diterima</th>
                        @if (Auth::user()->company->is_main)
                            <th>Perusahaan</th>
                        @endif
                    </tr>
                </thead>
                <tbody>
                @foreach ($purchaseRequisitionItems as $index => $purchaseRequisitionItem)
                    <tr>
                    <td class="center">{{ $purchaseRequisitionItems->firstItem() + $index }}</td>
                    <td>{{$purchaseRequisitionItem->product_name}}</td>
                    <td>@number($purchaseRequisitionItem->quantity)</td>
                    </tr>
                @endforeach
                </tbody>
            </table>
        </div>
    </div>
    <div wire:loading wire:target='openModal'>
        @include('layout.loading')
    </div>
</div>
