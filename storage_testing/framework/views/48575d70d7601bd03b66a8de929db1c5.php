<?php

use Illuminate\View\ComponentAttributeBag;
use Illuminate\View\ComponentSlot;
use Livewire\Blaze\Runtime\BlazeAttributeBag;

if (! function_exists('_48575d70d7601bd03b66a8de929db1c5')) {
    function _48575d70d7601bd03b66a8de929db1c5($__blaze, $__data = [], $__slots = [], $__bound = [], $__keys = [], $__this = null)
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
            <?php $__blaze->ensureRequired('/var/www/html/mediction/otto.mediction.id/vendor/livewire/flux/src/../stubs/resources/views/flux/tooltip/content.blade.php', $__blaze->compiledPath.'/1c0c1d271d648cc0afbe89360904d536.php'); ?>
<?php if (isset($__slots1c0c1d271d648cc0afbe89360904d536)) {
                $__slotsStack1c0c1d271d648cc0afbe89360904d536[] = $__slots1c0c1d271d648cc0afbe89360904d536;
            } ?>
<?php if (isset($__attrs1c0c1d271d648cc0afbe89360904d536)) {
                $__attrsStack1c0c1d271d648cc0afbe89360904d536[] = $__attrs1c0c1d271d648cc0afbe89360904d536;
            } ?>
<?php $__attrs1c0c1d271d648cc0afbe89360904d536 = ['kbd' => $kbd]; ?>
<?php $__slots1c0c1d271d648cc0afbe89360904d536 = []; ?>
<?php $__blaze->pushData($__attrs1c0c1d271d648cc0afbe89360904d536); ?>
<?php ob_start(); ?><?php echo e($content); ?><?php $__slots1c0c1d271d648cc0afbe89360904d536['slot'] = new ComponentSlot(trim(ob_get_clean()), []); ?>
<?php $__blaze->pushSlots($__slots1c0c1d271d648cc0afbe89360904d536); ?>
<?php _1c0c1d271d648cc0afbe89360904d536($__blaze, $__attrs1c0c1d271d648cc0afbe89360904d536, $__slots1c0c1d271d648cc0afbe89360904d536, ['kbd'], [], $__this ?? (isset($this) ? $this : null)); ?>
<?php if (! empty($__slotsStack1c0c1d271d648cc0afbe89360904d536)) {
                $__slots1c0c1d271d648cc0afbe89360904d536 = array_pop($__slotsStack1c0c1d271d648cc0afbe89360904d536);
            } ?>
<?php if (! empty($__attrsStack1c0c1d271d648cc0afbe89360904d536)) {
                $__attrs1c0c1d271d648cc0afbe89360904d536 = array_pop($__attrsStack1c0c1d271d648cc0afbe89360904d536);
            } ?>
<?php $__blaze->popData(); ?>
        <?php } ?>
    </ui-dropdown>
<?php } else { ?>
    <ui-tooltip position="<?php echo e($position); ?> <?php echo e($align); ?>" <?php echo e($attributes); ?> data-flux-tooltip <?php if ($interactive) { ?> interactive <?php } ?>>
        <?php echo e($slot); ?>


        <?php if ($content !== null) { ?>
            <?php $__blaze->ensureRequired('/var/www/html/mediction/otto.mediction.id/vendor/livewire/flux/src/../stubs/resources/views/flux/tooltip/content.blade.php', $__blaze->compiledPath.'/1c0c1d271d648cc0afbe89360904d536.php'); ?>
<?php if (isset($__slots1c0c1d271d648cc0afbe89360904d536)) {
                $__slotsStack1c0c1d271d648cc0afbe89360904d536[] = $__slots1c0c1d271d648cc0afbe89360904d536;
            } ?>
<?php if (isset($__attrs1c0c1d271d648cc0afbe89360904d536)) {
                $__attrsStack1c0c1d271d648cc0afbe89360904d536[] = $__attrs1c0c1d271d648cc0afbe89360904d536;
            } ?>
<?php $__attrs1c0c1d271d648cc0afbe89360904d536 = ['kbd' => $kbd]; ?>
<?php $__slots1c0c1d271d648cc0afbe89360904d536 = []; ?>
<?php $__blaze->pushData($__attrs1c0c1d271d648cc0afbe89360904d536); ?>
<?php ob_start(); ?><?php echo e($content); ?><?php $__slots1c0c1d271d648cc0afbe89360904d536['slot'] = new ComponentSlot(trim(ob_get_clean()), []); ?>
<?php $__blaze->pushSlots($__slots1c0c1d271d648cc0afbe89360904d536); ?>
<?php _1c0c1d271d648cc0afbe89360904d536($__blaze, $__attrs1c0c1d271d648cc0afbe89360904d536, $__slots1c0c1d271d648cc0afbe89360904d536, ['kbd'], [], $__this ?? (isset($this) ? $this : null)); ?>
<?php if (! empty($__slotsStack1c0c1d271d648cc0afbe89360904d536)) {
                $__slots1c0c1d271d648cc0afbe89360904d536 = array_pop($__slotsStack1c0c1d271d648cc0afbe89360904d536);
            } ?>
<?php if (! empty($__attrsStack1c0c1d271d648cc0afbe89360904d536)) {
                $__attrs1c0c1d271d648cc0afbe89360904d536 = array_pop($__attrsStack1c0c1d271d648cc0afbe89360904d536);
            } ?>
<?php $__blaze->popData(); ?>
        <?php } ?>
    </ui-tooltip>
<?php } ?>
<?php
        echo ltrim(ob_get_clean());
}
} ?><?php /**PATH /var/www/html/mediction/otto.mediction.id/vendor/livewire/flux/stubs/resources/views/flux/tooltip/index.blade.php ENDPATH**/ ?>