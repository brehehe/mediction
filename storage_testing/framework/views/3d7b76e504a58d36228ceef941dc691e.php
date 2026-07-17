<?php

use Illuminate\View\ComponentAttributeBag;
use Illuminate\View\ComponentSlot;
use Livewire\Blaze\Runtime\BlazeAttributeBag;

if (! function_exists('_3d7b76e504a58d36228ceef941dc691e')) {
    function _3d7b76e504a58d36228ceef941dc691e($__blaze, $__data = [], $__slots = [], $__bound = [], $__keys = [], $__this = null)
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
    <?php $__blaze->ensureRequired('/var/www/html/mediction/ravedental.mediction.id/vendor/livewire/flux/src/../stubs/resources/views/flux/tooltip/index.blade.php', $__blaze->compiledPath.'/e35f68998dfb3adc7b76623e5e61e07c.php'); ?>
<?php if (isset($__slotse35f68998dfb3adc7b76623e5e61e07c)) {
        $__slotsStacke35f68998dfb3adc7b76623e5e61e07c[] = $__slotse35f68998dfb3adc7b76623e5e61e07c;
    } ?>
<?php if (isset($__attrse35f68998dfb3adc7b76623e5e61e07c)) {
        $__attrsStacke35f68998dfb3adc7b76623e5e61e07c[] = $__attrse35f68998dfb3adc7b76623e5e61e07c;
    } ?>
<?php $__attrse35f68998dfb3adc7b76623e5e61e07c = ['content' => $tooltip, 'position' => $tooltipPosition, 'kbd' => $tooltipKbd]; ?>
<?php $__slotse35f68998dfb3adc7b76623e5e61e07c = []; ?>
<?php $__blaze->pushData($__attrse35f68998dfb3adc7b76623e5e61e07c); ?>
<?php ob_start(); ?>
        <?php echo e($slot); ?>

    <?php $__slotse35f68998dfb3adc7b76623e5e61e07c['slot'] = new ComponentSlot(trim(ob_get_clean()), []); ?>
<?php $__blaze->pushSlots($__slotse35f68998dfb3adc7b76623e5e61e07c); ?>
<?php _e35f68998dfb3adc7b76623e5e61e07c($__blaze, $__attrse35f68998dfb3adc7b76623e5e61e07c, $__slotse35f68998dfb3adc7b76623e5e61e07c, ['content', 'position', 'kbd'], [], $__this ?? (isset($this) ? $this : null)); ?>
<?php if (! empty($__slotsStacke35f68998dfb3adc7b76623e5e61e07c)) {
        $__slotse35f68998dfb3adc7b76623e5e61e07c = array_pop($__slotsStacke35f68998dfb3adc7b76623e5e61e07c);
    } ?>
<?php if (! empty($__attrsStacke35f68998dfb3adc7b76623e5e61e07c)) {
        $__attrse35f68998dfb3adc7b76623e5e61e07c = array_pop($__attrsStacke35f68998dfb3adc7b76623e5e61e07c);
    } ?>
<?php $__blaze->popData(); ?>
<?php } else { ?>
    <?php echo e($slot); ?>

<?php } ?>
<?php
        echo ltrim(ob_get_clean());
}
} ?><?php /**PATH /var/www/html/mediction/ravedental.mediction.id/vendor/livewire/flux/stubs/resources/views/flux/with-tooltip.blade.php ENDPATH**/ ?>