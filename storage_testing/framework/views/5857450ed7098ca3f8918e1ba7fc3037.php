<?php

use Illuminate\View\ComponentAttributeBag;
use Livewire\Blaze\Runtime\BlazeAttributeBag;

if (! function_exists('_5857450ed7098ca3f8918e1ba7fc3037')) {
    function _5857450ed7098ca3f8918e1ba7fc3037($__blaze, $__data = [], $__slots = [], $__bound = [], $__keys = [], $__this = null)
    {
        $__env = $__blaze->env;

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


<div <?php echo e($attributes->class('flex-1')); ?> data-flux-spacer></div>
<?php
        echo ltrim(ob_get_clean());
    }
} ?><?php /**PATH /var/www/html/mediction/ravedental.mediction.id/vendor/livewire/flux/stubs/resources/views/flux/spacer.blade.php ENDPATH**/ ?>