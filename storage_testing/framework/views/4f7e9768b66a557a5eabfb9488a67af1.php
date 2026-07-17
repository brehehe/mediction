<?php
use Illuminate\View\ComponentAttributeBag;
use Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys;
use Livewire\Mechanisms\ExtendBlade\ExtendBlade;

$attributes ??= new ComponentAttributeBag;

$__newAttributes = [];
$__propNames = ComponentAttributeBag::extractPropNames(([
    'promotionInfo' => [],
    'variant' => 'default', // default, compact, detailed
]));

foreach ($attributes->all() as $__key => $__value) {
    if (in_array($__key, $__propNames)) {
        $$__key = $$__key ?? $__value;
    } else {
        $__newAttributes[$__key] = $__value;
    }
}

$attributes = new ComponentAttributeBag($__newAttributes);

unset($__propNames);
unset($__newAttributes);

foreach (array_filter(([
    'promotionInfo' => [],
    'variant' => 'default', // default, compact, detailed
]), 'is_string', ARRAY_FILTER_USE_KEY) as $__key => $__value) {
    $$__key = $$__key ?? $__value;
}

$__defined_vars = get_defined_vars();

foreach ($attributes->all() as $__key => $__value) {
    if (array_key_exists($__key, $__defined_vars)) {
        unset($$__key);
    }
}

unset($__defined_vars, $__key, $__value); ?>

