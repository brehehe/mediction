<div>
    <?php
use Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys;
    use Livewire\Mechanisms\ExtendBlade\ExtendBlade;

    echo $__env->make('livewire.admin.purchase.mail-order.detail.admin-purchase-mail-order-detail-modal', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
    <div class="mb-4">
        <div class="flex items-center justify-between">
            <div>
                <h1 class="text-2xl font-bold text-[#1E3A8A]">Detail Surat Pesanan</h1>
            </div>
            <?php if (ExtendBlade::isRenderingLivewireComponent()) { ?><!--[if BLOCK]><![endif]--><?php } ?><?php if ($purchaseRequisition?->id) { ?>
                <a href="<?php echo e(route('user.receipt.mail-order', ['purchase_order_id' => $purchaseRequisition->id])); ?>"
                    class="btn btn-primary">
                    Cetak Surat Pesanan
                </a>
            <?php } ?><?php if (ExtendBlade::isRenderingLivewireComponent()) { ?><!--[if ENDBLOCK]><![endif]--><?php } ?>
        </div>
    </div>
    <div class="bg-white/80 backdrop-blur-sm rounded-xl p-5 shadow-lg border border-gray-100 mb-6">
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-2 gap-4">
            <div>
                <label class="block text-sm font-medium text-gray-700">Nomer SP <span
                        class="text-red-600">*</span></label>
                <div class="flex items-center gap-2">
                    <input type="text" wire:model="number" placeholder="Contoh: SKU12345" disabled
                        class="mt-1 form-control" />
                </div>
            </div>
            <div>
                <label class="block text-sm font-medium text-gray-700">
                    Supplier <span class="text-red-600">*</span>
                </label>

                <div class="flex items-center gap-2">
                    <?php if (ExtendBlade::isRenderingLivewireComponent()) { ?><!--[if BLOCK]><![endif]--><?php } ?><?php if ($status === 'draft') { ?>
                        <div class="flex-1" <?php SupportCompiledWireKeys::$currentLoop['key'] = 'select-'.e(rand()).''; ?><?php SupportCompiledWireKeys::$currentLoop['key'] = 'select-'.e(rand()).''; ?>wire:key="select-<?php echo e(rand()); ?>">
                            <select class="mt-1 form-control" x-data x-ref="input" x-init="$($refs.input).selectize({
                                dropdownParent: 'body',
                                allowClear: true,
                                plugins: ['clear_button'],
                                onChange: function(e) {
                                    window.Livewire.find('<?php echo e($_instance->getId()); ?>').set('supplier_id', e ? e : null);
                                }
                            });"
                                wire:model.live="supplier_id" id="supplier_id">
                                <option value="">-- Pilih Supplier --</option>
                                <?php if (ExtendBlade::isRenderingLivewireComponent()) { ?><!--[if BLOCK]><![endif]--><?php SupportCompiledWireKeys::openLoop(); ?><?php } ?><?php $__currentLoopData = $suppliers;
                        $__env->addLoop($__currentLoopData);
                        foreach ($__currentLoopData as $supplier) {
                            $__env->incrementLoopIndices();
                            $loop = $__env->getLastLoop(); ?><?php if (ExtendBlade::isRenderingLivewireComponent()) { ?><?php SupportCompiledWireKeys::startLoopIteration(); ?><?php } ?>
                                    <option value="<?php echo e($supplier['id']); ?>"><?php echo e($supplier['name']); ?></option>
                                <?php if (ExtendBlade::isRenderingLivewireComponent()) { ?><?php SupportCompiledWireKeys::endLoop(); ?><?php } ?><?php } $__env->popLoop();
                        $loop = $__env->getLastLoop(); ?><?php if (ExtendBlade::isRenderingLivewireComponent()) { ?><!--[if ENDBLOCK]><![endif]--><?php SupportCompiledWireKeys::closeLoop(); ?><?php } ?>
                            </select>
                        </div>
                        <!-- Tombol Buka Modal Supplier -->
                        <button type="button" wire:click="openModalSupplier()"
                            class="mt-1 px-4 py-2 h-965 bg-green-500 text-white rounded hover:bg-green-600 flex items-center gap-2">
                            <i class="fa-solid fa-plus text-white text-lg"></i> <!-- Icon Plus dari Font Awesome -->
                        </button>

                        <!-- Tombol Save Supplier -->
                        <button type="button" wire:click="saveSupplier()"
                            class="mt-1 px-4 py-2 h-965 bg-yellow-500 text-white rounded hover:bg-yellow-600 flex items-center gap-2">
                            <i class="fa-solid fa-save text-white text-lg"></i> <!-- Icon Save dari Font Awesome -->
                        </button>
                    <?php } else { ?>
                        <div class="flex-1" <?php SupportCompiledWireKeys::$currentLoop['key'] = 'select-'.e(rand()).''; ?><?php SupportCompiledWireKeys::$currentLoop['key'] = 'select-'.e(rand()).''; ?>wire:key="select-<?php echo e(rand()); ?>">
                            <select class="mt-1 form-control" x-data x-ref="input" x-init="$($refs.input).selectize({
                                dropdownParent: 'body',
                                allowClear: true,
                                onChange: function(e) {
                                    window.Livewire.find('<?php echo e($_instance->getId()); ?>').set('supplier_id', e ? e : null);
                                }
                            });"
                                wire:model.live="supplier_id" id="supplier_id" disabled class="input-disabled">
                                <option value="">-- Pilih Supplier --</option>
                                <?php if (ExtendBlade::isRenderingLivewireComponent()) { ?><!--[if BLOCK]><![endif]--><?php SupportCompiledWireKeys::openLoop(); ?><?php } ?><?php $__currentLoopData = $suppliers;
                        $__env->addLoop($__currentLoopData);
                        foreach ($__currentLoopData as $supplier) {
                            $__env->incrementLoopIndices();
                            $loop = $__env->getLastLoop(); ?><?php if (ExtendBlade::isRenderingLivewireComponent()) { ?><?php SupportCompiledWireKeys::startLoopIteration(); ?><?php } ?>
                                    <option value="<?php echo e($supplier['id']); ?>"><?php echo e($supplier['name']); ?></option>
                                <?php if (ExtendBlade::isRenderingLivewireComponent()) { ?><?php SupportCompiledWireKeys::endLoop(); ?><?php } ?><?php } $__env->popLoop();
                        $loop = $__env->getLastLoop(); ?><?php if (ExtendBlade::isRenderingLivewireComponent()) { ?><!--[if ENDBLOCK]><![endif]--><?php SupportCompiledWireKeys::closeLoop(); ?><?php } ?>
                            </select>
                        </div>
                    <?php } ?><?php if (ExtendBlade::isRenderingLivewireComponent()) { ?><!--[if ENDBLOCK]><![endif]--><?php } ?>
                </div>

                <?php if (ExtendBlade::isRenderingLivewireComponent()) { ?><!--[if BLOCK]><![endif]--><?php } ?><?php $__errorArgs = ['supplier_id'];
    $__bag = $errors->getBag($__errorArgs[1] ?? 'default');
    if ($__bag->has($__errorArgs[0])) {
        if (isset($message)) {
            $__messageOriginal = $message;
        }
        $message = $__bag->first($__errorArgs[0]); ?>
                    <p class="text-sm text-red-600 mt-1"><?php echo e($message); ?></p>
                <?php unset($message);
        if (isset($__messageOriginal)) {
            $message = $__messageOriginal;
        }
    }
    unset($__errorArgs, $__bag); ?><?php if (ExtendBlade::isRenderingLivewireComponent()) { ?><!--[if ENDBLOCK]><![endif]--><?php } ?>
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
                        <th>Quantity Order</th>
                        <th>Quantity Diterima</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (ExtendBlade::isRenderingLivewireComponent()) { ?><!--[if BLOCK]><![endif]--><?php SupportCompiledWireKeys::openLoop(); ?><?php } ?><?php $__empty_5 = true;
    $__currentLoopData = $purchaseRequisitionItems;
    $__env->addLoop($__currentLoopData);
    foreach ($__currentLoopData as $index => $purchaseRequisitionItem) {
        $__env->incrementLoopIndices();
        $loop = $__env->getLastLoop();
        $__empty_5 = false; ?><?php if (ExtendBlade::isRenderingLivewireComponent()) { ?><?php SupportCompiledWireKeys::startLoopIteration(); ?><?php } ?>
                        <?php
                $itemId = $purchaseRequisitionItem->id; // UUID
        ?>
                        <tr>
                            <td class="center"><?php echo e($loop->iteration); ?> </td>
                            <td><?php echo e($purchaseRequisitionItem->product_name); ?></td>
                            <td>
                                <div class="flex items-center gap-1">
                                    <span><?php echo number_format($purchaseRequisitionItem->quantity_detail, 0, ',', '.'); ?></span>
                                    <span
                                        class="text-gray-500 text-sm">/<?php echo e($purchaseRequisitionItem->productUnit->unit->name ?? '-'); ?></span>
                                </div>
                            </td>
                            <td>
                                <div class="flex items-center gap-1">
                                    <span><?php echo number_format($purchaseRequisitionItem->quantity_real, 0, ',', '.'); ?></span>
                                    <span
                                        class="text-gray-500 text-sm">/<?php echo e($purchaseRequisitionItem->product->unit->name ?? '-'); ?></span>
                                </div>
                            </td>
                        </tr>
                    <?php if (ExtendBlade::isRenderingLivewireComponent()) { ?><?php SupportCompiledWireKeys::endLoop(); ?><?php } ?><?php } $__env->popLoop();
    $loop = $__env->getLastLoop();
    if ($__empty_5) { ?><?php if (ExtendBlade::isRenderingLivewireComponent()) { ?><?php SupportCompiledWireKeys::closeLoop(); ?><?php } ?>
                        <tr>
                            <td colspan="10" class="no-data">Tidak ada data
                            </td>
                        </tr>
                    <?php } ?><?php if (ExtendBlade::isRenderingLivewireComponent()) { ?><!--[if ENDBLOCK]><![endif]--><?php } ?>
                </tbody>
            </table>
        </div>
    </div>
</div><?php /**PATH /var/www/html/mediction/ravedental.mediction.id/resources/views/livewire/admin/purchase/mail-order/detail/admin-purchase-mail-order-detail-index.blade.php ENDPATH**/ ?>