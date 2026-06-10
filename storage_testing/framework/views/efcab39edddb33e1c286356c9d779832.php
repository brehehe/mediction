<?php

use Illuminate\View\ComponentAttributeBag;
use Illuminate\View\ComponentSlot;
use Livewire\Blaze\Runtime\BlazeAttributeBag;

if (! function_exists('_efcab39edddb33e1c286356c9d779832')) {
    function _efcab39edddb33e1c286356c9d779832($__blaze, $__data = [], $__slots = [], $__bound = [], $__keys = [], $__this = null)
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
            'variant' => null,
            'size' => null,
            'name' => null,
        ];
        $variant ??= $attributes['variant'] ?? $__defaults['variant'];
        unset($attributes['variant']);
        $size ??= $attributes['size'] ?? $__defaults['size'];
        unset($attributes['size']);
        $name ??= $attributes['name'] ?? $__defaults['name'];
        unset($attributes['name']);
        unset($__defaults);
        ?>

<?php
        // We only want to show the name attribute on the checkbox if it has been set
        // manually, but not if it has been set from the wire:model attribute...
        $showName = isset($name);

        if (! isset($name)) {
            $name = $attributes->whereStartsWith('wire:model')->first();
        }

        $classes = Flux::classes()
            ->add('flex flex-wrap gap-2');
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
    <ui-checkbox-group <?php echo e($attributes->class($classes)); ?> <?php if ($showName) { ?> name="<?php echo e($name); ?>" <?php } ?> data-flux-checkbox-group-buttons>
        <?php echo e($slot); ?>

    </ui-checkbox-group>
<?php $__slotsd203fad86a0d9021d6bf0403981b558b['slot'] = new ComponentSlot(trim(ob_get_clean()), []); ?>
<?php $__blaze->pushSlots($__slotsd203fad86a0d9021d6bf0403981b558b); ?>
<?php _d203fad86a0d9021d6bf0403981b558b($__blaze, $__attrsd203fad86a0d9021d6bf0403981b558b, $__slotsd203fad86a0d9021d6bf0403981b558b, ['attributes'], [], $__this ?? (isset($this) ? $this : null)); ?>
<?php if (! empty($__slotsStackd203fad86a0d9021d6bf0403981b558b)) {
    $__slotsd203fad86a0d9021d6bf0403981b558b = array_pop($__slotsStackd203fad86a0d9021d6bf0403981b558b);
} ?>
<?php if (! empty($__attrsStackd203fad86a0d9021d6bf0403981b558b)) {
    $__attrsd203fad86a0d9021d6bf0403981b558b = array_pop($__attrsStackd203fad86a0d9021d6bf0403981b558b);
} ?>
<?php $__blaze->popData(); ?>
<?php
        echo ltrim(ob_get_clean());
}
} ?><?php /**PATH /var/www/html/mediction/otto.mediction.id/vendor/livewire/flux/stubs/resources/views/flux/checkbox/group/variants/buttons.blade.php ENDPATH**/ ?>