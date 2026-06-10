<?php

use Illuminate\View\AnonymousComponent;
use Illuminate\View\ComponentAttributeBag;
use Illuminate\View\ComponentSlot;
use Livewire\Blaze\Runtime\BlazeAttributeBag;

if (! function_exists('__170a48480342b5ebcd5f1f0cde3a4d58')) {
    function __170a48480342b5ebcd5f1f0cde3a4d58($__blaze, $__data = [], $__slots = [], $__bound = [], $__keys = [], $__this = null)
    {
        $__env = $__blaze->env;
        $__slots['slot'] ??= new ComponentSlot('');
        if (($__data['attributes'] ?? null) instanceof ComponentAttributeBag) {
            $__data = $__data + $__data['attributes']->all();
            unset($__data['attributes']);
        }
        extract($__slots, EXTR_SKIP);
        unset($__slots);
        extract($__data, EXTR_SKIP);
        $attributes = BlazeAttributeBag::make($__data, $__bound, $__keys);
        unset($__data, $__bound, $__keys);
        ob_start();
        ?>




<?php
        $__defaults = [
            'icon' => null,
            'name' => null,
        ];
        $icon ??= $attributes['icon'] ?? $__defaults['icon'];
        unset($attributes['icon']);
        $name ??= $attributes['name'] ?? $__defaults['name'];
        unset($attributes['name']);
        unset($__defaults);
        ?>

<?php
        $icon = $name ?? $icon;
        ?>

<?php $__resolved = $__blaze->resolve('flux::'.'icon.'.$icon); ?>
<?php $__blaze->pushData($attributes->all()); ?>
<?php if ($__resolved !== false) { ?>
<?php if (isset($__slotsa4ee29fd1f7dc8668566bb29201d64b5)) {
    $__slotsStacka4ee29fd1f7dc8668566bb29201d64b5[] = $__slotsa4ee29fd1f7dc8668566bb29201d64b5;
} ?>
<?php $__slotsa4ee29fd1f7dc8668566bb29201d64b5 = []; ?>
<?php ob_start(); ?><?php echo e($slot); ?><?php $__slotsa4ee29fd1f7dc8668566bb29201d64b5['slot'] = new ComponentSlot($__blaze->processPassthroughContent('trim', trim(ob_get_clean())), []); ?>
<?php $__slotsa4ee29fd1f7dc8668566bb29201d64b5 = array_merge($__blaze->mergedComponentSlots(), $__slotsa4ee29fd1f7dc8668566bb29201d64b5); ?>
<?php ('__'.$__resolved)($__blaze, $attributes->all(), $__slotsa4ee29fd1f7dc8668566bb29201d64b5, [], [], $__this ?? (isset($this) ? $this : null)); ?>
<?php if (! empty($__slotsStacka4ee29fd1f7dc8668566bb29201d64b5)) {
    $__slotsa4ee29fd1f7dc8668566bb29201d64b5 = array_pop($__slotsStacka4ee29fd1f7dc8668566bb29201d64b5);
} ?>
<?php } else { ?>
<?php if (! Flux::componentExists($name = 'icon.'.$icon)) {
    throw new Exception("Flux component [{$name}] does not exist.");
} ?><?php if (isset($component)) {
    $__componentOriginal99f5bdde02e072cb5fe2c95dd124b389 = $component;
} ?>
<?php if (isset($attributes)) {
    $__attributesOriginal99f5bdde02e072cb5fe2c95dd124b389 = $attributes;
} ?>
<?php $component = AnonymousComponent::resolve([
    'view' => (app()->version() >= 12 ? hash('xxh128', 'flux') : md5('flux')).'::'.'icon.'.$icon,
    'data' => $__env->getCurrentComponentData(),
] + (isset($attributes) && $attributes instanceof ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('flux::'.'icon.'.$icon); ?>
<?php if ($component->shouldRender()) { ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php $component->withAttributes($attributes->getAttributes()); ?><?php echo e($slot); ?> <?php echo $__env->renderComponent(); ?>
<?php } ?>
<?php if (isset($__attributesOriginal99f5bdde02e072cb5fe2c95dd124b389)) { ?>
<?php $attributes = $__attributesOriginal99f5bdde02e072cb5fe2c95dd124b389; ?>
<?php unset($__attributesOriginal99f5bdde02e072cb5fe2c95dd124b389); ?>
<?php } ?>
<?php if (isset($__componentOriginal99f5bdde02e072cb5fe2c95dd124b389)) { ?>
<?php $component = $__componentOriginal99f5bdde02e072cb5fe2c95dd124b389; ?>
<?php unset($__componentOriginal99f5bdde02e072cb5fe2c95dd124b389); ?>
<?php } ?>
<?php } ?>
<?php $__blaze->popData(); ?>
<?php unset($__resolved) ?>
<?php
        echo $__blaze->processPassthroughContent('ltrim', ltrim(ob_get_clean()));
}
} ?><?php /**PATH /var/www/html/mediction/otto.mediction.id/vendor/livewire/flux/src/../stubs/resources/views/flux/icon/index.blade.php ENDPATH**/ ?>