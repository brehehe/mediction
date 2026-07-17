<!-- Modal Tambah/Edit Item -->
<?php
use Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys;
use Livewire\Mechanisms\ExtendBlade\ExtendBlade;

if (ExtendBlade::isRenderingLivewireComponent()) { ?><!--[if BLOCK]><![endif]--><?php } ?><?php if ($showAddItemModal) { ?>
    <div class="fixed inset-0 bg-gray-600 bg-opacity-50 overflow-y-auto h-full w-full z-50">
        <div class="relative top-20 mx-auto p-5 border w-11/12 md:w-2/3 lg:w-1/2 shadow-lg rounded-md bg-white">
            <div class="mt-3">
                <div class="flex justify-between items-center mb-4">
                    <h3 class="text-lg font-semibold text-gray-900">
                        <?php echo e($isEditItem ? 'Edit Item' : 'Tambah Item Baru'); ?>

                    </h3>
                    <button wire:click="closeAddItemModal()" class="text-gray-400 hover:text-gray-600">
                        <svg class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M6 18L18 6M6 6l12 12" />
                        </svg>
                    </button>
                </div>

                <form wire:submit.prevent="saveItem">
                    

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                        <div class="md:col-span-2">
                            <button type="button" wire:click="openAddProductModal()"
                                class="w-full px-4 py-2 bg-blue-500 text-white rounded-md hover:bg-blue-600 mb-4">
                                <i class="fas fa-search mr-2"></i>Cari Produk
                            </button>
                        </div>

                        <div class="md:col-span-2" <?php SupportCompiledWireKeys::$currentLoop['key'] = 'item-name-'.e($item_name).'-'.e(rand()).''; ?>wire:key="item-name-<?php echo e($item_name); ?>-<?php echo e(rand()); ?>">
                            <label class="block text-sm font-medium text-gray-700 mb-2">
                                Nama Item <span class="text-red-500">*</span>
                            </label>
                            <input type="text" wire:model.live="item_name" class="form-control disabled"
                                placeholder="Masukkan nama item" required>
                            <?php if (ExtendBlade::isRenderingLivewireComponent()) { ?><!--[if BLOCK]><![endif]--><?php } ?><?php $__errorArgs = ['item_name'];
    $__bag = $errors->getBag($__errorArgs[1] ?? 'default');
    if ($__bag->has($__errorArgs[0])) {
        if (isset($message)) {
            $__messageOriginal = $message;
        }
        $message = $__bag->first($__errorArgs[0]); ?>
                                <span class="text-red-500 text-xs"><?php echo e($message); ?></span>
                            <?php unset($message);
        if (isset($__messageOriginal)) {
            $message = $__messageOriginal;
        }
    }
    unset($__errorArgs, $__bag); ?><?php if (ExtendBlade::isRenderingLivewireComponent()) { ?><!--[if ENDBLOCK]><![endif]--><?php } ?>
                        </div>

                        <div <?php SupportCompiledWireKeys::$currentLoop['key'] = 'quantity-'.e($item_quantity).''; ?>wire:key="quantity-<?php echo e($item_quantity); ?>">
                            <label class="block text-sm font-medium text-gray-700 mb-2">
                                Quantity <span class="text-red-500">*</span>
                            </label>
                            <input type="number" wire:model.live="item_quantity" min="1" step="1"
                                class="form-control disabled" required>
                            <?php if (ExtendBlade::isRenderingLivewireComponent()) { ?><!--[if BLOCK]><![endif]--><?php } ?><?php $__errorArgs = ['item_quantity'];
    $__bag = $errors->getBag($__errorArgs[1] ?? 'default');
    if ($__bag->has($__errorArgs[0])) {
        if (isset($message)) {
            $__messageOriginal = $message;
        }
        $message = $__bag->first($__errorArgs[0]); ?>
                                <span class="text-red-500 text-xs"><?php echo e($message); ?></span>
                            <?php unset($message);
        if (isset($__messageOriginal)) {
            $message = $__messageOriginal;
        }
    }
    unset($__errorArgs, $__bag); ?><?php if (ExtendBlade::isRenderingLivewireComponent()) { ?><!--[if ENDBLOCK]><![endif]--><?php } ?>
                        </div>
                        <div <?php SupportCompiledWireKeys::$currentLoop['key'] = 'price-'.e($item_price).'-'.e(rand()).''; ?>wire:key="price-<?php echo e($item_price); ?>-<?php echo e(rand()); ?>">
                            <label class="block text-sm font-medium text-gray-700 mb-2">
                                Harga <span class="text-red-500">*</span>
                            </label>
                            <input type="number" disabled wire:model.live="item_price" min="0" step="0.01"
                                class="form-control disabled" required>
                            <?php if (ExtendBlade::isRenderingLivewireComponent()) { ?><!--[if BLOCK]><![endif]--><?php } ?><?php $__errorArgs = ['item_price'];
    $__bag = $errors->getBag($__errorArgs[1] ?? 'default');
    if ($__bag->has($__errorArgs[0])) {
        if (isset($message)) {
            $__messageOriginal = $message;
        }
        $message = $__bag->first($__errorArgs[0]); ?>
                                <span class="text-red-500 text-xs"><?php echo e($message); ?></span>
                            <?php unset($message);
        if (isset($__messageOriginal)) {
            $message = $__messageOriginal;
        }
    }
    unset($__errorArgs, $__bag); ?><?php if (ExtendBlade::isRenderingLivewireComponent()) { ?><!--[if ENDBLOCK]><![endif]--><?php } ?>
                        </div>
                        

                        <?php if (ExtendBlade::isRenderingLivewireComponent()) { ?><!--[if BLOCK]><![endif]--><?php } ?><?php if ($item_quantity && $item_price) { ?>
                            <div class="md:col-span-2">
                                <div class="bg-blue-50 border border-blue-200 rounded-md p-3">
                                    <p class="text-sm text-blue-800">
                                        <strong>Subtotal: Rp
                                            <?php echo e(number_format($item_quantity * $item_price - ($item_discount ?? 0), 0, ',', '.')); ?></strong>
                                    </p>
                                </div>
                            </div>
                        <?php } ?><?php if (ExtendBlade::isRenderingLivewireComponent()) { ?><!--[if ENDBLOCK]><![endif]--><?php } ?>
                    </div>

                    <div class="mt-6 flex justify-end gap-3">
                        <button type="button" wire:click="closeAddItemModal()"
                            class="px-4 py-2 bg-gray-300 text-gray-700 rounded-md hover:bg-gray-400">
                            Batal
                        </button>
                        <button type="submit" class="px-4 py-2 bg-blue-500 text-white rounded-md hover:bg-blue-600">
                            <?php echo e($isEditItem ? 'Update Item' : 'Simpan Item'); ?>

                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
<?php } ?><?php if (ExtendBlade::isRenderingLivewireComponent()) { ?><!--[if ENDBLOCK]><![endif]--><?php } ?>

