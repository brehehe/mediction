<?php

use Illuminate\View\AnonymousComponent;
use Illuminate\View\ComponentAttributeBag;
use Illuminate\View\ComponentSlot;
use Livewire\Blaze\Runtime\BlazeAttributeBag;

if (! function_exists('_4dc30c7b4e823e570b348fdb3f15733d')) {
    function _4dc30c7b4e823e570b348fdb3f15733d($__blaze, $__data = [], $__slots = [], $__bound = [], $__keys = [], $__this = null)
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
            'variant' => 'default',
        ];
        $variant ??= $attributes['variant'] ?? $__defaults['variant'];
        unset($attributes['variant']);
        unset($__defaults);
        ?>

<?php $__blaze->ensureRequired('/var/www/html/mediction/ravedental.mediction.id/vendor/livewire/flux/src/../stubs/resources/views/flux/with-field.blade.php', $__blaze->compiledPath.'/d42d4d59881e08891031b9211d3362b4.php'); ?>
<?php if (isset($__slotsd42d4d59881e08891031b9211d3362b4)) {
    $__slotsStackd42d4d59881e08891031b9211d3362b4[] = $__slotsd42d4d59881e08891031b9211d3362b4;
} ?>
<?php if (isset($__attrsd42d4d59881e08891031b9211d3362b4)) {
    $__attrsStackd42d4d59881e08891031b9211d3362b4[] = $__attrsd42d4d59881e08891031b9211d3362b4;
} ?>
<?php $__attrsd42d4d59881e08891031b9211d3362b4 = ['attributes' => $attributes]; ?>
<?php $__slotsd42d4d59881e08891031b9211d3362b4 = []; ?>
<?php $__blaze->pushData($__attrsd42d4d59881e08891031b9211d3362b4); ?>
<?php ob_start(); ?>
    <?php $__resolved = $__blaze->resolve('flux::'.'select.variants.'.$variant); ?>
<?php $__blaze->pushData($attributes->all()); ?>
<?php if ($__resolved !== false) { ?>
<?php if (isset($__slots69582dab5bc3a9ae88ecab505c992993)) {
        $__slotsStack69582dab5bc3a9ae88ecab505c992993[] = $__slots69582dab5bc3a9ae88ecab505c992993;
    } ?>
<?php $__slots69582dab5bc3a9ae88ecab505c992993 = []; ?>
<?php ob_start(); ?><?php echo e($slot); ?><?php $__slots69582dab5bc3a9ae88ecab505c992993['slot'] = new ComponentSlot(trim(ob_get_clean()), []); ?>
<?php $__slots69582dab5bc3a9ae88ecab505c992993 = array_merge($__blaze->mergedComponentSlots(), $__slots69582dab5bc3a9ae88ecab505c992993); ?>
<?php ('_'.$__resolved)($__blaze, $attributes->all(), $__slots69582dab5bc3a9ae88ecab505c992993, [], [], $__this ?? (isset($this) ? $this : null)); ?>
<?php if (! empty($__slotsStack69582dab5bc3a9ae88ecab505c992993)) {
        $__slots69582dab5bc3a9ae88ecab505c992993 = array_pop($__slotsStack69582dab5bc3a9ae88ecab505c992993);
    } ?>
<?php } else { ?>
<?php if (! Flux::componentExists($name = 'select.variants.'.$variant)) {
        throw new Exception("Flux component [{$name}] does not exist.");
    } ?><?php if (isset($component)) {
        $__componentOriginal08070e8b41d4df2d7ae8c552da62ae57 = $component;
    } ?>
<?php if (isset($attributes)) {
        $__attributesOriginal08070e8b41d4df2d7ae8c552da62ae57 = $attributes;
    } ?>
<?php $component = AnonymousComponent::resolve([
        'view' => (app()->version() >= 12 ? hash('xxh128', 'flux') : md5('flux')).'::'.'select.variants.'.$variant,
        'data' => $__env->getCurrentComponentData(),
    ] + (isset($attributes) && $attributes instanceof ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('flux::'.'select.variants.'.$variant); ?>
<?php if ($component->shouldRender()) { ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php $component->withAttributes($attributes->getAttributes()); ?><?php echo e($slot); ?> <?php echo $__env->renderComponent(); ?>
<?php } ?>
<?php if (isset($__attributesOriginal08070e8b41d4df2d7ae8c552da62ae57)) { ?>
<?php $attributes = $__attributesOriginal08070e8b41d4df2d7ae8c552da62ae57; ?>
<?php unset($__attributesOriginal08070e8b41d4df2d7ae8c552da62ae57); ?>
<?php } ?>
<?php if (isset($__componentOriginal08070e8b41d4df2d7ae8c552da62ae57)) { ?>
<?php $component = $__componentOriginal08070e8b41d4df2d7ae8c552da62ae57; ?>
<?php unset($__componentOriginal08070e8b41d4df2d7ae8c552da62ae57); ?>
<?php } ?>
<?php } ?>
<?php $__blaze->popData(); ?>
<?php unset($__resolved) ?>
<?php $__slotsd42d4d59881e08891031b9211d3362b4['slot'] = new ComponentSlot(trim(ob_get_clean()), []); ?>
<?php $__blaze->pushSlots($__slotsd42d4d59881e08891031b9211d3362b4); ?>
<?php _d42d4d59881e08891031b9211d3362b4($__blaze, $__attrsd42d4d59881e08891031b9211d3362b4, $__slotsd42d4d59881e08891031b9211d3362b4, ['attributes'], [], $__this ?? (isset($this) ? $this : null)); ?>
<?php if (! empty($__slotsStackd42d4d59881e08891031b9211d3362b4)) {
        $__slotsd42d4d59881e08891031b9211d3362b4 = array_pop($__slotsStackd42d4d59881e08891031b9211d3362b4);
    } ?>
<?php if (! empty($__attrsStackd42d4d59881e08891031b9211d3362b4)) {
        $__attrsd42d4d59881e08891031b9211d3362b4 = array_pop($__attrsStackd42d4d59881e08891031b9211d3362b4);
    } ?>
<?php $__blaze->popData(); ?>
<?php
        echo ltrim(ob_get_clean());
    }
} ?><?php /**PATH /var/www/html/mediction/ravedental.mediction.id/vendor/livewire/flux/stubs/resources/views/flux/select/index.blade.php ENDPATH**/ ?>