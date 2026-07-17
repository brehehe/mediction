<?php

use Illuminate\View\ComponentAttributeBag;
use Illuminate\View\ComponentSlot;
use Livewire\Blaze\Runtime\BlazeAttributeBag;

if (! function_exists('_c7cc27992f978b5130c45686bdca0810')) {
    function _c7cc27992f978b5130c45686bdca0810($__blaze, $__data = [], $__slots = [], $__bound = [], $__keys = [], $__this = null)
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
<?php $__attrs3be12dc0e891ecfb95578d4313f52d91 = ['attributes' => $attributes, 'size' => $size === 'sm' || $size === 'xs' ? 'xs' : 'sm', 'xData' => 'fluxInputCopyable', 'xOn:click' => 'copy()', 'xBind:dataCopyableCopied' => 'copied', 'ariaLabel' => e(__('Copy to clipboard'))]; ?>
<?php $__slots3be12dc0e891ecfb95578d4313f52d91 = []; ?>
<?php $__blaze->pushData($__attrs3be12dc0e891ecfb95578d4313f52d91); ?>
<?php ob_start(); ?>
    <?php $__blaze->ensureRequired('/var/www/html/mediction/ravedental.mediction.id/vendor/livewire/flux/src/../stubs/resources/views/flux/icon/clipboard-document-check.blade.php', $__blaze->compiledPath.'/01a4af6ad0d94f03edf2a21f9416abb7.php'); ?>
<?php $__blaze->pushData(['variant' => $iconVariant, 'class' => 'hidden [[data-copyable-copied]>&]:block']); ?>
<?php _01a4af6ad0d94f03edf2a21f9416abb7($__blaze, ['variant' => $iconVariant, 'class' => 'hidden [[data-copyable-copied]>&]:block'], [], ['variant'], [], $__this ?? (isset($this) ? $this : null)); ?>
<?php $__blaze->popData(); ?>
    <?php $__blaze->ensureRequired('/var/www/html/mediction/ravedental.mediction.id/vendor/livewire/flux/src/../stubs/resources/views/flux/icon/clipboard-document.blade.php', $__blaze->compiledPath.'/6f092254010b813180d7f227b1be1386.php'); ?>
<?php $__blaze->pushData(['variant' => $iconVariant, 'class' => 'block [[data-copyable-copied]>&]:hidden']); ?>
<?php _6f092254010b813180d7f227b1be1386($__blaze, ['variant' => $iconVariant, 'class' => 'block [[data-copyable-copied]>&]:hidden'], [], ['variant'], [], $__this ?? (isset($this) ? $this : null)); ?>
<?php $__blaze->popData(); ?>
<?php $__slots3be12dc0e891ecfb95578d4313f52d91['slot'] = new ComponentSlot(trim(ob_get_clean()), []); ?>
<?php $__blaze->pushSlots($__slots3be12dc0e891ecfb95578d4313f52d91); ?>
<?php _3be12dc0e891ecfb95578d4313f52d91($__blaze, $__attrs3be12dc0e891ecfb95578d4313f52d91, $__slots3be12dc0e891ecfb95578d4313f52d91, ['attributes', 'size'], ['xData' => 'x-data', 'xOn:click' => 'x-on:click', 'xBind:dataCopyableCopied' => 'x-bind:data-copyable-copied', 'ariaLabel' => 'aria-label'], $__this ?? (isset($this) ? $this : null)); ?>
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
} ?><?php /**PATH /var/www/html/mediction/ravedental.mediction.id/vendor/livewire/flux/stubs/resources/views/flux/input/copyable.blade.php ENDPATH**/ ?>