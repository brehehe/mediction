<?php

use Illuminate\View\ComponentAttributeBag;
use Illuminate\View\ComponentSlot;
use Livewire\Blaze\Runtime\BlazeAttributeBag;

if (! function_exists('_de39e7820712c67f0bae87e182c1183f')) {
    function _de39e7820712c67f0bae87e182c1183f($__blaze, $__data = [], $__slots = [], $__bound = [], $__keys = [], $__this = null)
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
            'interactive' => null,
            'position' => 'top',
            'align' => 'center',
            'content' => null,
            'kbd' => null,
            'toggleable' => null,
        ];
        $interactive ??= $attributes['interactive'] ?? $__defaults['interactive'];
        unset($attributes['interactive']);
        $position ??= $attributes['position'] ?? $__defaults['position'];
        unset($attributes['position']);
        $align ??= $attributes['align'] ?? $__defaults['align'];
        unset($attributes['align']);
        $content ??= $attributes['content'] ?? $__defaults['content'];
        unset($attributes['content']);
        $kbd ??= $attributes['kbd'] ?? $__defaults['kbd'];
        unset($attributes['kbd']);
        $toggleable ??= $attributes['toggleable'] ?? $__defaults['toggleable'];
        unset($attributes['toggleable']);
        unset($__defaults);
        ?>

<?php
        // Support adding the .self modifier to the wire:model directive...
        if (($wireModel = $attributes->wire('model')) && $wireModel->directive && ! $wireModel->hasModifier('self')) {
            unset($attributes[$wireModel->directive]);

            $wireModel->directive .= '.self';

            $attributes = $attributes->merge([$wireModel->directive => $wireModel->value]);
        }
        ?>

<?php if ($toggleable) { ?>
    <ui-dropdown position="<?php echo e($position); ?> <?php echo e($align); ?>" <?php echo e($attributes); ?> data-flux-tooltip>
        <?php echo e($slot); ?>


        <?php if ($content !== null) { ?>
            <?php $__blaze->ensureRequired('/var/www/html/mediction/ravedental.mediction.id/vendor/livewire/flux/src/../stubs/resources/views/flux/tooltip/content.blade.php', $__blaze->compiledPath.'/5f59d210592fd98dac6d27253819b991.php'); ?>
<?php if (isset($__slots5f59d210592fd98dac6d27253819b991)) {
                $__slotsStack5f59d210592fd98dac6d27253819b991[] = $__slots5f59d210592fd98dac6d27253819b991;
            } ?>
<?php if (isset($__attrs5f59d210592fd98dac6d27253819b991)) {
                $__attrsStack5f59d210592fd98dac6d27253819b991[] = $__attrs5f59d210592fd98dac6d27253819b991;
            } ?>
<?php $__attrs5f59d210592fd98dac6d27253819b991 = ['kbd' => $kbd]; ?>
<?php $__slots5f59d210592fd98dac6d27253819b991 = []; ?>
<?php $__blaze->pushData($__attrs5f59d210592fd98dac6d27253819b991); ?>
<?php ob_start(); ?><?php echo e($content); ?><?php $__slots5f59d210592fd98dac6d27253819b991['slot'] = new ComponentSlot(trim(ob_get_clean()), []); ?>
<?php $__blaze->pushSlots($__slots5f59d210592fd98dac6d27253819b991); ?>
<?php _5f59d210592fd98dac6d27253819b991($__blaze, $__attrs5f59d210592fd98dac6d27253819b991, $__slots5f59d210592fd98dac6d27253819b991, ['kbd'], [], $__this ?? (isset($this) ? $this : null)); ?>
<?php if (! empty($__slotsStack5f59d210592fd98dac6d27253819b991)) {
                $__slots5f59d210592fd98dac6d27253819b991 = array_pop($__slotsStack5f59d210592fd98dac6d27253819b991);
            } ?>
<?php if (! empty($__attrsStack5f59d210592fd98dac6d27253819b991)) {
                $__attrs5f59d210592fd98dac6d27253819b991 = array_pop($__attrsStack5f59d210592fd98dac6d27253819b991);
            } ?>
<?php $__blaze->popData(); ?>
        <?php } ?>
    </ui-dropdown>
<?php } else { ?>
    <ui-tooltip position="<?php echo e($position); ?> <?php echo e($align); ?>" <?php echo e($attributes); ?> data-flux-tooltip <?php if ($interactive) { ?> interactive <?php } ?>>
        <?php echo e($slot); ?>


        <?php if ($content !== null) { ?>
            <?php $__blaze->ensureRequired('/var/www/html/mediction/ravedental.mediction.id/vendor/livewire/flux/src/../stubs/resources/views/flux/tooltip/content.blade.php', $__blaze->compiledPath.'/5f59d210592fd98dac6d27253819b991.php'); ?>
<?php if (isset($__slots5f59d210592fd98dac6d27253819b991)) {
                $__slotsStack5f59d210592fd98dac6d27253819b991[] = $__slots5f59d210592fd98dac6d27253819b991;
            } ?>
<?php if (isset($__attrs5f59d210592fd98dac6d27253819b991)) {
                $__attrsStack5f59d210592fd98dac6d27253819b991[] = $__attrs5f59d210592fd98dac6d27253819b991;
            } ?>
<?php $__attrs5f59d210592fd98dac6d27253819b991 = ['kbd' => $kbd]; ?>
<?php $__slots5f59d210592fd98dac6d27253819b991 = []; ?>
<?php $__blaze->pushData($__attrs5f59d210592fd98dac6d27253819b991); ?>
<?php ob_start(); ?><?php echo e($content); ?><?php $__slots5f59d210592fd98dac6d27253819b991['slot'] = new ComponentSlot(trim(ob_get_clean()), []); ?>
<?php $__blaze->pushSlots($__slots5f59d210592fd98dac6d27253819b991); ?>
<?php _5f59d210592fd98dac6d27253819b991($__blaze, $__attrs5f59d210592fd98dac6d27253819b991, $__slots5f59d210592fd98dac6d27253819b991, ['kbd'], [], $__this ?? (isset($this) ? $this : null)); ?>
<?php if (! empty($__slotsStack5f59d210592fd98dac6d27253819b991)) {
                $__slots5f59d210592fd98dac6d27253819b991 = array_pop($__slotsStack5f59d210592fd98dac6d27253819b991);
            } ?>
<?php if (! empty($__attrsStack5f59d210592fd98dac6d27253819b991)) {
                $__attrs5f59d210592fd98dac6d27253819b991 = array_pop($__attrsStack5f59d210592fd98dac6d27253819b991);
            } ?>
<?php $__blaze->popData(); ?>
        <?php } ?>
    </ui-tooltip>
<?php } ?>
<?php
        echo ltrim(ob_get_clean());
}
} ?><?php /**PATH /var/www/html/mediction/ravedental.mediction.id/vendor/livewire/flux/stubs/resources/views/flux/tooltip/index.blade.php ENDPATH**/ ?>