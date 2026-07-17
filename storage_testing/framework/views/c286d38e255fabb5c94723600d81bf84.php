<?php

use Illuminate\View\ComponentAttributeBag;
use Livewire\Blaze\Memoizer\Memo;
use Livewire\Blaze\Runtime\BlazeAttributeBag;

if (! function_exists('_c286d38e255fabb5c94723600d81bf84')) {
    function _c286d38e255fabb5c94723600d81bf84($__blaze, $__data = [], $__slots = [], $__bound = [], $__keys = [], $__this = null)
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


<?php $iconVariant ??= $attributes->pluck('icon:variant'); ?>

<?php
        $__defaults = [
            'iconVariant' => 'micro',
            'icon' => 'x-mark',
        ];
        $iconVariant ??= $attributes['icon-variant'] ?? $attributes['iconVariant'] ?? $__defaults['iconVariant'];
        unset($attributes['iconVariant'], $attributes['icon-variant']);
        $icon ??= $attributes['icon'] ?? $__defaults['icon'];
        unset($attributes['icon']);
        unset($__defaults);
        ?>

<?php
        // When using the outline icon variant, we need to size it down to match the default icon sizes...
        $iconClasses = Flux::classes()->add($iconVariant === 'outline' ? 'size-4' : '');

        $classes = Flux::classes()
            ->add('p-1 -my-1 -me-1 opacity-50 hover:opacity-100');
        ?>

<button type="button" <?php echo e($attributes->class($classes)); ?> data-flux-badge-close>
    <?php if (is_string($icon) && $icon !== '') { ?>
        <?php $blaze_memoized_key = Memo::key('flux::icon', ['icon' => $icon, 'variant' => $iconVariant, 'class' => $iconClasses]); ?><?php if ($blaze_memoized_key !== null && Memo::has($blaze_memoized_key)) { ?><?php echo Memo::get($blaze_memoized_key); ?><?php } else { ?><?php ob_start(); ?><?php $__blaze->ensureRequired('/var/www/html/mediction/ravedental.mediction.id/vendor/livewire/flux/src/../stubs/resources/views/flux/icon/index.blade.php', $__blaze->compiledPath.'/e2082cfbfe2a1acc92e9b6dfd7865b0a.php'); ?>
<?php $__blaze->pushData(['icon' => $icon, 'variant' => $iconVariant, 'class' => $iconClasses]); ?>
<?php _e2082cfbfe2a1acc92e9b6dfd7865b0a($__blaze, ['icon' => $icon, 'variant' => $iconVariant, 'class' => $iconClasses], [], ['icon', 'variant', 'class'], [], $__this ?? (isset($this) ? $this : null)); ?>
<?php $__blaze->popData(); ?><?php $blaze_memoized_html = ob_get_clean(); ?><?php if ($blaze_memoized_key !== null) {
            Memo::put($blaze_memoized_key, $blaze_memoized_html);
        } ?><?php echo $blaze_memoized_html; ?><?php } ?>
    <?php } else { ?>
        <?php echo e($icon); ?>

    <?php } ?>
</button>
<?php
echo ltrim(ob_get_clean());
    }
} ?><?php /**PATH /var/www/html/mediction/ravedental.mediction.id/vendor/livewire/flux/stubs/resources/views/flux/badge/close.blade.php ENDPATH**/ ?>