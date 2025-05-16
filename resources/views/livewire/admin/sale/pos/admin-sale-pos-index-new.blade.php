<div>
    <main class="max-w-full mx-auto p-4 pt-16 grid grid-cols-1 lg:grid-cols-4 gap-6">
        <!-- Header with Title, Time, User and SKU Input -->
        <div class="lg:col-span-4 bg-white rounded-xl shadow-md p-4">
            <div class="flex flex-col md:flex-row justify-between gap-4">
                <div class="flex gap-2 w-full">
                    <div class="relative flex-1 md:w-64">
                        <input type="text" id="skuInput" placeholder="Masukkan SKU / Scan Barcode" class="w-full pl-10 pr-4 py-2 bg-blue-50 border border-blue-200 rounded-lg focus:ring-2 focus:ring-[#1E3A8A] focus:outline-none" />
                        <i class="fas fa-barcode absolute left-3 top-1/2 -translate-y-1/2 text-[#1E3A8A]"></i>
                    </div>
                    <button class="px-4 py-2 bg-[#1E3A8A] text-white rounded-lg hover:bg-blue-900 whitespace-nowrap" onclick="openProductModal()">
                        <i class="fas fa-search mr-2"></i>Pilih Produk
                    </button>
                </div>
            </div>
        </div>

        <div class="bg-white rounded-xl shadow-md p-4 h-[calc(100vh-12rem)] flex flex-col md:col-span-3">
            <h2 class="font-semibold text-lg mb-4"><i class="fas fa-shopping-cart mr-2"></i>Keranjang</h2>
            <div class="flex-1 overflow-y-auto scrollbar-custom">
                <!-- Resep Section -->
                <div class="mb-6">
                    <h3 class="font-medium text-blue-600 mb-2">Resep #1</h3>
                    <div class="p-3 rounded-lg mb-3">
                        <div class="grid grid-cols-2 gap-4 mb-3">
                            <div>
                                <label class="text-sm text-gray-600">Jenis Resep</label>
                                <select class="w-full border rounded p-1 text-sm">
                                    <option>Paten</option>
                                    <option>Puyer</option>
                                    <option>Capsule</option>
                                </select>
                            </div>
                            <div>
                                <label class="text-sm text-gray-600">Numero Resep</label>
                                <input type="number" class="w-full border rounded p-1 text-sm" value="1" />
                            </div>
                        </div>
                        <table class="w-full text-sm">
                            <thead>
                                <tr class="border-b bg-blue-100">
                                    <th class="py-2 text-left">Produk</th>
                                    <th class="py-2 text-center">Qty</th>
                                    <th class="py-2 text-right">Subtotal</th>
                                    <th class="py-2 w-8"></th>
                                </tr>
                            </thead>
                            <tbody>
                                <tr class="border-b">
                                    <td class="py-2">
                                        <p class="font-medium">Amoxicillin 500mg</p>
                                        <p class="text-xs text-gray-500">@Rp 15.000</p>
                                    </td>
                                    <td class="py-2">
                                        <div class="flex justify-center items-center gap-2">
                                            <button class="w-6 h-6 bg-gray-100 rounded-full hover:bg-gray-200">
                                                <i class="fas fa-minus text-xs"></i>
                                            </button>
                                            <input type="number" value="10" class="w-12 text-center border rounded" />
                                            <button class="w-6 h-6 bg-gray-100 rounded-full hover:bg-gray-200">
                                                <i class="fas fa-plus text-xs"></i>
                                            </button>
                                        </div>
                                    </td>
                                    <td class="py-2 text-right">Rp 150.000</td>
                                    <td class="py-2 text-center">
                                        <button class="text-red-500 hover:text-red-700"><i class="fas fa-trash"></i></button>
                                    </td>
                                </tr>
                            </tbody>
                        </table>
                        <div class="mt-3">
                            <label class="text-sm text-gray-600">Aturan Pakai</label>
                            <input type="text" class="w-full border rounded p-1 text-sm" value="3 x 1 sehari setelah makan" />
                        </div>
                    </div>

                    <h3 class="font-medium text-blue-600 mb-2">Resep #2</h3>
                    <div class="p-3 rounded-lg mb-3">
                        <div class="grid grid-cols-2 gap-4 mb-3">
                            <div>
                                <label class="text-sm text-gray-600">Jenis Resep</label>
                                <select class="w-full border rounded p-1 text-sm">
                                    <option>Puyer</option>
                                    <option>Paten</option>
                                    <option>Capsule</option>
                                </select>
                            </div>
                            <div>
                                <label class="text-sm text-gray-600">Numero Resep</label>
                                <input type="number" class="w-full border rounded p-1 text-sm" value="1" />
                            </div>
                        </div>
                        <table class="w-full text-sm">
                            <thead>
                                <tr class="border-b bg-blue-100">
                                    <th class="py-2 text-left">Produk</th>
                                    <th class="py-2 text-center">Qty</th>
                                    <th class="py-2 text-right">Subtotal</th>
                                    <th class="py-2 w-8"></th>
                                </tr>
                            </thead>
                            <tbody>
                                <tr class="border-b">
                                    <td class="py-2">
                                        <p class="font-medium">Paracetamol 500mg</p>
                                        <p class="text-xs text-gray-500">@Rp 12.000</p>
                                    </td>
                                    <td class="py-2">
                                        <div class="flex justify-center items-center gap-2">
                                            <button class="w-6 h-6 bg-gray-100 rounded-full hover:bg-gray-200">
                                                <i class="fas fa-minus text-xs"></i>
                                            </button>
                                            <input type="number" value="5" class="w-12 text-center border rounded" />
                                            <button class="w-6 h-6 bg-gray-100 rounded-full hover:bg-gray-200">
                                                <i class="fas fa-plus text-xs"></i>
                                            </button>
                                        </div>
                                    </td>
                                    <td class="py-2 text-right">Rp 60.000</td>
                                    <td class="py-2 text-center">
                                        <button class="text-red-500 hover:text-red-700"><i class="fas fa-trash"></i></button>
                                    </td>
                                </tr>
                            </tbody>
                        </table>
                        <div class="mt-3">
                            <label class="text-sm text-gray-600">Aturan Pakai</label>
                            <input type="text" class="w-full border rounded p-1 text-sm" value="2 x 1 sehari sebelum makan" />
                        </div>
                    </div>

                    <!-- Non-Resep Section -->
                    <h3 class="font-medium text-green-600 mb-2">Obat Bebas</h3>
                    <div class="bg-green-50 p-3 rounded-lg">
                        <table class="w-full text-sm">
                            <thead>
                                <tr class="border-b bg-green-100">
                                    <th class="py-2 text-left">Produk</th>
                                    <th class="py-2 text-center">Qty</th>
                                    <th class="py-2 text-right">Subtotal</th>
                                    <th class="py-2 w-8"></th>
                                </tr>
                            </thead>
                            <tbody>
                                <tr class="border-b">
                                    <td class="py-2">
                                        <p class="font-medium">Vitamin C</p>
                                        <p class="text-xs text-gray-500">@Rp 25.000</p>
                                    </td>
                                    <td class="py-2">
                                        <div class="flex justify-center items-center gap-2">
                                            <button class="w-6 h-6 bg-gray-100 rounded-full hover:bg-gray-200">
                                                <i class="fas fa-minus text-xs"></i>
                                            </button>
                                            <input type="number" value="1" class="w-12 text-center border rounded" />
                                            <button class="w-6 h-6 bg-gray-100 rounded-full hover:bg-gray-200">
                                                <i class="fas fa-plus text-xs"></i>
                                            </button>
                                        </div>
                                    </td>
                                    <td class="py-2 text-right">Rp 25.000</td>
                                    <td class="py-2 text-center">
                                        <button class="text-red-500 hover:text-red-700"><i class="fas fa-trash"></i></button>
                                    </td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>

            <!-- Total Section -->
            <div class="border-t pt-4 mt-4">
                <div class="flex justify-between text-sm mb-2">
                    <span>Subtotal</span>
                    <span class="font-medium">Rp 235.000</span>
                </div>
                <div class="flex justify-between text-sm mb-2">
                    <span>PPN (11%)</span>
                    <span class="font-medium">Rp 25.850</span>
                </div>
                <div class="flex justify-between font-bold">
                    <span>Total</span>
                    <span>Rp 260.850</span>
                </div>
            </div>
        </div>

        <div class="bg-white rounded-xl shadow-md p-4 h-[calc(100vh-12rem)] flex flex-col">
            <h2 class="font-semibold text-lg mb-4"><i class="fas fa-credit-card mr-2"></i>Pembayaran</h2>
            <form class="flex-1 flex flex-col">
                <div class="space-y-4 flex-1">
                    <!-- Customer Info -->
                    <div>
                        <label class="block text-sm font-medium mb-1">Nama Pelanggan</label>
                        <input type="text" class="w-full px-3 py-2 border border-gray-200 rounded-lg focus:ring-2 focus:ring-[#1E3A8A] focus:outline-none" placeholder="Masukkan nama pelanggan" />
                    </div>
                    <div>
                        <label class="block text-sm font-medium mb-1">No. Telp</label>
                        <input type="tel" class="w-full px-3 py-2 border border-gray-200 rounded-lg focus:ring-2 focus:ring-[#1E3A8A] focus:outline-none" placeholder="Masukkan nomor telepon" />
                    </div>

                    <!-- Payment Method -->
                    <div>
                        <label class="block text-sm font-medium mb-2">Metode Pembayaran</label>
                        <div class="grid grid-cols-2 gap-2">
                            <button type="button" class="flex items-center justify-center gap-2 px-4 py-2 border border-[#1E3A8A] text-[#1E3A8A] rounded-lg hover:bg-blue-50">
                                <i class="fas fa-money-bill"></i>
                                <span>Tunai</span>
                            </button>
                            <button type="button" class="flex items-center justify-center gap-2 px-4 py-2 border border-gray-200 rounded-lg hover:bg-gray-50">
                                <i class="fas fa-credit-card"></i>
                                <span>Non-Tunai</span>
                            </button>
                        </div>
                    </div>

                    <!-- Amount -->
                    <div>
                        <label class="block text-sm font-medium mb-1">Nominal Bayar</label>
                        <input type="number" class="w-full px-3 py-2 border border-gray-200 rounded-lg focus:ring-2 focus:ring-[#1E3A8A] focus:outline-none" placeholder="Rp 0" />
                    </div>
                    <div>
                        <label class="block text-sm font-medium mb-1">Kembalian</label>
                        <input type="text" class="w-full px-3 py-2 bg-gray-50 border border-gray-200 rounded-lg" value="Rp 0" disabled />
                    </div>
                </div>

                <!-- Action Buttons -->
                <div class="grid grid-cols-2 gap-3 mt-6">
                    <button type="button" class="px-4 py-2 border border-gray-200 rounded-lg hover:bg-gray-50 flex items-center justify-center gap-2">
                        <i class="fas fa-trash"></i>
                        <span>Reset</span>
                    </button>
                    <button type="submit" class="px-4 py-2 bg-[#1E3A8A] text-white rounded-lg hover:bg-blue-900 flex items-center justify-center gap-2">
                        <i class="fas fa-check"></i>
                        <span>Proses</span>
                    </button>
                </div>
            </form><!-- Your existing content -->
        </div>

        <!-- Product Selection Modal -->
        <div id="productModal" class="hidden fixed inset-0 bg-black bg-opacity-50 z-50 flex items-center justify-center">
            <div class="bg-white rounded-xl shadow-lg w-full max-w-2xl max-h-[80vh] overflow-hidden">
                <!-- Modal Header -->
                <div class="p-4 border-b">
                    <div class="flex items-center justify-between">
                        <h3 class="font-semibold text-lg">Pilih Produk</h3>
                        <button onclick="closeProductModal()" class="text-gray-500 hover:text-gray-700">
                            <i class="fas fa-times"></i>
                        </button>
                    </div>
                    <!-- Search in Modal -->
                    <div class="mt-4 relative">
                        <input type="text" placeholder="Cari produk..." class="w-full pl-10 pr-4 py-2 border border-gray-200 rounded-lg focus:ring-2 focus:ring-[#1E3A8A] focus:outline-none" />
                        <i class="fas fa-search absolute left-3 top-1/2 -translate-y-1/2 text-gray-400"></i>
                    </div>
                </div>

                <!-- Modal Body -->
                <div class="p-4 overflow-y-auto max-h-[calc(80vh-140px)]">
                    <!-- Product List -->
                    <!-- Example Product Item -->
                    <div class="flex items-center p-3 border-b hover:bg-gray-50 cursor-pointer">
                        <div class="flex-1">
                            <div class="flex justify-between">
                                <div>
                                    <h4 class="font-medium">Paracetamol 500mg</h4>
                                    <p class="text-sm text-gray-500">SKU: PARA-500</p>
                                </div>
                                <div class="text-right">
                                    <p class="font-semibold">Rp 12.000</p>
                                    <p class="text-sm text-green-600">Stok: 100</p>
                                </div>
                            </div>
                        </div>
                    </div>
                    <!-- Add more product items here -->
                </div>

                <!-- Modal Footer -->
                <div class="p-4 border-t">
                    <div class="flex justify-end gap-2">
                        <button onclick="closeProductModal()" class="px-4 py-2 border border-gray-200 rounded-lg hover:bg-gray-50">
                            Batal
                        </button>
                        <button class="px-4 py-2 bg-[#1E3A8A] text-white rounded-lg hover:bg-blue-900">
                            Pilih Produk
                        </button>
                    </div>
                </div>
            </div>
        </div>
    </main>
</div>
