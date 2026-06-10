<?php

use Illuminate\View\ComponentAttributeBag;
use Illuminate\View\ComponentSlot;
use Livewire\Blaze\Runtime\BlazeAttributeBag;

if (! function_exists('__d0ddad39f9d290cb8f1b2d104746ccf2')) {
    function __d0ddad39f9d290cb8f1b2d104746ccf2($__blaze, $__data = [], $__slots = [], $__bound = [], $__keys = [], $__this = null)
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
            'size' => 'base',
        ];
        $size ??= $attributes['size'] ?? $__defaults['size'];
        unset($attributes['size']);
        unset($__defaults);
        ?>

<?php
        $classes = Flux::classes()
            ->add(match ($size) {
                'xl' => 'text-lg',
                'lg' => 'text-base',
                default => 'text-sm',
                'sm' => 'text-xs',
            })
            ->add('[:where(&)]:text-zinc-500 [:where(&)]:dark:text-white/70');
        ?>

<div <?php echo e($attributes->class($classes)); ?> data-flux-subheading>
    <?php echo e($slot); ?>

</div>
<?php
        echo $__blaze->processPassthroughContent('ltrim', ltrim(ob_get_clean()));
}
} ?><?php /**PATH /var/www/html/mediction/otto.mediction.id/vendor/livewire/flux/src/../stubs/resources/views/flux/subheading.blade.php ENDPATH**/ ?>