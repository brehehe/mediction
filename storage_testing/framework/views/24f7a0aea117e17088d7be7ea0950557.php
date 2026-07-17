<?php

use Illuminate\View\ComponentAttributeBag;
use Illuminate\View\ComponentSlot;
use Livewire\Blaze\Runtime\BlazeAttributeBag;

if (! function_exists('_24f7a0aea117e17088d7be7ea0950557')) {
    function _24f7a0aea117e17088d7be7ea0950557($__blaze, $__data = [], $__slots = [], $__bound = [], $__keys = [], $__this = null)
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
            'position' => 'bottom',
            'align' => 'start',
        ];
        $position ??= $attributes['position'] ?? $__defaults['position'];
        unset($attributes['position']);
        $align ??= $attributes['align'] ?? $__defaults['align'];
        unset($attributes['align']);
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

<ui-dropdown position="<?php echo e($position); ?> <?php echo e($align); ?>" <?php echo e($attributes); ?> data-flux-dropdown>
    <?php echo e($slot); ?>

</ui-dropdown>
<?php
        echo ltrim(ob_get_clean());
}
} ?><?php /**PATH /var/www/html/mediction/ravedental.mediction.id/vendor/livewire/flux/stubs/resources/views/flux/dropdown.blade.php ENDPATH**/ ?>