<?php

use Illuminate\View\ComponentAttributeBag;
use Illuminate\View\ComponentSlot;
use Livewire\Blaze\Runtime\BlazeAttributeBag;

if (! function_exists('_70351b0ba20b4d9fe3c40e55fadc75c6')) {
    function _70351b0ba20b4d9fe3c40e55fadc75c6($__blaze, $__data = [], $__slots = [], $__bound = [], $__keys = [], $__this = null)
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


<?php $srOnly = $srOnly ??= $attributes->pluck('sr-only'); ?>

<?php
        $__defaults = [
            'srOnly' => null,
        ];
        $srOnly ??= $attributes['sr-only'] ?? $attributes['srOnly'] ?? $__defaults['srOnly'];
        unset($attributes['srOnly'], $attributes['sr-only']);
        unset($__defaults);
        ?>

<?php
        $classes = Flux::classes()
            ->add('text-sm text-zinc-500 dark:text-white/60')
            ->add($srOnly ? 'sr-only' : '');
        ?>

<ui-description <?php echo e($attributes->class($classes)); ?> data-flux-description>
    <?php echo e($slot); ?>

</ui-description>
<?php
        echo ltrim(ob_get_clean());
}
} ?><?php /**PATH /var/www/html/mediction/ravedental.mediction.id/vendor/livewire/flux/stubs/resources/views/flux/description.blade.php ENDPATH**/ ?>