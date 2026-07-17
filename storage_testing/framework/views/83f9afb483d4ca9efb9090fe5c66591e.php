<?php

use Illuminate\View\ComponentAttributeBag;
use Illuminate\View\ComponentSlot;
use Livewire\Blaze\Runtime\BlazeAttributeBag;

if (! function_exists('_83f9afb483d4ca9efb9090fe5c66591e')) {
    function _83f9afb483d4ca9efb9090fe5c66591e($__blaze, $__data = [], $__slots = [], $__bound = [], $__keys = [], $__this = null)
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
        extract(Flux::forwardedAttributes($attributes, [
            'type',
            'href',
            'as',
        ]));
        ?>

<?php
        $__defaults = [
            'type' => 'button',
            'href' => null,
            'as' => null,
        ];
        $type ??= $attributes['type'] ?? $__defaults['type'];
        unset($attributes['type']);
        $href ??= $attributes['href'] ?? $__defaults['href'];
        unset($attributes['href']);
        $as ??= $attributes['as'] ?? $__defaults['as'];
        unset($attributes['as']);
        unset($__defaults);
        ?>

<?php if ($as === 'div' && ! $href) { ?>
    <div <?php echo e($attributes); ?>>
        <?php echo e($slot); ?>

    </div>
<?php } elseif ($as === 'a' || $href) { ?>
    
    <a href="<?php echo e($href); ?>" <?php echo e($attributes); ?>>
        <?php echo e($slot); ?>

    </a>
<?php } else { ?>
    <button <?php echo e($attributes->merge(['type' => $type])); ?>>
        <?php echo e($slot); ?>

    </button>
<?php } ?>
<?php
        echo ltrim(ob_get_clean());
}
} ?><?php /**PATH /var/www/html/mediction/ravedental.mediction.id/vendor/livewire/flux/stubs/resources/views/flux/button-or-link-pure.blade.php ENDPATH**/ ?>