<?php

use Illuminate\View\ComponentAttributeBag;
use Illuminate\View\ComponentSlot;
use Livewire\Blaze\Runtime\BlazeAttributeBag;

if (! function_exists('_39f3764490d2f458652613dadace34c6')) {
    function _39f3764490d2f458652613dadace34c6($__blaze, $__data = [], $__slots = [], $__bound = [], $__keys = [], $__this = null)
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
            'class' => '-me-1 [[data-flux-input]:has(input:placeholder-shown)_&]:hidden [[data-flux-input]:has(input[disabled])_&]:hidden',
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
<?php $__attrs3be12dc0e891ecfb95578d4313f52d91 = ['attributes' => $attributes, 'size' => $size === 'sm' || $size === 'xs' ? 'xs' : 'sm', 'xData' => 'fluxInputClearable', 'xOn:click' => 'clear()', 'tabindex' => '-1', 'ariaLabel' => e(__('Clear input')), 'dataFluxClearButton' => true]; ?>
<?php $__slots3be12dc0e891ecfb95578d4313f52d91 = []; ?>
<?php $__blaze->pushData($__attrs3be12dc0e891ecfb95578d4313f52d91); ?>
<?php ob_start(); ?>
    <?php $__blaze->ensureRequired('/var/www/html/mediction/ravedental.mediction.id/vendor/livewire/flux/src/../stubs/resources/views/flux/icon/x-mark.blade.php', $__blaze->compiledPath.'/8587753971ce3342d24727f4b4a67376.php'); ?>
<?php $__blaze->pushData(['variant' => $iconVariant]); ?>
<?php _8587753971ce3342d24727f4b4a67376($__blaze, ['variant' => $iconVariant], [], ['variant'], [], $__this ?? (isset($this) ? $this : null)); ?>
<?php $__blaze->popData(); ?>
<?php $__slots3be12dc0e891ecfb95578d4313f52d91['slot'] = new ComponentSlot(trim(ob_get_clean()), []); ?>
<?php $__blaze->pushSlots($__slots3be12dc0e891ecfb95578d4313f52d91); ?>
<?php _3be12dc0e891ecfb95578d4313f52d91($__blaze, $__attrs3be12dc0e891ecfb95578d4313f52d91, $__slots3be12dc0e891ecfb95578d4313f52d91, ['attributes', 'size', 'dataFluxClearButton'], ['xData' => 'x-data', 'xOn:click' => 'x-on:click', 'ariaLabel' => 'aria-label', 'dataFluxClearButton' => 'data-flux-clear-button'], $__this ?? (isset($this) ? $this : null)); ?>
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
} ?><?php /**PATH /var/www/html/mediction/ravedental.mediction.id/vendor/livewire/flux/stubs/resources/views/flux/input/clearable.blade.php ENDPATH**/ ?>