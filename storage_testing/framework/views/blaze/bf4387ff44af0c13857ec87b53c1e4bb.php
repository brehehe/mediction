<?php

use Illuminate\View\ComponentAttributeBag;
use Illuminate\View\ComponentSlot;
use Livewire\Blaze\Runtime\BlazeAttributeBag;

if (! function_exists('__bf4387ff44af0c13857ec87b53c1e4bb')) {
    function __bf4387ff44af0c13857ec87b53c1e4bb($__blaze, $__data = [], $__slots = [], $__bound = [], $__keys = [], $__this = null)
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
        $__defaults = [
            'size' => 'base',
            'accent' => false,
            'level' => null,
        ];
        $size ??= $attributes['size'] ?? $__defaults['size'];
        unset($attributes['size']);
        $accent ??= $attributes['accent'] ?? $__defaults['accent'];
        unset($attributes['accent']);
        $level ??= $attributes['level'] ?? $__defaults['level'];
        unset($attributes['level']);
        unset($__defaults);
        ?>

<?php
        $classes = Flux::classes()
            ->add('font-medium')
            ->add(match ($accent) {
                true => 'text-[var(--color-accent-content)]',
                default => '[:where(&)]:text-zinc-800 [:where(&)]:dark:text-white',
            })
            ->add(match ($size) {
                'xl' => 'text-2xl [&:has(+[data-flux-subheading])]:mb-2 [[data-flux-subheading]+&]:mt-2',
                'lg' => 'text-base [&:has(+[data-flux-subheading])]:mb-2 [[data-flux-subheading]+&]:mt-2',
                default => 'text-sm [&:has(+[data-flux-subheading])]:mb-2 [[data-flux-subheading]+&]:mt-2',
            });
        ?>

<?php switch ((int) $level) {
    case 1: ?>
        <h1 <?php echo e($attributes->class($classes)); ?> data-flux-heading><?php echo e($slot); ?></h1>

        <?php break; ?>
    <?php case 2: ?>
        <h2 <?php echo e($attributes->class($classes)); ?> data-flux-heading><?php echo e($slot); ?></h2>

        <?php break; ?>
    <?php case 3: ?>
        <h3 <?php echo e($attributes->class($classes)); ?> data-flux-heading><?php echo e($slot); ?></h3>

        <?php break; ?>
    <?php case 4: ?>
        <h4 <?php echo e($attributes->class($classes)); ?> data-flux-heading><?php echo e($slot); ?></h4>

        <?php break; ?>
    <?php default: ?>
        <div <?php echo e($attributes->class($classes)); ?> data-flux-heading><?php echo e($slot); ?></div>
<?php } ?>
<?php
        echo $__blaze->processPassthroughContent('ltrim', ltrim(ob_get_clean()));
}
} ?><?php /**PATH /var/www/html/mediction/otto.mediction.id/vendor/livewire/flux/src/../stubs/resources/views/flux/heading.blade.php ENDPATH**/ ?>