<!-- Modal Tambah/Edit Pembayaran -->
<?php if (ExtendBlade::isRenderingLivewireComponent()) { ?><!--[if BLOCK]><![endif]--><?php } ?><?php if ($showAddPaymentModal) { ?>
    <div class="fixed inset-0 bg-gray-600 bg-opacity-50 overflow-y-auto h-full w-full z-50">
        <div class="relative top-20 mx-auto p-5 border w-11/12 md:w-1/2 shadow-lg rounded-md bg-white">
            <div class="mt-3">
                <div class="flex justify-between items-center mb-4">
                    <h3 class="text-lg font-semibold text-gray-900">
                        <?php echo e($isEditPayment ? 'Edit Pembayaran' : 'Tambah Pembayaran Baru'); ?>

                    </h3>
                    <button wire:click="closeAddPaymentModal()" class="text-gray-400 hover:text-gray-600">
                        <svg class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M6 18L18 6M6 6l12 12" />
                        </svg>
                    </button>
                </div>

                <form wire:submit.prevent="savePayment">
                    <div class="space-y-4">
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-2">
                                Metode Pembayaran <span class="text-red-500">*</span>
                            </label>
                            <select wire:model="payment_method_id" class="form-control disabled" required>
                                <option value="">Pilih Metode Pembayaran</option>
                                <?php if (ExtendBlade::isRenderingLivewireComponent()) { ?><!--[if BLOCK]><![endif]--><?php SupportCompiledWireKeys::openLoop(); ?><?php } ?><?php $__currentLoopData = $paymentMethods;
    $__env->addLoop($__currentLoopData);
    foreach ($__currentLoopData as $method) {
        $__env->incrementLoopIndices();
        $loop = $__env->getLastLoop(); ?><?php if (ExtendBlade::isRenderingLivewireComponent()) { ?><?php SupportCompiledWireKeys::startLoopIteration(); ?><?php } ?>
                                    <option value="<?php echo e($method['id']); ?>"><?php echo e($method['name']); ?></option>
                                <?php if (ExtendBlade::isRenderingLivewireComponent()) { ?><?php SupportCompiledWireKeys::endLoop(); ?><?php } ?><?php } $__env->popLoop();
    $loop = $__env->getLastLoop(); ?><?php if (ExtendBlade::isRenderingLivewireComponent()) { ?><!--[if ENDBLOCK]><![endif]--><?php SupportCompiledWireKeys::closeLoop(); ?><?php } ?>
                            </select>
                            <?php if (ExtendBlade::isRenderingLivewireComponent()) { ?><!--[if BLOCK]><![endif]--><?php } ?><?php $__errorArgs = ['payment_method_id'];
    $__bag = $errors->getBag($__errorArgs[1] ?? 'default');
    if ($__bag->has($__errorArgs[0])) {
        if (isset($message)) {
            $__messageOriginal = $message;
        }
        $message = $__bag->first($__errorArgs[0]); ?>
                                <span class="text-red-500 text-xs"><?php echo e($message); ?></span>
                            <?php unset($message);
        if (isset($__messageOriginal)) {
            $message = $__messageOriginal;
        }
    }
    unset($__errorArgs, $__bag); ?><?php if (ExtendBlade::isRenderingLivewireComponent()) { ?><!--[if ENDBLOCK]><![endif]--><?php } ?>
                        </div>

                        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                            

                            <div class="md:col-span-2">
                                <label class="block text-sm font-medium text-gray-700 mb-2">
                                    Pembayaran <span class="text-red-500">*</span>
                                </label>
                                <input type="number" wire:model="payment_real" minz="0" step="0.01"
                                    class="form-control disabled" required>
                                <?php if (ExtendBlade::isRenderingLivewireComponent()) { ?><!--[if BLOCK]><![endif]--><?php } ?><?php $__errorArgs = ['payment_real'];
    $__bag = $errors->getBag($__errorArgs[1] ?? 'default');
    if ($__bag->has($__errorArgs[0])) {
        if (isset($message)) {
            $__messageOriginal = $message;
        }
        $message = $__bag->first($__errorArgs[0]); ?>
                                    <span class="text-red-500 text-xs"><?php echo e($message); ?></span>
                                <?php unset($message);
        if (isset($__messageOriginal)) {
            $message = $__messageOriginal;
        }
    }
    unset($__errorArgs, $__bag); ?><?php if (ExtendBlade::isRenderingLivewireComponent()) { ?><!--[if ENDBLOCK]><![endif]--><?php } ?>
                            </div>
                        </div>
                        

                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-2">Deskripsi</label>
                            <textarea wire:model="payment_description" rows="3" class="form-control disabled"
                                placeholder="Deskripsi pembayaran (opsional)"></textarea>
                        </div>
                        
                    </div>

                    <div class="mt-6 flex justify-end gap-3">
                        <button type="button" wire:click="closeAddPaymentModal()"
                            class="px-4 py-2 bg-gray-300 text-gray-700 rounded-md hover:bg-gray-400">
                            Batal
                        </button>
                        <button type="submit" class="px-4 py-2 bg-blue-500 text-white rounded-md hover:bg-blue-600">
                            <?php echo e($isEditPayment ? 'Update Pembayaran' : 'Simpan Pembayaran'); ?>

                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
<?php } ?><?php if (ExtendBlade::isRenderingLivewireComponent()) { ?><!--[if ENDBLOCK]><![endif]--><?php } ?>

