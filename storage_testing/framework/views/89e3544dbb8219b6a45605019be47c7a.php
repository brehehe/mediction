<?php

use Illuminate\View\ComponentAttributeBag;
use Livewire\Blaze\Runtime\BlazeAttributeBag;

if (! function_exists('_89e3544dbb8219b6a45605019be47c7a')) {
    function _89e3544dbb8219b6a45605019be47c7a($__blaze, $__data = [], $__slots = [], $__bound = [], $__keys = [], $__this = null)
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


<?php
        $__awareDefaults = ['mode' => 'numeric', 'private' => false];
        $mode = $__blaze->getConsumableData('mode', $__awareDefaults['mode']);
        unset($attributes['mode']);
        $private = $__blaze->getConsumableData('private', $__awareDefaults['private']);
        unset($attributes['private']);
        unset($__awareDefaults);
        ?>

<?php
            $attributes = $attributes
                ->merge([
                    'class' => 'w-8! grow-0 has-focus-within:z-10',
                    'class:input' => 'px-0! py-3 text-center disabled:opacity-75 disabled:shadow-xs! dark:disabled:shadow-none!',
                ])
                ->merge(['data-flux-otp-input' => '']);

        if ($mode == 'numeric') {
            $attributes = $attributes->merge(['inputmode' => 'numeric']);
        }

        if ($private) {
            $attributes = $attributes->merge(['type' => 'password']);
        }
        ?>

<?php $__blaze->ensureRequired('/var/www/html/mediction/ravedental.mediction.id/vendor/livewire/flux/src/../stubs/resources/views/flux/input/index.blade.php', $__blaze->compiledPath.'/e53e87f5f44eee5bdeb8b98ba8af5d78.php'); ?>
<?php $__blaze->pushData(['attributes' => $attributes]); ?>
<?php _e53e87f5f44eee5bdeb8b98ba8af5d78($__blaze, ['attributes' => $attributes], [], ['attributes'], [], $__this ?? (isset($this) ? $this : null)); ?>
<?php $__blaze->popData(); ?><?php
        echo ltrim(ob_get_clean());
}
} ?><?php /**PATH /var/www/html/mediction/ravedental.mediction.id/vendor/livewire/flux/stubs/resources/views/flux/otp/input.blade.php ENDPATH**/ ?>