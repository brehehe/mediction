<?php

use Illuminate\View\AnonymousComponent;
use Illuminate\View\ComponentAttributeBag;
use Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys;
use Livewire\Mechanisms\ExtendBlade\ExtendBlade;
use TallStackUi\Facades\TallStackUi;

    $name = TallStackUi::prefix()->remove($data['componentName']);
$attributes = collect($data['attributes'])->filter(fn (mixed $value, string $key) => ! is_array($value));
$ignores = ['slot', 'trigger', 'content', 'componentName'];

// Although we can use a single filter here, it was
// preferable to do it this way to increase readability.
$properties = collect($data)
    ->filter(fn (mixed $value, string $key) => ! is_array($value))
    ->filter(fn (mixed $value, string $key) => ! is_callable($value))
    ->filter(fn (mixed $value, string $key) => ! in_array($key, $ignores));
?>

<div>
    <span class="py flex justify-center rounded-lg bg-red-500 px-1">
        <?php echo e($name); ?>

    </span>
    <ul class="mt-2">
        <?php if (ExtendBlade::isRenderingLivewireComponent()) { ?><!--[if BLOCK]><![endif]--><?php SupportCompiledWireKeys::openLoop(); ?><?php } ?><?php $__empty_5 = true;
$__currentLoopData = $properties;
$__env->addLoop($__currentLoopData);
foreach ($__currentLoopData as $key => $value) {
    $__env->incrementLoopIndices();
    $loop = $__env->getLastLoop();
    $__empty_5 = false; ?><?php if (ExtendBlade::isRenderingLivewireComponent()) { ?><?php SupportCompiledWireKeys::startLoopIteration(); ?><?php } ?>
            <li><?php echo e($key); ?>: <span class="text-red-500"><?php echo e($value); ?></span></li>
            <?php if (ExtendBlade::isRenderingLivewireComponent()) { ?><!--[if BLOCK]><![endif]--><?php } ?><?php if ($loop->last && $data['slot']->isNotEmpty()) { ?>
                <li class="inline-flex gap-x-1">slot mode: <?php if (isset($component)) {
                    $__componentOriginal5357217c47dc73537f927f5fc29a6392 = $component;
                } ?>
<?php if (isset($attributes)) {
                    $__attributesOriginal5357217c47dc73537f927f5fc29a6392 = $attributes;
                } ?>
<?php $component = AnonymousComponent::resolve(['view' => 'tallstack-ui::components.icon.generic.check', 'data' => ['class' => 'w-4 h-4 text-green-500']] + (isset($attributes) && $attributes instanceof ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('tallstack-ui::icon.generic.check'); ?>
<?php if ($component->shouldRender()) { ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof ComponentAttributeBag) { ?>
<?php $attributes = $attributes->except(AnonymousComponent::ignoredParameterNames()); ?>
<?php } ?>
<?php $component->withAttributes(['class' => 'w-4 h-4 text-green-500']); ?>
<?php SupportCompiledWireKeys::processComponentKey($component); ?>

<?php echo $__env->renderComponent(); ?>
<?php } ?>
<?php if (isset($__attributesOriginal5357217c47dc73537f927f5fc29a6392)) { ?>
<?php $attributes = $__attributesOriginal5357217c47dc73537f927f5fc29a6392; ?>
<?php unset($__attributesOriginal5357217c47dc73537f927f5fc29a6392); ?>
<?php } ?>
<?php if (isset($__componentOriginal5357217c47dc73537f927f5fc29a6392)) { ?>
<?php $component = $__componentOriginal5357217c47dc73537f927f5fc29a6392; ?>
<?php unset($__componentOriginal5357217c47dc73537f927f5fc29a6392); ?>
<?php } ?></li>
            <?php } ?><?php if (ExtendBlade::isRenderingLivewireComponent()) { ?><!--[if ENDBLOCK]><![endif]--><?php } ?>
        <?php if (ExtendBlade::isRenderingLivewireComponent()) { ?><?php SupportCompiledWireKeys::endLoop(); ?><?php } ?><?php } $__env->popLoop();
$loop = $__env->getLastLoop();
if ($__empty_5) { ?><?php if (ExtendBlade::isRenderingLivewireComponent()) { ?><?php SupportCompiledWireKeys::closeLoop(); ?><?php } ?>
            <span class="text-white">No attributes</span>
        <?php } ?><?php if (ExtendBlade::isRenderingLivewireComponent()) { ?><!--[if ENDBLOCK]><![endif]--><?php } ?>
    </ul>
    <?php if (ExtendBlade::isRenderingLivewireComponent()) { ?><!--[if BLOCK]><![endif]--><?php } ?><?php if ($attributes->isNotEmpty()) { ?>
        <span class="mt-1 py flex justify-center text-red-500 px-1">
            Attributes
        </span>
        <ul class="mt-0.5">
            <?php if (ExtendBlade::isRenderingLivewireComponent()) { ?><!--[if BLOCK]><![endif]--><?php SupportCompiledWireKeys::openLoop(); ?><?php } ?><?php $__currentLoopData = $attributes;
        $__env->addLoop($__currentLoopData);
        foreach ($__currentLoopData as $key => $value) {
            $__env->incrementLoopIndices();
            $loop = $__env->getLastLoop(); ?><?php if (ExtendBlade::isRenderingLivewireComponent()) { ?><?php SupportCompiledWireKeys::startLoopIteration(); ?><?php } ?>
                <li><?php echo e($key); ?>: <span class="text-red-500"><?php echo e($value); ?></span></li>
            <?php if (ExtendBlade::isRenderingLivewireComponent()) { ?><?php SupportCompiledWireKeys::endLoop(); ?><?php } ?><?php } $__env->popLoop();
        $loop = $__env->getLastLoop(); ?><?php if (ExtendBlade::isRenderingLivewireComponent()) { ?><!--[if ENDBLOCK]><![endif]--><?php SupportCompiledWireKeys::closeLoop(); ?><?php } ?>
        </ul>
    <?php } ?><?php if (ExtendBlade::isRenderingLivewireComponent()) { ?><!--[if ENDBLOCK]><![endif]--><?php } ?>
</div>
<?php /**PATH /var/www/html/mediction/ravedental.mediction.id/vendor/tallstackui/tallstackui/src/resources/views/components/debug/attributes.blade.php ENDPATH**/ ?>