<!-- Modal Pilih Produk -->
<?php if (ExtendBlade::isRenderingLivewireComponent()) { ?><!--[if BLOCK]><![endif]--><?php } ?><?php if ($showAddProductModal) { ?>
    <div class="fixed inset-0 bg-gray-600 bg-opacity-50 overflow-y-auto h-full w-full z-50">
        <div class="relative top-20 mx-auto p-5 border w-11/12 md:w-2/3 lg:w-1/2 shadow-lg rounded-md bg-white">
            <div class="mt-3">
                <div class="flex justify-between items-center mb-4">
                    <h3 class="text-lg font-semibold text-gray-900">Pilih Produk</h3>
                    <button wire:click="closeAddProductModal()" class="text-gray-400 hover:text-gray-600">
                        <svg class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M6 18L18 6M6 6l12 12" />
                        </svg>
                    </button>
                </div>

                <div class="mb-4">
                    <input type="text" wire:model.live="searchProduct" wire:keyup="searchProducts"
                        class="form-control disabled" placeholder="Cari produk berdasarkan nama atau SKU...">
                </div>

                <div class="max-h-64 overflow-y-auto">
                    <?php if (ExtendBlade::isRenderingLivewireComponent()) { ?><!--[if BLOCK]><![endif]--><?php } ?><?php if (count($productSearchResults) > 0) { ?>
                        <?php if (ExtendBlade::isRenderingLivewireComponent()) { ?><!--[if BLOCK]><![endif]--><?php SupportCompiledWireKeys::openLoop(); ?><?php } ?><?php $__currentLoopData = $productSearchResults;
                        $__env->addLoop($__currentLoopData);
                        foreach ($__currentLoopData as $product) {
                            $__env->incrementLoopIndices();
                            $loop = $__env->getLastLoop(); ?><?php if (ExtendBlade::isRenderingLivewireComponent()) { ?><?php SupportCompiledWireKeys::startLoopIteration(); ?><?php } ?>
                            <div class="flex justify-between items-center p-3 border-b hover:bg-gray-50">
                                <div>
                                    <div class="font-medium"><?php echo e($product['name']); ?></div>
                                    <div class="text-sm text-gray-500">
                                        SKU: <?php echo e($product['sku_number'] ?? 'No SKU'); ?>

                                    </div>
                                    <?php if (ExtendBlade::isRenderingLivewireComponent()) { ?><!--[if BLOCK]><![endif]--><?php } ?><?php if (isset($product['product_price']) && $product['product_price'] !== null) { ?>
                                        <div class="text-sm text-green-600">
                                            Rp <?php echo e(number_format($product['product_price']['price'], 0, ',', '.')); ?>

                                        </div>
                                    <?php } ?><?php if (ExtendBlade::isRenderingLivewireComponent()) { ?><!--[if ENDBLOCK]><![endif]--><?php } ?>
                                </div>
                                <button type="button" wire:click="selectProduct('<?php echo e($product['id']); ?>')"
                                    class="bg-blue-500 text-white px-3 py-1 rounded-md text-sm hover:bg-blue-600">
                                    Pilih
                                </button>
                            </div>
                        <?php if (ExtendBlade::isRenderingLivewireComponent()) { ?><?php SupportCompiledWireKeys::endLoop(); ?><?php } ?><?php } $__env->popLoop();
                        $loop = $__env->getLastLoop(); ?><?php if (ExtendBlade::isRenderingLivewireComponent()) { ?><!--[if ENDBLOCK]><![endif]--><?php SupportCompiledWireKeys::closeLoop(); ?><?php } ?>
                    <?php } else { ?>
                        <div class="text-center py-8 text-gray-500">
                            <?php if (ExtendBlade::isRenderingLivewireComponent()) { ?><!--[if BLOCK]><![endif]--><?php } ?><?php if (strlen($searchProduct) >= 2) { ?>
                                <p>Tidak ada produk ditemukan</p>
                            <?php } else { ?>
                                <p>Ketik minimal 2 karakter untuk mencari produk</p>
                            <?php } ?><?php if (ExtendBlade::isRenderingLivewireComponent()) { ?><!--[if ENDBLOCK]><![endif]--><?php } ?>
                        </div>
                    <?php } ?><?php if (ExtendBlade::isRenderingLivewireComponent()) { ?><!--[if ENDBLOCK]><![endif]--><?php } ?>
                </div>
            </div>
        </div>
    </div>
<?php } ?><?php if (ExtendBlade::isRenderingLivewireComponent()) { ?><!--[if ENDBLOCK]><![endif]--><?php } ?><?php /**PATH /var/www/html/mediction/ravedental.mediction.id/resources/views/livewire/admin/master/deposit/detail/admin-master-deposit-detail-modal.blade.php ENDPATH**/ ?>