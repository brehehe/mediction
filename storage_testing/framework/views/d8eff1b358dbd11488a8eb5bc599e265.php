<?php

use Illuminate\View\ComponentAttributeBag;
use Livewire\Blaze\Memoizer\Memo;
use Livewire\Blaze\Runtime\BlazeAttributeBag;

if (! function_exists('_d8eff1b358dbd11488a8eb5bc599e265')) {
    function _d8eff1b358dbd11488a8eb5bc599e265($__blaze, $__data = [], $__slots = [], $__bound = [], $__keys = [], $__this = null)
    {
        $__env = $__blaze->env;
        $errors = $__blaze->errors;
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
            'icon' => 'exclamation-triangle',
            'bag' => 'default',
            'message' => null,
            'deep' => true,
            'nested' => true,
            'name' => null,
        ];
        $icon ??= $attributes['icon'] ?? $__defaults['icon'];
        unset($attributes['icon']);
        $bag ??= $attributes['bag'] ?? $__defaults['bag'];
        unset($attributes['bag']);
        $message ??= $attributes['message'] ?? $__defaults['message'];
        unset($attributes['message']);
        $deep ??= $attributes['deep'] ?? $__defaults['deep'];
        unset($attributes['deep']);
        $nested ??= $attributes['nested'] ?? $__defaults['nested'];
        unset($attributes['nested']);
        $name ??= $attributes['name'] ?? $__defaults['name'];
        unset($attributes['name']);
        unset($__defaults);
        ?>

<?php
        $errorBag = $errors->getBag($bag);
        $message ??= $name ? $errorBag->first($name) : null;

        // Backwards compatibility...
        if ($nested === false) {
            $deep = false;
        }

        if ($name && (is_null($message) || $message === '') && filter_var($deep, FILTER_VALIDATE_BOOLEAN, FILTER_NULL_ON_FAILURE) !== false) {
            $message = $errorBag->first($name.'.*');
        }

        $classes = Flux::classes('mt-3 text-sm font-medium text-red-500 dark:text-red-400')
            ->add($message ? '' : 'hidden');
        ?>

<div role="alert" aria-live="polite" aria-atomic="true" <?php echo e($attributes->class($classes)); ?> data-flux-error>
    <?php if ($message) { ?>
        <?php if ($icon) { ?>
            <?php $blaze_memoized_key = Memo::key('flux::icon', ['name' => $icon, 'variant' => 'mini', 'class' => 'inline']); ?><?php if ($blaze_memoized_key !== null && Memo::has($blaze_memoized_key)) { ?><?php echo Memo::get($blaze_memoized_key); ?><?php } else { ?><?php ob_start(); ?><?php $__blaze->ensureRequired('/var/www/html/mediction/ravedental.mediction.id/vendor/livewire/flux/src/../stubs/resources/views/flux/icon/index.blade.php', $__blaze->compiledPath.'/e2082cfbfe2a1acc92e9b6dfd7865b0a.php'); ?>
<?php $__blaze->pushData(['name' => $icon, 'variant' => 'mini', 'class' => 'inline']); ?>
<?php _e2082cfbfe2a1acc92e9b6dfd7865b0a($__blaze, ['name' => $icon, 'variant' => 'mini', 'class' => 'inline'], [], ['name'], [], $__this ?? (isset($this) ? $this : null)); ?>
<?php $__blaze->popData(); ?><?php $blaze_memoized_html = ob_get_clean(); ?><?php if ($blaze_memoized_key !== null) {
                Memo::put($blaze_memoized_key, $blaze_memoized_html);
            } ?><?php echo $blaze_memoized_html; ?><?php } ?>
        <?php } ?>

        <?php echo e($message); ?>

    <?php } ?>
</div>
<?php
echo ltrim(ob_get_clean());
    }
} ?><?php /**PATH /var/www/html/mediction/ravedental.mediction.id/vendor/livewire/flux/src/../stubs/resources/views/flux/error.blade.php ENDPATH**/ ?>