<?php

use Illuminate\View\ComponentAttributeBag;
use Illuminate\View\ComponentSlot;
use Livewire\Blaze\Runtime\BlazeAttributeBag;

if (! function_exists('_59ec563a3b46d5800fcd06d464d84445')) {
    function _59ec563a3b46d5800fcd06d464d84445($__blaze, $__data = [], $__slots = [], $__bound = [], $__keys = [], $__this = null)
    {
        $__env = $__blaze->env;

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
            'iconVariant' => 'mini',
            'size' => null,
        ];
        $iconVariant ??= $attributes['icon-variant'] ?? $attributes['iconVariant'] ?? $__defaults['iconVariant'];
        unset($attributes['iconVariant'], $attributes['icon-variant']);
        $size ??= $attributes['size'] ?? $__defaults['size'];
        unset($attributes['size']);
        unset($__defaults);
        ?>

<?php
        $attributes = $attributes->merge([
            'variant' => 'subtle',
            'class' => '-me-1',
            'square' => true,
            'size' => null,
        ]);
        ?>

<?php $__blaze->ensureRequired('/var/www/html/mediction/otto.mediction.id/vendor/livewire/flux/src/../stubs/resources/views/flux/button/index.blade.php', $__blaze->compiledPath.'/247d961812364c00e3d020e8bb892b8e.php'); ?>
<?php if (isset($__slots247d961812364c00e3d020e8bb892b8e)) {
    $__slotsStack247d961812364c00e3d020e8bb892b8e[] = $__slots247d961812364c00e3d020e8bb892b8e;
} ?>
<?php if (isset($__attrs247d961812364c00e3d020e8bb892b8e)) {
    $__attrsStack247d961812364c00e3d020e8bb892b8e[] = $__attrs247d961812364c00e3d020e8bb892b8e;
} ?>
<?php $__attrs247d961812364c00e3d020e8bb892b8e = ['attributes' => $attributes, 'size' => $size === 'sm' || $size === 'xs' ? 'xs' : 'sm', 'xData' => 'fluxInputViewable', 'xOn:click' => 'toggle()', 'xBind:dataViewableOpen' => 'open', 'ariaLabel' => e(__('Toggle password visibility'))]; ?>
<?php $__slots247d961812364c00e3d020e8bb892b8e = []; ?>
<?php $__blaze->pushData($__attrs247d961812364c00e3d020e8bb892b8e); ?>
<?php ob_start(); ?>
    <?php $__blaze->ensureRequired('/var/www/html/mediction/otto.mediction.id/vendor/livewire/flux/src/../stubs/resources/views/flux/icon/eye-slash.blade.php', $__blaze->compiledPath.'/eaa0b93f96d6f6dbce44710b780204e9.php'); ?>
<?php $__blaze->pushData(['variant' => $iconVariant, 'class' => 'hidden [[data-viewable-open]>&]:block']); ?>
<?php _eaa0b93f96d6f6dbce44710b780204e9($__blaze, ['variant' => $iconVariant, 'class' => 'hidden [[data-viewable-open]>&]:block'], [], ['variant'], [], $__this ?? (isset($this) ? $this : null)); ?>
<?php $__blaze->popData(); ?>
    <?php $__blaze->ensureRequired('/var/www/html/mediction/otto.mediction.id/vendor/livewire/flux/src/../stubs/resources/views/flux/icon/eye.blade.php', $__blaze->compiledPath.'/5785729809a3636cebfd3b2bdfbeaec1.php'); ?>
<?php $__blaze->pushData(['variant' => $iconVariant, 'class' => 'block [[data-viewable-open]>&]:hidden']); ?>
<?php _5785729809a3636cebfd3b2bdfbeaec1($__blaze, ['variant' => $iconVariant, 'class' => 'block [[data-viewable-open]>&]:hidden'], [], ['variant'], [], $__this ?? (isset($this) ? $this : null)); ?>
<?php $__blaze->popData(); ?>
<?php $__slots247d961812364c00e3d020e8bb892b8e['slot'] = new ComponentSlot(trim(ob_get_clean()), []); ?>
<?php $__blaze->pushSlots($__slots247d961812364c00e3d020e8bb892b8e); ?>
<?php _247d961812364c00e3d020e8bb892b8e($__blaze, $__attrs247d961812364c00e3d020e8bb892b8e, $__slots247d961812364c00e3d020e8bb892b8e, ['attributes', 'size'], ['xData' => 'x-data', 'xOn:click' => 'x-on:click', 'xBind:dataViewableOpen' => 'x-bind:data-viewable-open', 'ariaLabel' => 'aria-label'], $__this ?? (isset($this) ? $this : null)); ?>
<?php if (! empty($__slotsStack247d961812364c00e3d020e8bb892b8e)) {
        $__slots247d961812364c00e3d020e8bb892b8e = array_pop($__slotsStack247d961812364c00e3d020e8bb892b8e);
    } ?>
<?php if (! empty($__attrsStack247d961812364c00e3d020e8bb892b8e)) {
        $__attrs247d961812364c00e3d020e8bb892b8e = array_pop($__attrsStack247d961812364c00e3d020e8bb892b8e);
    } ?>
<?php $__blaze->popData(); ?>
<?php
        echo ltrim(ob_get_clean());
}
} ?><?php /**PATH /var/www/html/mediction/otto.mediction.id/vendor/livewire/flux/stubs/resources/views/flux/input/viewable.blade.php ENDPATH**/ ?>