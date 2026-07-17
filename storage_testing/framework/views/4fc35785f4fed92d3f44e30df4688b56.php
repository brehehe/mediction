<?php

use Illuminate\View\ComponentAttributeBag;
use Illuminate\View\ComponentSlot;
use Livewire\Blaze\Runtime\BlazeAttributeBag;

if (! function_exists('_4fc35785f4fed92d3f44e30df4688b56')) {
    function _4fc35785f4fed92d3f44e30df4688b56($__blaze, $__data = [], $__slots = [], $__bound = [], $__keys = [], $__this = null)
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

<?php $__blaze->ensureRequired('/var/www/html/mediction/ravedental.mediction.id/vendor/livewire/flux/src/../stubs/resources/views/flux/button/index.blade.php', $__blaze->compiledPath.'/3be12dc0e891ecfb95578d4313f52d91.php'); ?>
<?php if (isset($__slots3be12dc0e891ecfb95578d4313f52d91)) {
    $__slotsStack3be12dc0e891ecfb95578d4313f52d91[] = $__slots3be12dc0e891ecfb95578d4313f52d91;
} ?>
<?php if (isset($__attrs3be12dc0e891ecfb95578d4313f52d91)) {
    $__attrsStack3be12dc0e891ecfb95578d4313f52d91[] = $__attrs3be12dc0e891ecfb95578d4313f52d91;
} ?>
<?php $__attrs3be12dc0e891ecfb95578d4313f52d91 = ['attributes' => $attributes, 'size' => $size === 'sm' || $size === 'xs' ? 'xs' : 'sm', 'xData' => 'fluxInputViewable', 'xOn:click' => 'toggle()', 'xBind:dataViewableOpen' => 'open', 'ariaLabel' => e(__('Toggle password visibility'))]; ?>
<?php $__slots3be12dc0e891ecfb95578d4313f52d91 = []; ?>
<?php $__blaze->pushData($__attrs3be12dc0e891ecfb95578d4313f52d91); ?>
<?php ob_start(); ?>
    <?php $__blaze->ensureRequired('/var/www/html/mediction/ravedental.mediction.id/vendor/livewire/flux/src/../stubs/resources/views/flux/icon/eye-slash.blade.php', $__blaze->compiledPath.'/f88d45090b478d3b4cc0a73fe1c5ffbd.php'); ?>
<?php $__blaze->pushData(['variant' => $iconVariant, 'class' => 'hidden [[data-viewable-open]>&]:block']); ?>
<?php _f88d45090b478d3b4cc0a73fe1c5ffbd($__blaze, ['variant' => $iconVariant, 'class' => 'hidden [[data-viewable-open]>&]:block'], [], ['variant'], [], $__this ?? (isset($this) ? $this : null)); ?>
<?php $__blaze->popData(); ?>
    <?php $__blaze->ensureRequired('/var/www/html/mediction/ravedental.mediction.id/vendor/livewire/flux/src/../stubs/resources/views/flux/icon/eye.blade.php', $__blaze->compiledPath.'/46a5078a7f2b1606d953fbe1364e2c7a.php'); ?>
<?php $__blaze->pushData(['variant' => $iconVariant, 'class' => 'block [[data-viewable-open]>&]:hidden']); ?>
<?php _46a5078a7f2b1606d953fbe1364e2c7a($__blaze, ['variant' => $iconVariant, 'class' => 'block [[data-viewable-open]>&]:hidden'], [], ['variant'], [], $__this ?? (isset($this) ? $this : null)); ?>
<?php $__blaze->popData(); ?>
<?php $__slots3be12dc0e891ecfb95578d4313f52d91['slot'] = new ComponentSlot(trim(ob_get_clean()), []); ?>
<?php $__blaze->pushSlots($__slots3be12dc0e891ecfb95578d4313f52d91); ?>
<?php _3be12dc0e891ecfb95578d4313f52d91($__blaze, $__attrs3be12dc0e891ecfb95578d4313f52d91, $__slots3be12dc0e891ecfb95578d4313f52d91, ['attributes', 'size'], ['xData' => 'x-data', 'xOn:click' => 'x-on:click', 'xBind:dataViewableOpen' => 'x-bind:data-viewable-open', 'ariaLabel' => 'aria-label'], $__this ?? (isset($this) ? $this : null)); ?>
<?php if (! empty($__slotsStack3be12dc0e891ecfb95578d4313f52d91)) {
        $__slots3be12dc0e891ecfb95578d4313f52d91 = array_pop($__slotsStack3be12dc0e891ecfb95578d4313f52d91);
    } ?>
<?php if (! empty($__attrsStack3be12dc0e891ecfb95578d4313f52d91)) {
        $__attrs3be12dc0e891ecfb95578d4313f52d91 = array_pop($__attrsStack3be12dc0e891ecfb95578d4313f52d91);
    } ?>
<?php $__blaze->popData(); ?>
<?php
        echo ltrim(ob_get_clean());
}
} ?><?php /**PATH /var/www/html/mediction/ravedental.mediction.id/vendor/livewire/flux/stubs/resources/views/flux/input/viewable.blade.php ENDPATH**/ ?>