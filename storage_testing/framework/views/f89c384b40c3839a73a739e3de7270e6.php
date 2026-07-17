<?php

use Illuminate\View\ComponentAttributeBag;
use Livewire\Blaze\Runtime\BlazeAttributeBag;

if (! function_exists('_f89c384b40c3839a73a739e3de7270e6')) {
    function _f89c384b40c3839a73a739e3de7270e6($__blaze, $__data = [], $__slots = [], $__bound = [], $__keys = [], $__this = null)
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


<?php $__blaze->ensureRequired('/var/www/html/mediction/ravedental.mediction.id/vendor/livewire/flux/src/../stubs/resources/views/flux/button/index.blade.php', $__blaze->compiledPath.'/3be12dc0e891ecfb95578d4313f52d91.php'); ?>
<?php $__blaze->pushData(['attributes' => $attributes->class('shrink-0'), 'variant' => 'subtle', 'square' => true, 'xData' => true, 'xOn:click' => '$dispatch(\'flux-sidebar-toggle\')', 'ariaLabel' => e(__('Toggle sidebar')), 'dataFluxSidebarToggle' => true]); ?>
<?php _3be12dc0e891ecfb95578d4313f52d91($__blaze, ['attributes' => $attributes->class('shrink-0'), 'variant' => 'subtle', 'square' => true, 'xData' => true, 'xOn:click' => '$dispatch(\'flux-sidebar-toggle\')', 'ariaLabel' => e(__('Toggle sidebar')), 'dataFluxSidebarToggle' => true], [], ['attributes', 'square', 'xData', 'dataFluxSidebarToggle'], ['xData' => 'x-data', 'xOn:click' => 'x-on:click', 'ariaLabel' => 'aria-label', 'dataFluxSidebarToggle' => 'data-flux-sidebar-toggle'], $__this ?? (isset($this) ? $this : null)); ?>
<?php $__blaze->popData(); ?>
<?php
        echo ltrim(ob_get_clean());
    }
} ?><?php /**PATH /var/www/html/mediction/ravedental.mediction.id/vendor/livewire/flux/stubs/resources/views/flux/sidebar/toggle.blade.php ENDPATH**/ ?>