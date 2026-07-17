<?php

use Illuminate\View\ComponentAttributeBag;
use Illuminate\View\ComponentSlot;
use Livewire\Blaze\Runtime\BlazeAttributeBag;

if (! function_exists('_80a6d43193352433f357e4fdd0dbcf27')) {
    function _80a6d43193352433f357e4fdd0dbcf27($__blaze, $__data = [], $__slots = [], $__bound = [], $__keys = [], $__this = null)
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
            'scrollable' => false,
            'variant' => null,
        ];
        $scrollable ??= $attributes['scrollable'] ?? $__defaults['scrollable'];
        unset($attributes['scrollable']);
        $variant ??= $attributes['variant'] ?? $__defaults['variant'];
        unset($attributes['variant']);
        unset($__defaults);
        ?>

<?php
        $classes = Flux::classes()
            ->add('flex items-center gap-1 py-3')
            ->add($scrollable ? ['overflow-x-auto overflow-y-hidden'] : []);
        ?>

<nav <?php echo e($attributes->class($classes)); ?> data-flux-navbar>
    <?php echo e($slot); ?>

</nav>
<?php
        echo ltrim(ob_get_clean());
}
} ?><?php /**PATH /var/www/html/mediction/ravedental.mediction.id/vendor/livewire/flux/stubs/resources/views/flux/navbar/index.blade.php ENDPATH**/ ?>