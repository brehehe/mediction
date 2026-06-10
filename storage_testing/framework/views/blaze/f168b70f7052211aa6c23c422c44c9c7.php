<?php

use Illuminate\View\ComponentAttributeBag;
use Livewire\Blaze\Runtime\BlazeAttributeBag;

if (! function_exists('__f168b70f7052211aa6c23c422c44c9c7')) {
    function __f168b70f7052211aa6c23c422c44c9c7($__blaze, $__data = [], $__slots = [], $__bound = [], $__keys = [], $__this = null)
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

<?php $__blaze->ensureRequired('/var/www/html/mediction/otto.mediction.id/vendor/livewire/flux/src/../stubs/resources/views/flux/input/index.blade.php', $__blaze->compiledPath.'/f518890e846e845edf5d0c3ea26d961f.php'); ?>
<?php $__blaze->pushData(['attributes' => $attributes]); ?>
<?php __f518890e846e845edf5d0c3ea26d961f($__blaze, ['attributes' => $attributes], [], ['attributes'], [], $__this ?? (isset($this) ? $this : null)); ?>
<?php $__blaze->popData(); ?><?php
        echo $__blaze->processPassthroughContent('ltrim', ltrim(ob_get_clean()));
}
} ?><?php /**PATH /var/www/html/mediction/otto.mediction.id/vendor/livewire/flux/src/../stubs/resources/views/flux/otp/input.blade.php ENDPATH**/ ?>