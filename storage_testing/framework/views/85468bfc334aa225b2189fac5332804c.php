<?php

use Illuminate\View\ComponentAttributeBag;
use Livewire\Blaze\Runtime\BlazeAttributeBag;

if (! function_exists('_85468bfc334aa225b2189fac5332804c')) {
    function _85468bfc334aa225b2189fac5332804c($__blaze, $__data = [], $__slots = [], $__bound = [], $__keys = [], $__this = null)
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


<?php $__blaze->ensureRequired('/var/www/html/mediction/ravedental.mediction.id/vendor/livewire/flux/src/../stubs/resources/views/flux/checkbox/index.blade.php', $__blaze->compiledPath.'/67a3e9449a0e00f725b804d4bbf5209f.php'); ?>
<?php $__blaze->pushData(['all' => true, 'attributes' => $attributes]); ?>
<?php _67a3e9449a0e00f725b804d4bbf5209f($__blaze, ['all' => true, 'attributes' => $attributes], [], ['all', 'attributes'], [], $__this ?? (isset($this) ? $this : null)); ?>
<?php $__blaze->popData(); ?>
<?php
        echo ltrim(ob_get_clean());
    }
} ?><?php /**PATH /var/www/html/mediction/ravedental.mediction.id/vendor/livewire/flux/stubs/resources/views/flux/checkbox/all.blade.php ENDPATH**/ ?>