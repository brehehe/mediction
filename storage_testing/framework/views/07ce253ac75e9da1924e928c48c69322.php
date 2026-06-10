<?php

use Illuminate\View\ComponentAttributeBag;
use Illuminate\View\ComponentSlot;
use Livewire\Blaze\Runtime\BlazeAttributeBag;

if (! function_exists('_07ce253ac75e9da1924e928c48c69322')) {
    function _07ce253ac75e9da1924e928c48c69322($__blaze, $__data = [], $__slots = [], $__bound = [], $__keys = [], $__this = null)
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
<?php $__attrs247d961812364c00e3d020e8bb892b8e = ['attributes' => $attributes, 'size' => $size === 'sm' || $size === 'xs' ? 'xs' : 'sm', 'xData' => 'fluxInputCopyable', 'xOn:click' => 'copy()', 'xBind:dataCopyableCopied' => 'copied', 'ariaLabel' => e(__('Copy to clipboard'))]; ?>
<?php $__slots247d961812364c00e3d020e8bb892b8e = []; ?>
<?php $__blaze->pushData($__attrs247d961812364c00e3d020e8bb892b8e); ?>
<?php ob_start(); ?>
    <?php $__blaze->ensureRequired('/var/www/html/mediction/otto.mediction.id/vendor/livewire/flux/src/../stubs/resources/views/flux/icon/clipboard-document-check.blade.php', $__blaze->compiledPath.'/915234826813652d8e0ba74cd87248ac.php'); ?>
<?php $__blaze->pushData(['variant' => $iconVariant, 'class' => 'hidden [[data-copyable-copied]>&]:block']); ?>
<?php _915234826813652d8e0ba74cd87248ac($__blaze, ['variant' => $iconVariant, 'class' => 'hidden [[data-copyable-copied]>&]:block'], [], ['variant'], [], $__this ?? (isset($this) ? $this : null)); ?>
<?php $__blaze->popData(); ?>
    <?php $__blaze->ensureRequired('/var/www/html/mediction/otto.mediction.id/vendor/livewire/flux/src/../stubs/resources/views/flux/icon/clipboard-document.blade.php', $__blaze->compiledPath.'/a475b2b5ced2dedad9f6417f62c91f36.php'); ?>
<?php $__blaze->pushData(['variant' => $iconVariant, 'class' => 'block [[data-copyable-copied]>&]:hidden']); ?>
<?php _a475b2b5ced2dedad9f6417f62c91f36($__blaze, ['variant' => $iconVariant, 'class' => 'block [[data-copyable-copied]>&]:hidden'], [], ['variant'], [], $__this ?? (isset($this) ? $this : null)); ?>
<?php $__blaze->popData(); ?>
<?php $__slots247d961812364c00e3d020e8bb892b8e['slot'] = new ComponentSlot(trim(ob_get_clean()), []); ?>
<?php $__blaze->pushSlots($__slots247d961812364c00e3d020e8bb892b8e); ?>
<?php _247d961812364c00e3d020e8bb892b8e($__blaze, $__attrs247d961812364c00e3d020e8bb892b8e, $__slots247d961812364c00e3d020e8bb892b8e, ['attributes', 'size'], ['xData' => 'x-data', 'xOn:click' => 'x-on:click', 'xBind:dataCopyableCopied' => 'x-bind:data-copyable-copied', 'ariaLabel' => 'aria-label'], $__this ?? (isset($this) ? $this : null)); ?>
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
} ?><?php /**PATH /var/www/html/mediction/otto.mediction.id/vendor/livewire/flux/stubs/resources/views/flux/input/copyable.blade.php ENDPATH**/ ?>