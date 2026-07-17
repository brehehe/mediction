<?php

use Illuminate\View\ComponentAttributeBag;
use Illuminate\View\ComponentSlot;
use Livewire\Blaze\Runtime\BlazeAttributeBag;

if (! function_exists('_86c40dd83e9745bf0765b6b9b94ac525')) {
    function _86c40dd83e9745bf0765b6b9b94ac525($__blaze, $__data = [], $__slots = [], $__bound = [], $__keys = [], $__this = null)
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
            'container' => null,
        ];
        $container ??= $attributes['container'] ?? $__defaults['container'];
        unset($attributes['container']);
        unset($__defaults);
        ?>

<?php
        $classes = Flux::classes('[grid-area:main]')
            ->add('p-6 lg:p-8')
            ->add('[[data-flux-container]_&]:px-0') // If there is a wrapping container, let IT handle the x padding...
            ->add($container ? 'mx-auto w-full [:where(&)]:max-w-7xl' : '');
        ?>

<div <?php echo e($attributes->class($classes)); ?> data-flux-main>
    <?php echo e($slot); ?>

</div>
<?php
        echo ltrim(ob_get_clean());
}
} ?><?php /**PATH /var/www/html/mediction/ravedental.mediction.id/vendor/livewire/flux/stubs/resources/views/flux/main.blade.php ENDPATH**/ ?>