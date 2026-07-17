<?php

use Illuminate\View\ComponentAttributeBag;
use Illuminate\View\ComponentSlot;
use Livewire\Blaze\Runtime\BlazeAttributeBag;

if (! function_exists('_5e9569f12f95edc971715ebfc6541b9b')) {
    function _5e9569f12f95edc971715ebfc6541b9b($__blaze, $__data = [], $__slots = [], $__bound = [], $__keys = [], $__this = null)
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
            'name' => $attributes->whereStartsWith('wire:model')->first(),
        ];
        $name ??= $attributes['name'] ?? $__defaults['name'];
        unset($attributes['name']);
        unset($__defaults);
        ?>

<?php
        $classes = Flux::classes()
            ->add('w-full flex')
            ->add('*:data-flux-input:grow')
            ->add([
                // With the external borders, let's always make sure the first and last children have outside borders.
                // For internal borders, we will ensure that all left borders are removed, but the right borders remain.
                // But when there is a input groupsuffix, then there should be no right internal border.
                // That way we shouldn't ever have a double border...

                // All inputs borders...
                '[&>[data-flux-input]:last-child:not(:first-child)>[data-flux-group-target]:not([data-invalid])]:border-s-0',
                '[&>[data-flux-input]:not(:first-child):not(:last-child)>[data-flux-group-target]:not([data-invalid])]:border-s-0',
                '[&>[data-flux-input]:has(+[data-flux-input-group-suffix])>[data-flux-group-target]:not([data-invalid])]:border-e-0',

                // Selects and date pickers borders...
                '[&>*:last-child:not(:first-child)>[data-flux-group-target]:not([data-invalid])]:border-s-0',
                '[&>*:not(:first-child):not(:last-child)>[data-flux-group-target]:not([data-invalid])]:border-s-0',
                '[&>*:has(+[data-flux-input-group-suffix])>[data-flux-group-target]:not([data-invalid])]:border-e-0',

                // Buttons borders...
                '[&>[data-flux-group-target]:last-child:not(:first-child)]:border-s-0',
                '[&>[data-flux-group-target]:not(:first-child):not(:last-child)]:border-s-0',
                '[&>[data-flux-group-target]:has(+[data-flux-input-group-suffix])]:border-e-0',

                // "Weld" the borders of inputs together by overriding their border radiuses...
                '[&>[data-flux-group-target]:not(:first-child):not(:last-child)]:rounded-none',
                '[&>[data-flux-group-target]:first-child:not(:last-child)]:rounded-e-none',
                '[&>[data-flux-group-target]:last-child:not(:first-child)]:rounded-s-none',

                // "Weld" borders for sub-children of group targets (button element inside ui-select element, etc.)...
                '[&>*:not(:first-child):not(:last-child):not(:only-child)>[data-flux-group-target]]:rounded-none',
                '[&>*:first-child:not(:last-child)>[data-flux-group-target]]:rounded-e-none',
                '[&>*:last-child:not(:first-child)>[data-flux-group-target]]:rounded-s-none',

                // "Weld" borders for sub-sub-children of group targets (input element inside div inside ui-select element (combobox))...
                '[&>*:not(:first-child):not(:last-child):not(:only-child)>[data-flux-input]>[data-flux-group-target]]:rounded-none',
                '[&>*:first-child:not(:last-child)>[data-flux-input]>[data-flux-group-target]]:rounded-e-none',
                '[&>*:last-child:not(:first-child)>[data-flux-input]>[data-flux-group-target]]:rounded-s-none',

                // "Weld" borders for sub-children wrapped in tooltips (button inside tooltip inside modal trigger, etc.)...
                '[&>*:not(:first-child):not(:last-child):not(:only-child)>[data-flux-tooltip]>[data-flux-group-target]]:rounded-none',
                '[&>*:first-child:not(:last-child)>[data-flux-tooltip]>[data-flux-group-target]]:rounded-e-none',
                '[&>*:last-child:not(:first-child)>[data-flux-tooltip]>[data-flux-group-target]]:rounded-s-none',

                // Borders for sub-children wrapped in tooltips...
                '[&>*:last-child:not(:first-child)>[data-flux-tooltip]>[data-flux-group-target]:not([data-invalid])]:border-s-0',
                '[&>*:not(:first-child):not(:last-child)>[data-flux-tooltip]>[data-flux-group-target]:not([data-invalid])]:border-s-0',
            ]);
        ?>

<?php $__blaze->ensureRequired('/var/www/html/mediction/ravedental.mediction.id/vendor/livewire/flux/src/../stubs/resources/views/flux/with-field.blade.php', $__blaze->compiledPath.'/d42d4d59881e08891031b9211d3362b4.php'); ?>
<?php if (isset($__slotsd42d4d59881e08891031b9211d3362b4)) {
    $__slotsStackd42d4d59881e08891031b9211d3362b4[] = $__slotsd42d4d59881e08891031b9211d3362b4;
} ?>
<?php if (isset($__attrsd42d4d59881e08891031b9211d3362b4)) {
    $__attrsStackd42d4d59881e08891031b9211d3362b4[] = $__attrsd42d4d59881e08891031b9211d3362b4;
} ?>
<?php $__attrsd42d4d59881e08891031b9211d3362b4 = ['attributes' => $attributes, 'name' => $name]; ?>
<?php $__slotsd42d4d59881e08891031b9211d3362b4 = []; ?>
<?php $__blaze->pushData($__attrsd42d4d59881e08891031b9211d3362b4); ?>
<?php ob_start(); ?>
    <div <?php echo e($attributes->class($classes)); ?> data-flux-input-group>
        <?php echo e($slot); ?>

    </div>
<?php $__slotsd42d4d59881e08891031b9211d3362b4['slot'] = new ComponentSlot(trim(ob_get_clean()), []); ?>
<?php $__blaze->pushSlots($__slotsd42d4d59881e08891031b9211d3362b4); ?>
<?php _d42d4d59881e08891031b9211d3362b4($__blaze, $__attrsd42d4d59881e08891031b9211d3362b4, $__slotsd42d4d59881e08891031b9211d3362b4, ['attributes', 'name'], [], $__this ?? (isset($this) ? $this : null)); ?>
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
} ?><?php /**PATH /var/www/html/mediction/ravedental.mediction.id/vendor/livewire/flux/stubs/resources/views/flux/input/group/index.blade.php ENDPATH**/ ?>