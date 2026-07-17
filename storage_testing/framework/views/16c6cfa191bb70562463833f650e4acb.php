<div>
    <div class="mb-4">
        <div class="flex items-center justify-between">
            <div>
                <h1 class="text-2xl font-bold text-[#1E3A8A]">Mutasi Stok Detail</h1>
            </div>
            <?php
use Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys;
            use Livewire\Mechanisms\ExtendBlade\ExtendBlade;

            if (ExtendBlade::isRenderingLivewireComponent()) { ?><!--[if BLOCK]><![endif]--><?php } ?><?php if (! $data_id) { ?>
                <div>
                    <button wire:click="confirmSave()" class="btn btn-primary">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24"
                            stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4" />
                        </svg>
                        Simpan Mutasi Stok Detail
                    </button>
                </div>
            <?php } ?><?php if (ExtendBlade::isRenderingLivewireComponent()) { ?><!--[if ENDBLOCK]><![endif]--><?php } ?>
        </div>
    </div>
    <div class="p-6 bg-white shadow rounded-lg mb-4">
        <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
            <div>
                <label for="code" class="block text-sm font-medium text-gray-700">Kode <span
                        class="text-red-600">*</span></label>
                <input type="text" class="mt-1 form-control" wire:model.live='code' id="code"
                    placeholder="Masukkan Kode" autocomplete="false" <?php echo e($data_id ? 'disabled' : ''); ?>>
                <?php if (ExtendBlade::isRenderingLivewireComponent()) { ?><!--[if BLOCK]><![endif]--><?php } ?><?php $__errorArgs = ['code'];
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
            <div>
                <label for="name" class="block text-sm font-medium text-gray-700">Judul <span
                        class="text-red-600">*</span></label>
                <input type="text" class="mt-1 form-control" wire:model.live='name' id="name"
                    placeholder="Masukkan Judul" autocomplete="false" <?php echo e($data_id ? 'disabled' : ''); ?>>
                <?php if (ExtendBlade::isRenderingLivewireComponent()) { ?><!--[if BLOCK]><![endif]--><?php } ?><?php $__errorArgs = ['name'];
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
            <div>
                <label for="company_id" class="block text-sm font-medium text-gray-700">Perusahaan <span
                        class="text-red-600">*</span></label>
                <?php if (ExtendBlade::isRenderingLivewireComponent()) { ?><!--[if BLOCK]><![endif]--><?php } ?><?php if ($data_id) { ?>
                    <div <?php SupportCompiledWireKeys::$currentLoop['key'] = 'select-'.e(rand()).''; ?><?php SupportCompiledWireKeys::$currentLoop['key'] = 'select-'.e(rand()).''; ?><?php SupportCompiledWireKeys::$currentLoop['key'] = 'select-'.e(rand()).''; ?><?php SupportCompiledWireKeys::$currentLoop['key'] = 'select-'.e(rand()).''; ?>wire:key="select-<?php echo e(rand()); ?>">
                        <select class="mt-1 form-control" x-data x-ref="input" x-init="$($refs.input).selectize({
                            dropdownParent: 'body',
                            allowClear: true,
                            onChange: function(e) {
                                window.Livewire.find('<?php echo e($_instance->getId()); ?>').set('company_id', e ? e : null);
                            }
                        });"
                            wire:model.lazy="company_id" id="company_id" <?php echo e($data_id ? 'disabled' : ''); ?>>
                            <option value="">-- Pilih Perusahaan --</option>
                            <?php if (ExtendBlade::isRenderingLivewireComponent()) { ?><!--[if BLOCK]><![endif]--><?php SupportCompiledWireKeys::openLoop(); ?><?php } ?><?php $__currentLoopData = $companys;
                    $__env->addLoop($__currentLoopData);
                    foreach ($__currentLoopData as $key_company => $company) {
                        $__env->incrementLoopIndices();
                        $loop = $__env->getLastLoop(); ?><?php if (ExtendBlade::isRenderingLivewireComponent()) { ?><?php SupportCompiledWireKeys::startLoopIteration(); ?><?php } ?>
                                <option value="<?php echo e($key_company); ?>"><?php echo e($company); ?></option>
                            <?php if (ExtendBlade::isRenderingLivewireComponent()) { ?><?php SupportCompiledWireKeys::endLoop(); ?><?php } ?><?php } $__env->popLoop();
                    $loop = $__env->getLastLoop(); ?><?php if (ExtendBlade::isRenderingLivewireComponent()) { ?><!--[if ENDBLOCK]><![endif]--><?php SupportCompiledWireKeys::closeLoop(); ?><?php } ?>
                        </select>
                    </div>
                <?php } else { ?>
                    <div <?php SupportCompiledWireKeys::$currentLoop['key'] = 'select-'.e(rand()).''; ?><?php SupportCompiledWireKeys::$currentLoop['key'] = 'select-'.e(rand()).''; ?><?php SupportCompiledWireKeys::$currentLoop['key'] = 'select-'.e(rand()).''; ?><?php SupportCompiledWireKeys::$currentLoop['key'] = 'select-'.e(rand()).''; ?>wire:key="select-<?php echo e(rand()); ?>">
                        <select class="mt-1 form-control" x-data x-ref="input" x-init="$($refs.input).selectize({
                            dropdownParent: 'body',
                            allowClear: true,
                            plugins: ['clear_button'],
                            onChange: function(e) {
                                window.Livewire.find('<?php echo e($_instance->getId()); ?>').set('company_id', e ? e : null);
                            }
                        });"
                            wire:model.lazy="company_id" id="company_id" <?php echo e($data_id ? 'disabled' : ''); ?>>
                            <option value="">-- Pilih Perusahaan --</option>
                            <?php if (ExtendBlade::isRenderingLivewireComponent()) { ?><!--[if BLOCK]><![endif]--><?php SupportCompiledWireKeys::openLoop(); ?><?php } ?><?php $__currentLoopData = $companys;
                    $__env->addLoop($__currentLoopData);
                    foreach ($__currentLoopData as $key_company => $company) {
                        $__env->incrementLoopIndices();
                        $loop = $__env->getLastLoop(); ?><?php if (ExtendBlade::isRenderingLivewireComponent()) { ?><?php SupportCompiledWireKeys::startLoopIteration(); ?><?php } ?>
                                <option value="<?php echo e($key_company); ?>"><?php echo e($company); ?></option>
                            <?php if (ExtendBlade::isRenderingLivewireComponent()) { ?><?php SupportCompiledWireKeys::endLoop(); ?><?php } ?><?php } $__env->popLoop();
                    $loop = $__env->getLastLoop(); ?><?php if (ExtendBlade::isRenderingLivewireComponent()) { ?><!--[if ENDBLOCK]><![endif]--><?php SupportCompiledWireKeys::closeLoop(); ?><?php } ?>
                        </select>
                    </div>
                <?php } ?><?php if (ExtendBlade::isRenderingLivewireComponent()) { ?><!--[if ENDBLOCK]><![endif]--><?php } ?>
                <?php if (ExtendBlade::isRenderingLivewireComponent()) { ?><!--[if BLOCK]><![endif]--><?php } ?><?php $__errorArgs = ['company_id'];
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
            <div class="md:col-span-3">
                <label for="description" class="block text-sm font-medium text-gray-700">Deskripsi</label>
                <textarea class="mt-1 form-control" wire:model.live='description' id="description" placeholder="Masukkan Deskripsi"
                    <?php echo e($data_id ? 'disabled' : ''); ?>></textarea>
                <?php if (ExtendBlade::isRenderingLivewireComponent()) { ?><!--[if BLOCK]><![endif]--><?php } ?><?php $__errorArgs = ['description'];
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
    <div class="mb-4">
        <div class="flex items-center justify-between">
            <div>
                <h1 class="text-2xl font-bold text-[#1E3A8A]">Mutasi Stock</h1>
            </div>
            <?php if (ExtendBlade::isRenderingLivewireComponent()) { ?><!--[if BLOCK]><![endif]--><?php } ?><?php if (! $data_id) { ?>
                <div>
                    <button wire:click="addDetail()" class="btn btn-warning">
                        <!-- Font Awesome File Icon -->
                        <i class="fa-solid fa-circle-plus text-xl me-1"></i>
                        Tambah Mutasi Stock
                    </button>
                </div>
            <?php } ?><?php if (ExtendBlade::isRenderingLivewireComponent()) { ?><!--[if ENDBLOCK]><![endif]--><?php } ?>
        </div>
    </div>
    <div class="bg-white/80 backdrop-blur-sm rounded-xl shadow-lg border border-gray-100 overflow-hidden mb-6">
        <div class="table-container">
            <table class="table">
                <thead>
                    <tr>
                        <th class="w-1 center">No</th>
                        <th>Produk</th>
                        <th>Quantity Fisik</th>
                        <th>Quantity</th>
                        <?php if (ExtendBlade::isRenderingLivewireComponent()) { ?><!--[if BLOCK]><![endif]--><?php } ?><?php if (! $data_id) { ?>
                            <th class="w-1 center">Aksi</th>
                        <?php } ?><?php if (ExtendBlade::isRenderingLivewireComponent()) { ?><!--[if ENDBLOCK]><![endif]--><?php } ?>
                    </tr>
                </thead>
                <tbody>
                    <?php if (ExtendBlade::isRenderingLivewireComponent()) { ?><!--[if BLOCK]><![endif]--><?php SupportCompiledWireKeys::openLoop(); ?><?php } ?><?php $__empty_5 = true;
            $__currentLoopData = $details;
            $__env->addLoop($__currentLoopData);
            foreach ($__currentLoopData as $key_detail => $detail) {
                $__env->incrementLoopIndices();
                $loop = $__env->getLastLoop();
                $__empty_5 = false; ?><?php if (ExtendBlade::isRenderingLivewireComponent()) { ?><?php SupportCompiledWireKeys::startLoopIteration(); ?><?php } ?>
                        <tr>
                            <td class="center"><?php echo e($key_detail + 1); ?></td>
                            <td>
                                <?php if (ExtendBlade::isRenderingLivewireComponent()) { ?><!--[if BLOCK]><![endif]--><?php } ?><?php if ($data_id) { ?>
                                    <div <?php SupportCompiledWireKeys::$currentLoop['key'] = 'select-'.e(rand()).''; ?><?php SupportCompiledWireKeys::$currentLoop['key'] = 'select-'.e(rand()).''; ?><?php SupportCompiledWireKeys::$currentLoop['key'] = 'select-'.e(rand()).''; ?><?php SupportCompiledWireKeys::$currentLoop['key'] = 'select-'.e(rand()).''; ?>wire:key="select-<?php echo e(rand()); ?>">
                                        <select class="form-control" x-data x-ref="input" x-init="$($refs.input).selectize({
                                            dropdownParent: 'body',
                                            allowClear: true,
                                            onChange: function(e) {
                                                window.Livewire.find('<?php echo e($_instance->getId()); ?>').set('details.<?php echo e($key_detail); ?>.product_id', e ? e : null);
                                            }
                                        });"
                                            wire:model.lazy="details.<?php echo e($key_detail); ?>.product_id" id="product_id"
                                            disabled>
                                            <option value="">-- Pilih Produk --</option>
                                            <?php if (ExtendBlade::isRenderingLivewireComponent()) { ?><!--[if BLOCK]><![endif]--><?php SupportCompiledWireKeys::openLoop(); ?><?php } ?><?php $__currentLoopData = $products;
                                    $__env->addLoop($__currentLoopData);
                                    foreach ($__currentLoopData as $key_product => $product) {
                                        $__env->incrementLoopIndices();
                                        $loop = $__env->getLastLoop(); ?><?php if (ExtendBlade::isRenderingLivewireComponent()) { ?><?php SupportCompiledWireKeys::startLoopIteration(); ?><?php } ?>
                                                <option value="<?php echo e($key_product); ?>"><?php echo e($product); ?></option>
                                            <?php if (ExtendBlade::isRenderingLivewireComponent()) { ?><?php SupportCompiledWireKeys::endLoop(); ?><?php } ?><?php } $__env->popLoop();
                                    $loop = $__env->getLastLoop(); ?><?php if (ExtendBlade::isRenderingLivewireComponent()) { ?><!--[if ENDBLOCK]><![endif]--><?php SupportCompiledWireKeys::closeLoop(); ?><?php } ?>
                                        </select>
                                    </div>
                                    <?php if (ExtendBlade::isRenderingLivewireComponent()) { ?><!--[if BLOCK]><![endif]--><?php } ?><?php $__errorArgs = ['details.'.$key_detail.'.product_id'];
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
                                <?php } else { ?>
                                    <div <?php SupportCompiledWireKeys::$currentLoop['key'] = 'select-'.e(rand()).''; ?><?php SupportCompiledWireKeys::$currentLoop['key'] = 'select-'.e(rand()).''; ?><?php SupportCompiledWireKeys::$currentLoop['key'] = 'select-'.e(rand()).''; ?><?php SupportCompiledWireKeys::$currentLoop['key'] = 'select-'.e(rand()).''; ?>wire:key="select-<?php echo e(rand()); ?>">
                                        <select class="form-control" x-data x-ref="input" x-init="$($refs.input).selectize({
                                            dropdownParent: 'body',
                                            allowClear: true,
                                            plugins: ['clear_button'],
                                            onChange: function(e) {
                                                window.Livewire.find('<?php echo e($_instance->getId()); ?>').set('details.<?php echo e($key_detail); ?>.product_id', e ? e : null);
                                            }
                                        });"
                                            wire:model.lazy="details.<?php echo e($key_detail); ?>.product_id" id="product_id">
                                            <option value="">-- Pilih Produk --</option>
                                            <?php if (ExtendBlade::isRenderingLivewireComponent()) { ?><!--[if BLOCK]><![endif]--><?php SupportCompiledWireKeys::openLoop(); ?><?php } ?><?php $__currentLoopData = $products;
                                    $__env->addLoop($__currentLoopData);
                                    foreach ($__currentLoopData as $key_product => $product) {
                                        $__env->incrementLoopIndices();
                                        $loop = $__env->getLastLoop(); ?><?php if (ExtendBlade::isRenderingLivewireComponent()) { ?><?php SupportCompiledWireKeys::startLoopIteration(); ?><?php } ?>
                                                <option value="<?php echo e($key_product); ?>"><?php echo e($product); ?></option>
                                            <?php if (ExtendBlade::isRenderingLivewireComponent()) { ?><?php SupportCompiledWireKeys::endLoop(); ?><?php } ?><?php } $__env->popLoop();
                                    $loop = $__env->getLastLoop(); ?><?php if (ExtendBlade::isRenderingLivewireComponent()) { ?><!--[if ENDBLOCK]><![endif]--><?php SupportCompiledWireKeys::closeLoop(); ?><?php } ?>
                                        </select>
                                    </div>
                                    <?php if (ExtendBlade::isRenderingLivewireComponent()) { ?><!--[if BLOCK]><![endif]--><?php } ?><?php $__errorArgs = ['details.'.$key_detail.'.product_id'];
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
                                <?php } ?><?php if (ExtendBlade::isRenderingLivewireComponent()) { ?><!--[if ENDBLOCK]><![endif]--><?php } ?>
                            </td>
                            <td>
                                <input type="number" class="form-control" disabled
                                    value="<?php echo e($detail['quantity_system'] ?? 0); ?>"
                                    id="quantity_system_<?php echo e($key_detail); ?>" placeholder="Masukkan Quantity Sistem">
                                <?php if (ExtendBlade::isRenderingLivewireComponent()) { ?><!--[if BLOCK]><![endif]--><?php } ?><?php $__errorArgs = ['details.'.$key_detail.'.quantity_system'];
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
                            </td>
                            <td>
                                <input type="number" class="form-control"
                                    wire:model.live='details.<?php echo e($key_detail); ?>.quantity'
                                    id="quantity_<?php echo e($key_detail); ?>" placeholder="Masukkan Quantity"
                                    autocomplete="false" <?php echo e($data_id ? 'disabled' : ''); ?>>
                                <?php if (ExtendBlade::isRenderingLivewireComponent()) { ?><!--[if BLOCK]><![endif]--><?php } ?><?php $__errorArgs = ['details.'.$key_detail.'.quantity'];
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
                            </td>
                            <?php if (ExtendBlade::isRenderingLivewireComponent()) { ?><!--[if BLOCK]><![endif]--><?php } ?><?php if (! $data_id) { ?>
                                <td class="center">
                                    <button wire:click="confirmDelet(<?php echo e($key_detail); ?>)"
                                        class="btn btn-danger btn-sm">
                                        <i class="fa-solid fa-trash"></i>
                                    </button>
                                </td>
                            <?php } ?><?php if (ExtendBlade::isRenderingLivewireComponent()) { ?><!--[if ENDBLOCK]><![endif]--><?php } ?>
                        </tr>
                    <?php if (ExtendBlade::isRenderingLivewireComponent()) { ?><?php SupportCompiledWireKeys::endLoop(); ?><?php } ?><?php } $__env->popLoop();
            $loop = $__env->getLastLoop();
            if ($__empty_5) { ?><?php if (ExtendBlade::isRenderingLivewireComponent()) { ?><?php SupportCompiledWireKeys::closeLoop(); ?><?php } ?>
                        <tr>
                            <td colspan="5" class="text-center text-gray-500">Tidak ada data mutasi stok.</td>
                        </tr>
                    <?php } ?><?php if (ExtendBlade::isRenderingLivewireComponent()) { ?><!--[if ENDBLOCK]><![endif]--><?php } ?>
                </tbody>
            </table>
        </div>
    </div>
</div><?php /**PATH /var/www/html/mediction/ravedental.mediction.id/resources/views/livewire/admin/logistic/stock-mutation/detail/admin-logistic-stock-mutation-detail-index.blade.php ENDPATH**/ ?>