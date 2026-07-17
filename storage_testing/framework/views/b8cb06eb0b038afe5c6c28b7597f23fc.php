<?php

use Illuminate\View\ComponentAttributeBag;
use Illuminate\View\ComponentSlot;
use Livewire\Blaze\Runtime\BlazeAttributeBag;

if (! function_exists('_b8cb06eb0b038afe5c6c28b7597f23fc')) {
    function _b8cb06eb0b038afe5c6c28b7597f23fc($__blaze, $__data = [], $__slots = [], $__bound = [], $__keys = [], $__this = null)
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
        $__awareDefaults = ['animate' => null];
        $animate = $__blaze->getConsumableData('animate', $__awareDefaults['animate']);
        unset($attributes['animate']);
        unset($__awareDefaults);
        ?>

<?php
        $__defaults = [
            'animate' => null,
        ];
        $animate ??= $attributes['animate'] ?? $__defaults['animate'];
        unset($attributes['animate']);
        unset($__defaults);
        ?>

<?php
            $classes = Flux::classes()
                ->add('[:where(&)]:h-4 [:where(&)]:rounded-md [:where(&)]:bg-zinc-400/20')
                ->add(match ($animate) {
                    'shimmer' => [
                        'relative before:absolute before:inset-0 before:-translate-x-full',
                        'overflow-hidden isolate',
                        '[:where(&)]:[--flux-shimmer-color:white]',
                        'dark:[:where(&)]:[--flux-shimmer-color:var(--color-zinc-900)]',
                        'before:z-10 before:animate-[flux-shimmer_2s_infinite]',
                        'before:bg-gradient-to-r before:from-transparent before:via-[var(--flux-shimmer-color)]/50 dark:before:via-[var(--flux-shimmer-color)]/50 before:to-transparent',
                    ],
                    'pulse' => 'animate-pulse',
                    default => '',
                });
        ?>

<div <?php echo e($attributes->class($classes)); ?> data-flux-skeleton>
    <?php echo e($slot); ?>

</div><?php
        echo ltrim(ob_get_clean());
    }
} ?><?php /**PATH /var/www/html/mediction/ravedental.mediction.id/vendor/livewire/flux/stubs/resources/views/flux/skeleton/index.blade.php ENDPATH**/ ?>