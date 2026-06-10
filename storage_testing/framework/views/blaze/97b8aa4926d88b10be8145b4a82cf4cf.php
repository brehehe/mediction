<?php

use Illuminate\View\ComponentAttributeBag;
use Livewire\Blaze\Runtime\BlazeAttributeBag;

if (! function_exists('__97b8aa4926d88b10be8145b4a82cf4cf')) {
    function __97b8aa4926d88b10be8145b4a82cf4cf($__blaze, $__data = [], $__slots = [], $__bound = [], $__keys = [], $__this = null)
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
        $classes = Flux::classes()
            ->add('shrink-0 size-[1.125rem] rounded-[.3rem] flex justify-center items-center')
            ->add('text-sm text-zinc-700 dark:text-zinc-800')
            ->add('shadow-xs [ui-checkbox[disabled]_&]:opacity-75 [ui-checkbox[data-checked][disabled]_&]:opacity-50 [ui-checkbox[disabled]_&]:shadow-none [ui-checkbox[data-checked]_&]:shadow-none [ui-checkbox[data-indeterminate]_&]:shadow-none')
            ->add('[ui-checkbox[data-checked]:not([data-indeterminate])_&>svg:first-child]:block [ui-checkbox[data-indeterminate]_&>svg:last-child]:block')
            ->add([
                'border',
                'border-zinc-300 dark:border-white/10',
                '[ui-checkbox[disabled]_&]:border-zinc-200 dark:[ui-checkbox[disabled]_&]:border-white/5',
                '[ui-checkbox[data-checked]_&]:border-transparent [ui-checkbox[data-indeterminate]_&]:border-transparent',
                '[ui-checkbox[disabled][data-checked]_&]:border-transparent [ui-checkbox[disabled][data-indeterminate]_&]:border-transparent',
                '[print-color-adjust:exact]',
            ])
            ->add([
                'bg-white dark:bg-white/10',
                '[ui-checkbox[data-checked]_&]:bg-[var(--color-accent)]',
                'hover:[ui-checkbox[data-checked]_&]:bg-(--color-accent)',
                'focus:[ui-checkbox[data-checked]_&]:bg-(--color-accent)',
                '[ui-checkbox[data-indeterminate]_&]:bg-[var(--color-accent)]',
                'hover:[ui-checkbox[data-indeterminate]_&]:bg-(--color-accent)',
                'focus:[ui-checkbox[data-indeterminate]_&]:bg-(--color-accent)',
            ]);
        ?>

<div <?php echo e($attributes->class($classes)); ?> data-flux-checkbox-indicator>
    <?php $__blaze->ensureRequired('/var/www/html/mediction/otto.mediction.id/vendor/livewire/flux/src/../stubs/resources/views/flux/icon/check.blade.php', $__blaze->compiledPath.'/e3327ef664fc2583c9ac54261e96c3aa.php'); ?>
<?php $__blaze->pushData(['variant' => 'micro', 'class' => 'hidden text-[var(--color-accent-foreground)]']); ?>
<?php __e3327ef664fc2583c9ac54261e96c3aa($__blaze, ['variant' => 'micro', 'class' => 'hidden text-[var(--color-accent-foreground)]'], [], [], [], $__this ?? (isset($this) ? $this : null)); ?>
<?php $__blaze->popData(); ?>
    <?php $__blaze->ensureRequired('/var/www/html/mediction/otto.mediction.id/vendor/livewire/flux/src/../stubs/resources/views/flux/icon/minus.blade.php', $__blaze->compiledPath.'/06c2318322e6bcbd219566c5cefaef93.php'); ?>
<?php $__blaze->pushData(['variant' => 'micro', 'class' => 'hidden text-[var(--color-accent-foreground)]']); ?>
<?php __06c2318322e6bcbd219566c5cefaef93($__blaze, ['variant' => 'micro', 'class' => 'hidden text-[var(--color-accent-foreground)]'], [], [], [], $__this ?? (isset($this) ? $this : null)); ?>
<?php $__blaze->popData(); ?>
</div>
<?php
        echo $__blaze->processPassthroughContent('ltrim', ltrim(ob_get_clean()));
}
} ?><?php /**PATH /var/www/html/mediction/otto.mediction.id/vendor/livewire/flux/src/../stubs/resources/views/flux/checkbox/indicator.blade.php ENDPATH**/ ?>