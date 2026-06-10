<?php

use Illuminate\Support\Arr;
use Illuminate\View\ComponentAttributeBag;
use Illuminate\View\ComponentSlot;
use Livewire\Blaze\Runtime\BlazeAttributeBag;
use Livewire\Mechanisms\ExtendBlade\ExtendBlade;

if (! function_exists('_41e541dd838c1d046f137b439c1ebd4a')) {
    function _41e541dd838c1d046f137b439c1ebd4a($__blaze, $__data = [], $__slots = [], $__bound = [], $__keys = [], $__this = null)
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
        $__defaults = [
            'name' => null,
            'align' => 'right',
            'checked' => null,
        ];
        $name ??= $attributes['name'] ?? $__defaults['name'];
        unset($attributes['name']);
        $align ??= $attributes['align'] ?? $__defaults['align'];
        unset($attributes['align']);
        $checked ??= $attributes['checked'] ?? $__defaults['checked'];
        unset($attributes['checked']);
        unset($__defaults);
        ?>

<?php
        // We only want to show the name attribute it has been set manually
        // but not if it has been set from the `wire:model` attribute...
        $showName = isset($name);
        if (! isset($name)) {
            $name = $attributes->whereStartsWith('wire:model')->first();
        }

        $classes = Flux::classes()
            ->add('group h-5 w-8 min-w-8 relative inline-flex items-center outline-offset-2')
            ->add('rounded-full')
            ->add('transition')
            ->add('bg-zinc-800/15 [&[disabled]]:opacity-50 dark:bg-transparent dark:border dark:border-white/20 dark:[&[disabled]]:border-white/10')
            ->add('[print-color-adjust:exact]')
            ->add([
                'data-checked:bg-(--color-accent)',
                'data-checked:border-0',
            ]);

        $indicatorClasses = Flux::classes()
            ->add('size-3.5')
            ->add('rounded-full')
            ->add('transition translate-x-[0.1875rem] dark:translate-x-[0.125rem] rtl:-translate-x-[0.1875rem] dark:rtl:-translate-x-[0.125rem]')
            ->add('bg-white')
            ->add([
                'group-data-checked:translate-x-[0.9375rem] rtl:group-data-checked:-translate-x-[0.9375rem]',
                // We have to add the dark variant of the `translate-x-[0.9375rem]` to ensure that if `.dark` is added to an element mid way
                // down the DOM instead of on the root HTML element, that the above `dark:translate-x-[0.125rem]` doesn't over ride it...
                'dark:group-data-checked:translate-x-[0.9375rem] dark:rtl:group-data-checked:-translate-x-[0.9375rem]',
                'group-data-checked:bg-(--color-accent-foreground)',
            ]);
        ?>

<?php if (ExtendBlade::isRenderingLivewireComponent()) { ?><!--[if BLOCK]><![endif]--><?php } ?><?php if ($align === 'left' || $align === 'start') { ?>
    <?php $__blaze->ensureRequired('/var/www/html/mediction/otto.mediction.id/vendor/livewire/flux/src/../stubs/resources/views/flux/with-inline-field.blade.php', $__blaze->compiledPath.'/5806d94e78bd00c4716ceb143c7374b9.php'); ?>
<?php if (isset($__slots5806d94e78bd00c4716ceb143c7374b9)) {
        $__slotsStack5806d94e78bd00c4716ceb143c7374b9[] = $__slots5806d94e78bd00c4716ceb143c7374b9;
    } ?>
<?php if (isset($__attrs5806d94e78bd00c4716ceb143c7374b9)) {
        $__attrsStack5806d94e78bd00c4716ceb143c7374b9[] = $__attrs5806d94e78bd00c4716ceb143c7374b9;
    } ?>
<?php $__attrs5806d94e78bd00c4716ceb143c7374b9 = ['attributes' => $attributes]; ?>
<?php $__slots5806d94e78bd00c4716ceb143c7374b9 = []; ?>
<?php $__blaze->pushData($__attrs5806d94e78bd00c4716ceb143c7374b9); ?>
<?php ob_start(); ?>
        <ui-switch <?php echo e($attributes->class($classes)); ?> <?php if ($showName) { ?> name="<?php echo e($name); ?>" <?php } ?> <?php if ($checked) { ?> checked data-checked <?php } ?> data-flux-control data-flux-switch>
            <span class="<?php echo e(Arr::toCssClasses($indicatorClasses)); ?>"></span>
        </ui-switch>
    <?php $__slots5806d94e78bd00c4716ceb143c7374b9['slot'] = new ComponentSlot(trim(ob_get_clean()), []); ?>
<?php $__blaze->pushSlots($__slots5806d94e78bd00c4716ceb143c7374b9); ?>
<?php _5806d94e78bd00c4716ceb143c7374b9($__blaze, $__attrs5806d94e78bd00c4716ceb143c7374b9, $__slots5806d94e78bd00c4716ceb143c7374b9, ['attributes'], [], $__this ?? (isset($this) ? $this : null)); ?>
<?php if (! empty($__slotsStack5806d94e78bd00c4716ceb143c7374b9)) {
        $__slots5806d94e78bd00c4716ceb143c7374b9 = array_pop($__slotsStack5806d94e78bd00c4716ceb143c7374b9);
    } ?>
<?php if (! empty($__attrsStack5806d94e78bd00c4716ceb143c7374b9)) {
        $__attrs5806d94e78bd00c4716ceb143c7374b9 = array_pop($__attrsStack5806d94e78bd00c4716ceb143c7374b9);
    } ?>
<?php $__blaze->popData(); ?>
<?php } else { ?>
    <?php $__blaze->ensureRequired('/var/www/html/mediction/otto.mediction.id/vendor/livewire/flux/src/../stubs/resources/views/flux/with-reversed-inline-field.blade.php', $__blaze->compiledPath.'/946c829d208e2c51e7215265624231e3.php'); ?>
<?php if (isset($__slots946c829d208e2c51e7215265624231e3)) {
        $__slotsStack946c829d208e2c51e7215265624231e3[] = $__slots946c829d208e2c51e7215265624231e3;
    } ?>
<?php if (isset($__attrs946c829d208e2c51e7215265624231e3)) {
        $__attrsStack946c829d208e2c51e7215265624231e3[] = $__attrs946c829d208e2c51e7215265624231e3;
    } ?>
<?php $__attrs946c829d208e2c51e7215265624231e3 = ['attributes' => $attributes]; ?>
<?php $__slots946c829d208e2c51e7215265624231e3 = []; ?>
<?php $__blaze->pushData($__attrs946c829d208e2c51e7215265624231e3); ?>
<?php ob_start(); ?>
        <ui-switch <?php echo e($attributes->class($classes)); ?> <?php if ($showName) { ?> name="<?php echo e($name); ?>" <?php } ?> <?php if ($checked) { ?> checked data-checked <?php } ?> data-flux-control data-flux-switch>
            <span class="<?php echo e(Arr::toCssClasses($indicatorClasses)); ?>"></span>
        </ui-switch>
    <?php $__slots946c829d208e2c51e7215265624231e3['slot'] = new ComponentSlot(trim(ob_get_clean()), []); ?>
<?php $__blaze->pushSlots($__slots946c829d208e2c51e7215265624231e3); ?>
<?php _946c829d208e2c51e7215265624231e3($__blaze, $__attrs946c829d208e2c51e7215265624231e3, $__slots946c829d208e2c51e7215265624231e3, ['attributes'], [], $__this ?? (isset($this) ? $this : null)); ?>
<?php if (! empty($__slotsStack946c829d208e2c51e7215265624231e3)) {
        $__slots946c829d208e2c51e7215265624231e3 = array_pop($__slotsStack946c829d208e2c51e7215265624231e3);
    } ?>
<?php if (! empty($__attrsStack946c829d208e2c51e7215265624231e3)) {
        $__attrs946c829d208e2c51e7215265624231e3 = array_pop($__attrsStack946c829d208e2c51e7215265624231e3);
    } ?>
<?php $__blaze->popData(); ?>
<?php } ?><?php if (ExtendBlade::isRenderingLivewireComponent()) { ?><!--[if ENDBLOCK]><![endif]--><?php } ?>
<?php
        echo ltrim(ob_get_clean());
}
} ?><?php /**PATH /var/www/html/mediction/otto.mediction.id/vendor/livewire/flux/stubs/resources/views/flux/switch.blade.php ENDPATH**/ ?>