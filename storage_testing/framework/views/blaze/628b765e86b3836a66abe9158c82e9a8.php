<?php

use Illuminate\View\ComponentAttributeBag;
use Illuminate\View\ComponentSlot;
use Livewire\Blaze\Runtime\BlazeAttributeBag;

if (! function_exists('__628b765e86b3836a66abe9158c82e9a8')) {
    function __628b765e86b3836a66abe9158c82e9a8($__blaze, $__data = [], $__slots = [], $__bound = [], $__keys = [], $__this = null)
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
        extract(Flux::forwardedAttributes($attributes, [
            'tooltipPosition',
            'tooltipKbd',
            'tooltip',
        ]));
        ?>

<?php $tooltipPosition = $tooltipPosition ??= $attributes->pluck('tooltip:position'); ?>
<?php $tooltipKbd = $tooltipKbd ??= $attributes->pluck('tooltip:kbd'); ?>
<?php $tooltip = $tooltip ??= $attributes->pluck('tooltip'); ?>

<?php
        $__defaults = [
            'tooltipPosition' => 'top',
            'tooltipKbd' => null,
            'tooltip' => null,
        ];
        $tooltipPosition ??= $attributes['tooltip-position'] ?? $attributes['tooltipPosition'] ?? $__defaults['tooltipPosition'];
        unset($attributes['tooltipPosition'], $attributes['tooltip-position']);
        $tooltipKbd ??= $attributes['tooltip-kbd'] ?? $attributes['tooltipKbd'] ?? $__defaults['tooltipKbd'];
        unset($attributes['tooltipKbd'], $attributes['tooltip-kbd']);
        $tooltip ??= $attributes['tooltip'] ?? $__defaults['tooltip'];
        unset($attributes['tooltip']);
        unset($__defaults);
        ?>

<?php if ($tooltip) { ?>
    <?php $__blaze->ensureRequired('/var/www/html/mediction/otto.mediction.id/vendor/livewire/flux/src/../stubs/resources/views/flux/tooltip/index.blade.php', $__blaze->compiledPath.'/0af39d4714351f35606f87244e1602ef.php'); ?>
<?php if (isset($__slots0af39d4714351f35606f87244e1602ef)) {
        $__slotsStack0af39d4714351f35606f87244e1602ef[] = $__slots0af39d4714351f35606f87244e1602ef;
    } ?>
<?php if (isset($__attrs0af39d4714351f35606f87244e1602ef)) {
        $__attrsStack0af39d4714351f35606f87244e1602ef[] = $__attrs0af39d4714351f35606f87244e1602ef;
    } ?>
<?php $__attrs0af39d4714351f35606f87244e1602ef = ['content' => $tooltip, 'position' => $tooltipPosition, 'kbd' => $tooltipKbd]; ?>
<?php $__slots0af39d4714351f35606f87244e1602ef = []; ?>
<?php $__blaze->pushData($__attrs0af39d4714351f35606f87244e1602ef); ?>
<?php ob_start(); ?>
        <?php echo e($slot); ?>

    <?php $__slots0af39d4714351f35606f87244e1602ef['slot'] = new ComponentSlot($__blaze->processPassthroughContent('trim', trim(ob_get_clean())), []); ?>
<?php $__blaze->pushSlots($__slots0af39d4714351f35606f87244e1602ef); ?>
<?php __0af39d4714351f35606f87244e1602ef($__blaze, $__attrs0af39d4714351f35606f87244e1602ef, $__slots0af39d4714351f35606f87244e1602ef, ['content', 'position', 'kbd'], [], $__this ?? (isset($this) ? $this : null)); ?>
<?php if (! empty($__slotsStack0af39d4714351f35606f87244e1602ef)) {
        $__slots0af39d4714351f35606f87244e1602ef = array_pop($__slotsStack0af39d4714351f35606f87244e1602ef);
    } ?>
<?php if (! empty($__attrsStack0af39d4714351f35606f87244e1602ef)) {
        $__attrs0af39d4714351f35606f87244e1602ef = array_pop($__attrsStack0af39d4714351f35606f87244e1602ef);
    } ?>
<?php $__blaze->popData(); ?>
<?php } else { ?>
    <?php echo e($slot); ?>

<?php } ?>
<?php
        echo $__blaze->processPassthroughContent('ltrim', ltrim(ob_get_clean()));
}
} ?><?php /**PATH /var/www/html/mediction/otto.mediction.id/vendor/livewire/flux/src/../stubs/resources/views/flux/with-tooltip.blade.php ENDPATH**/ ?>