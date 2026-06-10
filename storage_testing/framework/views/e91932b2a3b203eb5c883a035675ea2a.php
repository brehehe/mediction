<?php

use Illuminate\View\ComponentAttributeBag;
use Illuminate\View\ComponentSlot;
use Livewire\Blaze\Runtime\BlazeAttributeBag;

if (! function_exists('_e91932b2a3b203eb5c883a035675ea2a')) {
    function _e91932b2a3b203eb5c883a035675ea2a($__blaze, $__data = [], $__slots = [], $__bound = [], $__keys = [], $__this = null)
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
            'sticky' => null,
        ];
        $sticky ??= $attributes['sticky'] ?? $__defaults['sticky'];
        unset($attributes['sticky']);
        unset($__defaults);
        ?>

<?php
        $classes = Flux::classes('[grid-area:aside]');

        if ($sticky) {
            $attributes = $attributes->merge([
                'x-data' => '',
                'x-bind:style' => '{ position: \'sticky\', top: $el.offsetTop + \'px\', \'max-height\': \'calc(100dvh - \' + $el.offsetTop + \'px)\' }',
                'class' => 'max-h-[100vh] overflow-y-auto',
            ]);
        }
        ?>

<div <?php echo e($attributes->class($classes)); ?> data-flux-aside>
    <?php echo e($slot); ?>

</div>
<?php
        echo ltrim(ob_get_clean());
}
} ?><?php /**PATH /var/www/html/mediction/otto.mediction.id/vendor/livewire/flux/stubs/resources/views/flux/aside.blade.php ENDPATH**/ ?>