<?php if (ExtendBlade::isRenderingLivewireComponent()) { ?><!--[if BLOCK]><![endif]--><?php } ?><?php if (! empty($promotionInfo)) { ?>
    <div class="buy-x-get-y-info <?php echo e($variant === 'compact' ? 'text-xs' : 'text-sm'); ?>">
        <?php if (ExtendBlade::isRenderingLivewireComponent()) { ?><!--[if BLOCK]><![endif]--><?php } ?><?php if ($variant === 'compact') { ?>
            
            <?php if (ExtendBlade::isRenderingLivewireComponent()) { ?><!--[if BLOCK]><![endif]--><?php SupportCompiledWireKeys::openLoop(); ?><?php } ?><?php $__currentLoopData = $promotionInfo;
            $__env->addLoop($__currentLoopData);
            foreach ($__currentLoopData as $info) {
                $__env->incrementLoopIndices();
                $loop = $__env->getLastLoop(); ?><?php if (ExtendBlade::isRenderingLivewireComponent()) { ?><?php SupportCompiledWireKeys::startLoopIteration(); ?><?php } ?>
                <div class="bg-green-50 text-green-700 px-2 py-1 rounded text-xs mb-1">
                    <i class="fas fa-gift mr-1"></i>
                    <?php echo e($info['get_product_name']); ?> (<?php echo e($info['free_quantity']); ?>x) GRATIS
                </div>
            <?php if (ExtendBlade::isRenderingLivewireComponent()) { ?><?php SupportCompiledWireKeys::endLoop(); ?><?php } ?><?php } $__env->popLoop();
            $loop = $__env->getLastLoop(); ?><?php if (ExtendBlade::isRenderingLivewireComponent()) { ?><!--[if ENDBLOCK]><![endif]--><?php SupportCompiledWireKeys::closeLoop(); ?><?php } ?>
        <?php } elseif ($variant === 'detailed') { ?>
            
            <div class="space-y-2">
                <?php if (ExtendBlade::isRenderingLivewireComponent()) { ?><!--[if BLOCK]><![endif]--><?php SupportCompiledWireKeys::openLoop(); ?><?php } ?><?php $__currentLoopData = $promotionInfo;
            $__env->addLoop($__currentLoopData);
            foreach ($__currentLoopData as $info) {
                $__env->incrementLoopIndices();
                $loop = $__env->getLastLoop(); ?><?php if (ExtendBlade::isRenderingLivewireComponent()) { ?><?php SupportCompiledWireKeys::startLoopIteration(); ?><?php } ?>
                    <div class="bg-gradient-to-r from-green-50 to-emerald-50 border border-green-200 rounded-lg p-3">
                        <div class="flex items-start justify-between">
                            <div class="flex items-center space-x-2">
                                <div class="bg-green-500 text-white rounded-full p-1">
                                    <i class="fas fa-gift text-xs"></i>
                                </div>
                                <div>
                                    <div class="font-medium text-green-800"><?php echo e($info['promotion_text']); ?></div>
                                    <div class="text-green-600 text-sm">
                                        Beli: <?php echo e($info['buy_product_name']); ?> →
                                        Gratis: <?php echo e($info['get_product_name']); ?> (<?php echo e($info['free_quantity']); ?>x)
                                    </div>
                                </div>
                            </div>
                            <div class="text-right">
                                <div class="text-green-700 font-medium">
                                    Hemat Rp <?php echo e(number_format($info['savings'], 0, ',', '.')); ?>

                                </div>
                                <div class="text-green-600 text-xs">
                                    dari Rp <?php echo e(number_format($info['original_price'], 0, ',', '.')); ?>/item
                                </div>
                            </div>
                        </div>
                    </div>
                <?php if (ExtendBlade::isRenderingLivewireComponent()) { ?><?php SupportCompiledWireKeys::endLoop(); ?><?php } ?><?php } $__env->popLoop();
            $loop = $__env->getLastLoop(); ?><?php if (ExtendBlade::isRenderingLivewireComponent()) { ?><!--[if ENDBLOCK]><![endif]--><?php SupportCompiledWireKeys::closeLoop(); ?><?php } ?>

                <div class="bg-green-100 border border-green-300 rounded-lg p-2 mt-2">
                    <div class="flex items-center justify-between text-green-800">
                        <span class="font-medium">
                            <i class="fas fa-calculator mr-1"></i>
                            Total Hemat:
                        </span>
                        <span class="font-bold text-lg">
                            Rp <?php echo e(number_format(collect($promotionInfo)->sum('savings'), 0, ',', '.')); ?>

                        </span>
                    </div>
                </div>
            </div>
        <?php } else { ?>
            
            <div class="space-y-2">
                <?php if (ExtendBlade::isRenderingLivewireComponent()) { ?><!--[if BLOCK]><![endif]--><?php SupportCompiledWireKeys::openLoop(); ?><?php } ?><?php $__currentLoopData = $promotionInfo;
            $__env->addLoop($__currentLoopData);
            foreach ($__currentLoopData as $info) {
                $__env->incrementLoopIndices();
                $loop = $__env->getLastLoop(); ?><?php if (ExtendBlade::isRenderingLivewireComponent()) { ?><?php SupportCompiledWireKeys::startLoopIteration(); ?><?php } ?>
                    <div class="bg-green-50 border border-green-200 rounded-lg p-2">
                        <div class="flex items-center justify-between">
                            <div class="flex items-center space-x-2">
                                <i class="fas fa-gift text-green-500"></i>
                                <span class="text-green-700">
                                    <?php echo e($info['get_product_name']); ?> (<?php echo e($info['free_quantity']); ?>x) - GRATIS
                                </span>
                            </div>
                            <span class="text-green-600 text-sm">
                                Hemat Rp <?php echo e(number_format($info['savings'], 0, ',', '.')); ?>

                            </span>
                        </div>
                        <?php if (ExtendBlade::isRenderingLivewireComponent()) { ?><!--[if BLOCK]><![endif]--><?php } ?><?php if ($info['promotion_text']) { ?>
                            <div class="text-green-600 text-xs mt-1">
                                <?php echo e($info['promotion_text']); ?>

                            </div>
                        <?php } ?><?php if (ExtendBlade::isRenderingLivewireComponent()) { ?><!--[if ENDBLOCK]><![endif]--><?php } ?>
                    </div>
                <?php if (ExtendBlade::isRenderingLivewireComponent()) { ?><?php SupportCompiledWireKeys::endLoop(); ?><?php } ?><?php } $__env->popLoop();
            $loop = $__env->getLastLoop(); ?><?php if (ExtendBlade::isRenderingLivewireComponent()) { ?><!--[if ENDBLOCK]><![endif]--><?php SupportCompiledWireKeys::closeLoop(); ?><?php } ?>
            </div>
        <?php } ?><?php if (ExtendBlade::isRenderingLivewireComponent()) { ?><!--[if ENDBLOCK]><![endif]--><?php } ?>
    </div>
<?php } ?><?php if (ExtendBlade::isRenderingLivewireComponent()) { ?><!--[if ENDBLOCK]><![endif]--><?php } ?>

<style>
    .buy-x-get-y-info .fas {
        font-size: inherit;
    }

    .buy-x-get-y-info .bg-gradient-to-r {
        background: linear-gradient(to right, #f0fdf4, #ecfdf5);
    }
</style>
<?php /**PATH /var/www/html/mediction/ravedental.mediction.id/resources/views/components/buy-x-get-y-info.blade.php ENDPATH**/ ?>