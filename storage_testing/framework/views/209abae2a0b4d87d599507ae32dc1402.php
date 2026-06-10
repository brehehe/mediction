<?php

use Illuminate\View\ComponentAttributeBag;
use Illuminate\View\ComponentSlot;
use Livewire\Blaze\Runtime\BlazeAttributeBag;
use Livewire\Mechanisms\ExtendBlade\ExtendBlade;

if (! function_exists('_209abae2a0b4d87d599507ae32dc1402')) {
    function _209abae2a0b4d87d599507ae32dc1402($__blaze, $__data = [], $__slots = [], $__bound = [], $__keys = [], $__this = null)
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
            'container' => null,
        ];
        $sticky ??= $attributes['sticky'] ?? $__defaults['sticky'];
        unset($attributes['sticky']);
        $container ??= $attributes['container'] ?? $__defaults['container'];
        unset($attributes['container']);
        unset($__defaults);
        ?>

<?php
        $classes = Flux::classes('[grid-area:header]')
            ->add('z-10 min-h-14')
            ->add($container ? '' : 'flex items-center px-6 lg:px-8');

        if ($sticky) {
            $attributes = $attributes->merge([
                'x-data' => '',
                'x-bind:style' => '{ position: \'sticky\', top: $el.offsetTop + \'px\', \'max-height\': \'calc(100vh - \' + $el.offsetTop + \'px)\' }',
            ]);
        }
        ?>

<header <?php echo e($attributes->class($classes)); ?> data-flux-header>
    <?php if (ExtendBlade::isRenderingLivewireComponent()) { ?><!--[if BLOCK]><![endif]--><?php } ?><?php if ($container) { ?>
        <div class="mx-auto w-full h-full [:where(&)]:max-w-7xl px-6 lg:px-8 flex items-center">
            <?php echo e($slot); ?>

        </div>
    <?php } else { ?>
        <?php echo e($slot); ?>

    <?php } ?><?php if (ExtendBlade::isRenderingLivewireComponent()) { ?><!--[if ENDBLOCK]><![endif]--><?php } ?>
</header>
<?php
        echo ltrim(ob_get_clean());
}
} ?><?php /**PATH /var/www/html/mediction/otto.mediction.id/vendor/livewire/flux/stubs/resources/views/flux/header.blade.php ENDPATH**/ ?>