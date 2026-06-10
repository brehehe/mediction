<?php

use Illuminate\View\ComponentAttributeBag;
use Illuminate\View\ComponentSlot;
use Livewire\Blaze\Runtime\BlazeAttributeBag;

if (! function_exists('__81eb6e58e9d94f0db143ad7d74ac94ce')) {
    function __81eb6e58e9d94f0db143ad7d74ac94ce($__blaze, $__data = [], $__slots = [], $__bound = [], $__keys = [], $__this = null)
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


<?php $iconVariant ??= $attributes->pluck('icon:variant'); ?>

<?php
        $__defaults = [
            'iconVariant' => 'mini',
            'icon' => null,
        ];
        $iconVariant ??= $attributes['icon-variant'] ?? $attributes['iconVariant'] ?? $__defaults['iconVariant'];
        unset($attributes['iconVariant'], $attributes['icon-variant']);
        $icon ??= $attributes['icon'] ?? $__defaults['icon'];
        unset($attributes['icon']);
        unset($__defaults);
        ?>

<?php
            $classes = Flux::classes()
                ->add('flex items-center gap-2 text-sm font-medium');

        $iconClasses = Flux::classes()
            ->add('inline-block size-5 text-[var(--callout-icon)] dark:text-[var(--callout-icon)]')
            ->add($attributes->pluck('class:icon'));
        ?>

<div <?php echo e($attributes->class($classes)); ?> data-slot="heading">
    <?php if (is_string($icon) && $icon !== '') { ?>
        <?php $__blaze->ensureRequired('/var/www/html/mediction/otto.mediction.id/vendor/livewire/flux/src/../stubs/resources/views/flux/icon/index.blade.php', $__blaze->compiledPath.'/170a48480342b5ebcd5f1f0cde3a4d58.php'); ?>
<?php $__blaze->pushData(['icon' => $icon, 'variant' => $iconVariant, 'class' => $iconClasses]); ?>
<?php __170a48480342b5ebcd5f1f0cde3a4d58($__blaze, ['icon' => $icon, 'variant' => $iconVariant, 'class' => $iconClasses], [], ['icon', 'variant', 'class'], [], $__this ?? (isset($this) ? $this : null)); ?>
<?php $__blaze->popData(); ?>
    <?php } elseif ($icon) { ?>
        <?php echo e($icon); ?>

    <?php } ?>

    <?php echo e($slot); ?>

</div>
<?php
        echo $__blaze->processPassthroughContent('ltrim', ltrim(ob_get_clean()));
}
} ?><?php /**PATH /var/www/html/mediction/otto.mediction.id/vendor/livewire/flux/src/../stubs/resources/views/flux/callout/heading.blade.php ENDPATH**/ ?>