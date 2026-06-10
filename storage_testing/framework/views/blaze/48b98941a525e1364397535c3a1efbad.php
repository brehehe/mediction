<?php

use Illuminate\View\AnonymousComponent;
use Illuminate\View\ComponentAttributeBag;
use Illuminate\View\ComponentSlot;
use Livewire\Blaze\Runtime\BlazeAttributeBag;

if (! function_exists('__48b98941a525e1364397535c3a1efbad')) {
    function __48b98941a525e1364397535c3a1efbad($__blaze, $__data = [], $__slots = [], $__bound = [], $__keys = [], $__this = null)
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

<?php $__blaze->ensureRequired('/var/www/html/mediction/otto.mediction.id/vendor/livewire/flux/src/../stubs/resources/views/flux/with-field.blade.php', $__blaze->compiledPath.'/d203fad86a0d9021d6bf0403981b558b.php'); ?>
<?php if (isset($__slotsd203fad86a0d9021d6bf0403981b558b)) {
    $__slotsStackd203fad86a0d9021d6bf0403981b558b[] = $__slotsd203fad86a0d9021d6bf0403981b558b;
} ?>
<?php if (isset($__attrsd203fad86a0d9021d6bf0403981b558b)) {
    $__attrsStackd203fad86a0d9021d6bf0403981b558b[] = $__attrsd203fad86a0d9021d6bf0403981b558b;
} ?>
<?php $__attrsd203fad86a0d9021d6bf0403981b558b = ['attributes' => $attributes]; ?>
<?php $__slotsd203fad86a0d9021d6bf0403981b558b = []; ?>
<?php $__blaze->pushData($__attrsd203fad86a0d9021d6bf0403981b558b); ?>
<?php ob_start(); ?>
    <?php $__resolved = $__blaze->resolve('flux::'.'select.variants.'.$variant); ?>
<?php $__blaze->pushData($attributes->all()); ?>
<?php if ($__resolved !== false) { ?>
<?php if (isset($__slots69582dab5bc3a9ae88ecab505c992993)) {
        $__slotsStack69582dab5bc3a9ae88ecab505c992993[] = $__slots69582dab5bc3a9ae88ecab505c992993;
    } ?>
<?php $__slots69582dab5bc3a9ae88ecab505c992993 = []; ?>
<?php ob_start(); ?><?php echo e($slot); ?><?php $__slots69582dab5bc3a9ae88ecab505c992993['slot'] = new ComponentSlot($__blaze->processPassthroughContent('trim', trim(ob_get_clean())), []); ?>
<?php $__slots69582dab5bc3a9ae88ecab505c992993 = array_merge($__blaze->mergedComponentSlots(), $__slots69582dab5bc3a9ae88ecab505c992993); ?>
<?php ('__'.$__resolved)($__blaze, $attributes->all(), $__slots69582dab5bc3a9ae88ecab505c992993, [], [], $__this ?? (isset($this) ? $this : null)); ?>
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
<?php $__slotsd203fad86a0d9021d6bf0403981b558b['slot'] = new ComponentSlot($__blaze->processPassthroughContent('trim', trim(ob_get_clean())), []); ?>
<?php $__blaze->pushSlots($__slotsd203fad86a0d9021d6bf0403981b558b); ?>
<?php __d203fad86a0d9021d6bf0403981b558b($__blaze, $__attrsd203fad86a0d9021d6bf0403981b558b, $__slotsd203fad86a0d9021d6bf0403981b558b, ['attributes'], [], $__this ?? (isset($this) ? $this : null)); ?>
<?php if (! empty($__slotsStackd203fad86a0d9021d6bf0403981b558b)) {
        $__slotsd203fad86a0d9021d6bf0403981b558b = array_pop($__slotsStackd203fad86a0d9021d6bf0403981b558b);
    } ?>
<?php if (! empty($__attrsStackd203fad86a0d9021d6bf0403981b558b)) {
        $__attrsd203fad86a0d9021d6bf0403981b558b = array_pop($__attrsStackd203fad86a0d9021d6bf0403981b558b);
    } ?>
<?php $__blaze->popData(); ?>
<?php
        echo $__blaze->processPassthroughContent('ltrim', ltrim(ob_get_clean()));
}
} ?><?php /**PATH /var/www/html/mediction/otto.mediction.id/vendor/livewire/flux/src/../stubs/resources/views/flux/select/index.blade.php ENDPATH**/ ?>