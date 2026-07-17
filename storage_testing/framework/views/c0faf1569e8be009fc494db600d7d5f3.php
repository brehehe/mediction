<?php

use Illuminate\View\ComponentAttributeBag;
use Illuminate\View\ComponentSlot;
use Livewire\Blaze\Runtime\BlazeAttributeBag;

if (! function_exists('_c0faf1569e8be009fc494db600d7d5f3')) {
    function _c0faf1569e8be009fc494db600d7d5f3($__blaze, $__data = [], $__slots = [], $__bound = [], $__keys = [], $__this = null)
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
            'name' => null,
            'variant' => null,
            'size' => null,
        ];
        $name ??= $attributes['name'] ?? $__defaults['name'];
        unset($attributes['name']);
        $variant ??= $attributes['variant'] ?? $__defaults['variant'];
        unset($attributes['variant']);
        $size ??= $attributes['size'] ?? $__defaults['size'];
        unset($attributes['size']);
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
            ->add('block flex p-1')
            ->add('rounded-lg bg-zinc-800/5 dark:bg-white/10')
            ->add($size === 'sm' ? 'h-8 py-[3px] px-[3px]' : 'h-10 p-1')
            ->add($size === 'sm' ? '-my-px h-[calc(2rem+2px)]' : '');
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
    <ui-radio-group <?php echo e($attributes->class($classes)); ?> <?php if ($showName) { ?> name="<?php echo e($name); ?>" <?php } ?> data-flux-radio-group-segmented>
        <?php echo e($slot); ?>

    </ui-radio-group>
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
} ?><?php /**PATH /var/www/html/mediction/ravedental.mediction.id/vendor/livewire/flux/stubs/resources/views/flux/radio/group/variants/segmented.blade.php ENDPATH**/ ?>