<?php

use Illuminate\View\ComponentAttributeBag;
use Illuminate\View\ComponentSlot;
use Livewire\Blaze\Runtime\BlazeAttributeBag;

if (! function_exists('_2a5b4ffcede92dfc26e6ddae7ff15fb8')) {
    function _2a5b4ffcede92dfc26e6ddae7ff15fb8($__blaze, $__data = [], $__slots = [], $__bound = [], $__keys = [], $__this = null)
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
            'kbd' => null,
        ];
        $kbd ??= $attributes['kbd'] ?? $__defaults['kbd'];
        unset($attributes['kbd']);
        unset($__defaults);
        ?>

<?php
        $classes = Flux::classes([
            'relative py-2 px-2.5',
            'rounded-md',
            'text-xs text-white font-medium',
            'bg-zinc-800 dark:bg-zinc-700 dark:border dark:border-white/10',
            'p-0 overflow-visible',
        ]);
        ?>

<div popover="manual" <?php echo e($attributes->class($classes)); ?> data-flux-tooltip-content>
    <?php echo e($slot); ?>


    <?php if ($kbd) { ?>
        <span class="ps-1 text-zinc-300"><?php echo e($kbd); ?></span>
    <?php } ?>
</div>
<?php
        echo ltrim(ob_get_clean());
}
} ?><?php /**PATH /var/www/html/mediction/ravedental.mediction.id/vendor/livewire/flux/stubs/resources/views/flux/tooltip/content.blade.php ENDPATH**/ ?>