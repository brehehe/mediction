<div>
    @include('livewire.admin.sale.pos.detail.admin-sale-pos-detail-modal')
    <main class="max-w-full mx-auto p-4 pt-16 grid grid-cols-1 lg:grid-cols-4 gap-6">

        <div class="lg:col-span-4 bg-white rounded-xl shadow-md p-4">
            {{-- <div class="flex flex-col md:flex-row justify-between gap-4">
                <!-- Top row with Resep/Non-Resep buttons -->
                <div class="flex gap-2 w-full">
                    <button wire:click="changeTab('non-resep')" class="cursor-pointer px-4 py-2 {{ $tab == 'non-resep' ? 'bg-green-500 text-white' : 'bg-white text-black' }} rounded-lg hover:bg-green-900 hover:text-white border border-green-500 whitespace-nowrap">
                        <i class="fas fa-pills mr-2"></i>Non Resep
                    </button>
                    <button wire:click="changeTab('resep')" class="cursor-pointer px-4 py-2 {{ $tab == 'resep' ? 'bg-blue-500 text-white' : 'bg-white text-black' }} rounded-lg hover:bg-blue-900 hover:text-white border border-blue-500 whitespace-nowrap">
                        <i class="fas fa-prescription mr-2"></i>Resep
                    </button>
                </div>
            </div> --}}

            <!-- Bottom row with existing buttons -->
            <div class="flex flex-col md:flex-row justify-between gap-4 ">
                <div class="flex gap-2 w-full">
                    {{-- <div>
                        <button wire:click="changeTab('non-resep')" class="cursor-pointer px-4 py-2 {{ $tab == 'non-resep' ? 'bg-green-500 text-white' : 'bg-white text-black' }} rounded-lg hover:bg-green-900 hover:text-white border border-green-500 whitespace-nowrap">
                            <i class="fas fa-pills mr-2"></i>Non Resep
                        </button>
                        <button wire:click="changeTab('resep')" class="cursor-pointer px-4 py-2 {{ $tab == 'resep' ? 'bg-blue-500 text-white' : 'bg-white text-black' }} rounded-lg hover:bg-blue-900 hover:text-white border border-blue-500 whitespace-nowrap">
                            <i class="fas fa-prescription mr-2"></i>Resep
                        </button>
                    </div> --}}
                    <div class="relative flex-1 md:w-64">
                        <input wire:model.live='search_sku' type="text" id="skuInput" placeholder="Masukkan SKU / Scan Barcode" class="w-full pl-10 pr-4 py-2 bg-blue-50 border border-blue-200 rounded-lg focus:ring-2 focus:ring-[#1E3A8A] focus:outline-none" />
                        <i class="fas fa-barcode absolute left-3 top-1/2 -translate-y-1/2 text-[#1E3A8A]"></i>
                    </div>
                    <!-- Right side buttons -->
                    <div class="flex gap-2">
                        <button class="px-4 py-2 bg-yellow-500 text-white rounded-lg hover:bg-yellow-900 whitespace-nowrap" wire:click="openModal()">
                            <i class="fas fa-search mr-2"></i>Pilih Produk
                        </button>
                        {{-- <button class="px-4 py-2 bg-green-400 text-white rounded-lg hover:bg-green-800 whitespace-nowrap">
                            <i class="fas fa-file-lines mr-2"></i>Open Draft
                        </button> --}}
                        {{-- <button class="px-4 py-2 bg-green-500 text-white rounded-lg hover:bg-green-900 whitespace-nowrap">
                            <i class="fas fa-file-lines mr-2"></i>Open Draft
                        </button> --}}
                    </div>
                </div>
            </div>
        </div>

        <div class="bg-white rounded-xl shadow-md p-4 h-[calc(100vh-12rem)] flex flex-col md:col-span-3">
            <h2 class="font-semibold text-lg mb-4"><i class="fas fa-shopping-cart mr-2"></i>Keranjang</h2>
            <div class="flex-1 overflow-y-auto scrollbar-custom">
                <table class="w-full text-sm">
                    <thead>
                        <tr class="border-b">
                            <th class="py-2 text-left">Produk</th>
                            <th class="py-2 text-center">Qty</th>
                            <th class="py-2 text-right">Subtotal</th>
                            <th class="py-2 w-8"></th>
                        </tr>
                    </thead>
                    <tbody>
                        {{-- <!-- Prescription Group 1 -->
                        <tr class="">
                            <td colspan="4" class="py-3 px-2">
                                <div class="flex items-center gap-2">
                                    <span class="font-medium text-blue-600">/R-1</span>
                                    <select class="text-sm border rounded px-2 py-1">
                                        <option>Jenis Resep</option>
                                        <option>Paten</option>
                                        <option>Puyer</option>
                                        <option>Capsule</option>
                                    </select>
                                    <input type="text" placeholder="No. Resep" class="text-sm border rounded px-2 py-1 w-24">
                                    <select class="text-sm border rounded px-2 py-1">
                                        <option>Opsi Dosis</option>
                                        <option>Partial</option>
                                        <option>Gramasi</option>
                                    </select>
                                    <input type="text" placeholder="Dosis Dokter" class="text-sm border rounded px-2 py-1 w-24">
                                </div>
                                <div class="mt-2 text-sm text-gray-600">
                                    <input type="text" placeholder="Aturan Pakai" class="w-full border rounded px-2 py-1" value="3 x 1 sehari sesudah makan">
                                </div>
                            </td>
                        </tr>
                        <tr class="border-b">
                            <td class="py-2">
                                <p class="font-medium">Amoxicillin 500mg</p>
                                <p class="text-xs text-gray-500">@Rp15.000</p>
                            </td>
                            <td class="py-2">
                                <div class="flex justify-center items-center gap-2">
                                    <button class="w-6 h-6 bg-gray-100 rounded-full hover:bg-gray-200"><i class="fas fa-minus text-xs"></i></button>
                                    <input type="number" value="10" class="w-12 text-center border rounded" />
                                    <button class="w-6 h-6 bg-gray-100 rounded-full hover:bg-gray-200"><i class="fas fa-plus text-xs"></i></button>
                                </div>
                            </td>
                            <td class="py-2 text-right">Rp 150.000</td>
                            <td class="py-2 text-center">
                                <button class="text-red-500 hover:text-red-700"><i class="fas fa-trash"></i></button>
                            </td>
                        </tr>

                        <!-- Prescription Group 2 -->
                        <tr class="border-t-4">
                            <td colspan="4" class="py-3 px-2">
                                <div class="flex items-center gap-2">
                                    <span class="font-medium text-blue-600">/R-2</span>
                                    <select class="text-sm border rounded px-2 py-1">
                                        <option>Jenis Resep</option>
                                        <option selected>Puyer</option>
                                        <option>Paten</option>
                                        <option>Capsule</option>
                                    </select>
                                    <input type="text" placeholder="No. Resep" class="text-sm border rounded px-2 py-1 w-24">
                                    <select class="text-sm border rounded px-2 py-1">
                                        <option>Opsi Dosis</option>
                                        <option selected>Partial</option>
                                        <option>Gramasi</option>
                                    </select>
                                    <input type="text" placeholder="Dosis Dokter" class="text-sm border rounded px-2 py-1 w-24">
                                </div>
                                <div class="mt-2 text-sm text-gray-600">
                                    <input type="text" placeholder="Aturan Pakai" class="w-full border rounded px-2 py-1" value="2 x 1 sehari sebelum makan">
                                </div>
                            </td>
                        </tr>

                        <tr class="border-b">
                            <td class="py-2">
                                <p class="font-medium">Paracetamol 500mg</p>
                                <p class="text-xs text-gray-500">@Rp12.000</p>
                            </td>
                            <td class="py-2">
                                <div class="flex justify-center items-center gap-2">
                                    <button class="w-6 h-6 bg-gray-100 rounded-full hover:bg-gray-200"><i class="fas fa-minus text-xs"></i></button>
                                    <input type="number" value="5" class="w-12 text-center border rounded" />
                                    <button class="w-6 h-6 bg-gray-100 rounded-full hover:bg-gray-200"><i class="fas fa-plus text-xs"></i></button>
                                </div>
                            </td>
                            <td class="py-2 text-right">Rp 60.000</td>
                            <td class="py-2 text-center">
                                <button class="text-red-500 hover:text-red-700"><i class="fas fa-trash"></i></button>
                            </td>
                        </tr>

                        <!-- Non-Prescription Item -->
                        <tr class="border-b">
                            <td class="py-2">
                                <p class="font-medium">Vitamin C</p>
                                <p class="text-xs text-gray-500">@Rp25.000</p>
                            </td>
                            <td class="py-2">
                                <div class="flex justify-center items-center gap-2">
                                    <button class="w-6 h-6 bg-gray-100 rounded-full hover:bg-gray-200"><i class="fas fa-minus text-xs"></i></button>
                                    <input type="number" value="1" class="w-12 text-center border rounded" />
                                    <button class="w-6 h-6 bg-gray-100 rounded-full hover:bg-gray-200"><i class="fas fa-plus text-xs"></i></button>
                                </div>
                            </td>
                            <td class="py-2 text-right">Rp 25.000</td>
                            <td class="py-2 text-center">
                                <button class="text-red-500 hover:text-red-700"><i class="fas fa-trash"></i></button>
                            </td>
                        </tr> --}}


                        {{-- <tr class="border-t-4 ">
                            <td colspan="4" class="py-2 px-2">
                                <span class="font-medium">Obat Bebas / Non-Resep</span>
                            </td>
                        </tr> --}}
                        @forelse ($transaction_details as $key_transaction_detail => $transaction_detail)
                            <tr class="border-b">
                                <td class="py-2">
                                    <p class="font-medium">{{ $transaction_detail['product_name'] }}</p>
                                    <p class="text-xs text-gray-500">@Rp{{ number_format($transaction_detail['price'], 0, ',', '.') }}</p>
                                </td>
                                <td class="py-2">
                                    <div class="flex justify-center items-center gap-2">
                                        <button wire:click="updateQuantity('{{ $transaction_detail['id'] }}','decrement')" class="w-6 h-6 bg-gray-100 rounded-full hover:bg-gray-200"><i class="fas fa-minus text-xs"></i></button>
                                        <input type="number" wire:model.lazy='transaction_details.{{ $key_transaction_detail }}.quantity' class="w-48 text-center border rounded" />
                                        <button wire:click="updateQuantity('{{ $transaction_detail['id'] }}','increment')" class="w-6 h-6 bg-gray-100 rounded-full hover:bg-gray-200"><i class="fas fa-plus text-xs"></i></button>
                                    </div>
                                </td>
                                <td class="py-2 text-right">Rp{{ number_format($transaction_detail['sub_total_price'], 0, ',', '.') }}</td>
                                <td class="py-2 text-center">
                                    <button wire:click="confirmDeleteTransactionDetail('{{ $transaction_detail['id'] }}')" class="text-red-500 hover:text-red-700"><i class="fas fa-trash"></i></button>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="4" class="py-2 text-center text-gray-500">Tidak ada produk dalam keranjang</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
            <div class="border-t pt-4 mt-4">
                <div class="flex justify-between text-sm mb-2">
                    <span>Subtotal</span>
                    <span class="font-medium">Rp {{ number_format($transaction->sub_total_price, 0, ',', '.') }}</span>
                </div>
                {{-- <div class="flex justify-between text-sm mb-2">
                    <span>PPN (11%)</span>
                    <span class="font-medium">Rp 25.850</span>
                </div> --}}
                <div class="flex justify-between font-bold">
                    <span>Total</span>
                    <span>Rp {{ number_format($transaction->grand_total_price, 0, ',', '.') }}</span>
                </div>
            </div>
        </div>

        <div class="bg-white rounded-xl shadow-md p-4 h-[calc(100vh-12rem)] flex flex-col">
            <!-- Header Section -->
            <div class="flex justify-between items-center mb-4">
                <h2 class="font-semibold text-lg"><i class="fas fa-credit-card mr-2"></i>Pembayaran</h2>
                <div class="text-sm text-gray-500">
                    <div class="flex items-center">
                        <i class="far fa-clock mr-1"></i>
                        <span>2025-05-22 05:36</span>
                    </div>
                </div>
            </div>

            <!-- Transaction Info Section -->
            <div class="bg-gray-50 rounded-lg p-3 mb-4">
                <div class="grid grid-cols-2 gap-4">
                    <div class="space-y-1">
                        <div class="flex items-center text-sm">
                            <i class="fas fa-receipt text-gray-500 w-5"></i>
                            <span class="text-gray-600">TR-20250522-001</span>
                        </div>
                        <div class="flex items-center text-sm">
                            <i class="fas fa-user text-gray-500 w-5"></i>
                            <span class="font-medium">Ahmad Santoso</span>
                        </div>
                    </div>
                    <div class="text-right">
                        <div class="text-sm text-gray-500">Petugas</div>
                        <div class="font-medium text-sm">brehehe</div>
                    </div>
                </div>
            </div>

            <!-- Main Content -->
            <div class="flex-1 space-y-4">
                <!-- Bill and Discount Section -->
                <div class="grid grid-cols-2 gap-3">
                    <div>
                        <label class="block text-sm font-medium mb-1">Total Tagihan</label>
                        <div class="px-3 py-2 bg-gray-50 border border-gray-200 rounded-lg text-lg font-semibold">
                            Rp 500.000
                        </div>
                    </div>
                    <div>
                        <label class="block text-sm font-medium mb-1">Diskon</label>
                        <div class="relative">
                            <input type="number" class="w-full px-3 py-2 border border-gray-200 rounded-lg focus:ring-2 focus:ring-[#1E3A8A] focus:outline-none" placeholder="0" />
                            <select class="absolute right-0 top-0 h-full w-16 border-l border-gray-200 rounded-r-lg text-sm text-center appearance-none bg-gray-50">
                                <option value="percentage">%</option>
                                <option value="fixed">Rp</option>
                            </select>
                        </div>
                    </div>
                </div>

                <!-- Payment Methods Section -->
                <div class="space-y-3">
                    <div class="flex justify-between items-center">
                        <label class="block text-sm font-medium">Metode Pembayaran</label>
                        <button class="text-sm text-blue-600 hover:text-blue-800">
                            <i class="fas fa-plus-circle mr-1"></i>Tambah Metode
                        </button>
                    </div>

                    <!-- Payment Method Items -->
                    <div class="space-y-2">
                        <!-- Payment Method 1 -->
                        <div class="grid grid-cols-12 gap-2 items-center bg-gray-50 p-2 rounded-lg">
                            <div class="col-span-5">
                                <select class="w-full px-3 py-2 border border-gray-200 rounded-lg text-sm bg-white">
                                    <option value="">Pilih Metode</option>
                                    <option value="cash">Tunai</option>
                                    <option value="debit">Debit Card</option>
                                    <option value="credit">Credit Card</option>
                                    <option value="transfer">Transfer Bank</option>
                                    <option value="ewallet">E-Wallet</option>
                                </select>
                            </div>
                            <div class="col-span-5">
                                <input type="number" class="w-full px-3 py-2 border border-gray-200 rounded-lg text-sm bg-white" placeholder="Nominal" />
                            </div>
                            <div class="col-span-2 flex justify-end">
                                <button class="p-2 text-gray-400 hover:text-blue-600">
                                    <i class="fas fa-ellipsis-v"></i>
                                </button>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Summary Section -->
                <div class="bg-gray-50 rounded-lg p-3 space-y-2">
                    <div class="flex justify-between items-center">
                        <span class="text-sm text-gray-600">Total Pembayaran</span>
                        <span class="text-lg font-semibold text-[#1E3A8A]">Rp 500.000</span>
                    </div>
                    <div class="flex justify-between items-center">
                        <span class="text-sm text-gray-600">Kembalian</span>
                        <span class="text-lg font-semibold text-green-600">Rp 0</span>
                    </div>
                </div>
            </div>

            <!-- Action Buttons -->
            <div class="grid grid-cols-3 gap-3 mt-4">
                <button type="button" class="px-4 py-2 border border-gray-200 rounded-lg hover:bg-gray-50 flex items-center justify-center gap-2">
                    <i class="fas fa-trash"></i>
                    <span>Reset</span>
                </button>
                <button type="button" class="px-4 py-2 bg-green-500 text-white rounded-lg hover:bg-green-600 flex items-center justify-center gap-2">
                    <i class="fas fa-file-lines"></i>
                    <span>Draft</span>
                </button>
                <button type="button" class="px-4 py-2 bg-[#1E3A8A] text-white rounded-lg hover:bg-blue-900 flex items-center justify-center gap-2">
                    <i class="fas fa-check"></i>
                    <span>Proses</span>
                </button>
            </div>
        </div>
    </main>
</div>
