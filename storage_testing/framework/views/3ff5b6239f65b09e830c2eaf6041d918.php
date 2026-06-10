<?php

use Illuminate\View\ComponentAttributeBag;
use Illuminate\View\ComponentSlot;
use Livewire\Blaze\Runtime\BlazeAttributeBag;

if (! function_exists('_3ff5b6239f65b09e830c2eaf6041d918')) {
    function _3ff5b6239f65b09e830c2eaf6041d918($__blaze, $__data = [], $__slots = [], $__bound = [], $__keys = [], $__this = null)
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
            'paginate' => null,
        ];
        $paginate ??= $attributes['paginate'] ?? $__defaults['paginate'];
        unset($attributes['paginate']);
        unset($__defaults);
        ?>

<?php
        $classes = Flux::classes()
            ->add('[:where(&)]:min-w-full table-fixed border-separate border-spacing-0 isolate')
            ->add('text-zinc-800')
            // We want whitespace-nowrap for the table, but not for modals and dropdowns...
            ->add('whitespace-nowrap [&_dialog]:whitespace-normal [&_[popover]]:whitespace-normal');

        $containerClasses = Flux::classes()
            ->add('flex flex-col')
            ->add($attributes->pluck('container:class'));
        ?>

<div class="<?php echo e($containerClasses); ?>">
    <?php echo e($header ?? ''); ?>


    <ui-table-scroll-area class="overflow-auto">
        <table <?php echo e($attributes->class($classes)); ?> data-flux-table>
            <?php echo e($slot); ?>

        </table>
    </ui-table-scroll-area>

    <?php echo e($footer ?? ''); ?>


    <?php if ($paginate) { ?>
        <?php $paginationAttributes = Flux::attributesAfter('pagination:', $attributes, ['paginator' => $paginate, 'class' => 'shrink-0']); ?>
        <?php $__blaze->ensureRequired('/var/www/html/mediction/otto.mediction.id/vendor/livewire/flux/src/../stubs/resources/views/flux/pagination.blade.php', $__blaze->compiledPath.'/cce02589375030c47eaee3d38b61b2ce.php'); ?>
<?php $__blaze->pushData(['attributes' => $paginationAttributes]); ?>
<?php _cce02589375030c47eaee3d38b61b2ce($__blaze, ['attributes' => $paginationAttributes], [], ['attributes'], [], $__this ?? (isset($this) ? $this : null)); ?>
<?php $__blaze->popData(); ?>
    <?php } ?>
</div>
<?php
        echo ltrim(ob_get_clean());
}
} ?><?php /**PATH /var/www/html/mediction/otto.mediction.id/vendor/livewire/flux/stubs/resources/views/flux/table/index.blade.php ENDPATH**/ ?>