<?php

use Illuminate\View\ComponentAttributeBag;
use Illuminate\View\ComponentSlot;
use Livewire\Blaze\Runtime\BlazeAttributeBag;

if (! function_exists('_4bc41825a41b66d4da6dff4a5f2bbc9a')) {
    function _4bc41825a41b66d4da6dff4a5f2bbc9a($__blaze, $__data = [], $__slots = [], $__bound = [], $__keys = [], $__this = null)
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
        $classes = Flux::classes([
            'flex items-center px-4 text-sm whitespace-nowrap',
            'text-zinc-800 dark:text-zinc-200',
            'bg-zinc-800/5 dark:bg-white/20',
            'border-zinc-200 dark:border-white/10',
            'rounded-s-lg',
            'border-s border-t border-b shadow-xs',
        ]);
        ?>

<div <?php echo e($attributes->class($classes)); ?> data-flux-input-group-prefix>
    <?php echo e($slot); ?>

</div>
<?php
        echo ltrim(ob_get_clean());
}
} ?><?php /**PATH /var/www/html/mediction/ravedental.mediction.id/vendor/livewire/flux/stubs/resources/views/flux/input/group/prefix.blade.php ENDPATH**/ ?>