<?php

use Illuminate\Support\Arr;
use Illuminate\View\ComponentAttributeBag;
use Illuminate\View\ComponentSlot;
use Livewire\Blaze\Runtime\BlazeAttributeBag;

if (! function_exists('_f2ce7c72f99fcbb8ec97103aa51ad7c4')) {
    function _f2ce7c72f99fcbb8ec97103aa51ad7c4($__blaze, $__data = [], $__slots = [], $__bound = [], $__keys = [], $__this = null)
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

<?php if ($align === 'left' || $align === 'start') { ?>
    <?php $__blaze->ensureRequired('/var/www/html/mediction/ravedental.mediction.id/vendor/livewire/flux/src/../stubs/resources/views/flux/with-inline-field.blade.php', $__blaze->compiledPath.'/1fb6db8a7ceda2eeb81a64580317491c.php'); ?>
<?php if (isset($__slots1fb6db8a7ceda2eeb81a64580317491c)) {
        $__slotsStack1fb6db8a7ceda2eeb81a64580317491c[] = $__slots1fb6db8a7ceda2eeb81a64580317491c;
    } ?>
<?php if (isset($__attrs1fb6db8a7ceda2eeb81a64580317491c)) {
        $__attrsStack1fb6db8a7ceda2eeb81a64580317491c[] = $__attrs1fb6db8a7ceda2eeb81a64580317491c;
    } ?>
<?php $__attrs1fb6db8a7ceda2eeb81a64580317491c = ['attributes' => $attributes]; ?>
<?php $__slots1fb6db8a7ceda2eeb81a64580317491c = []; ?>
<?php $__blaze->pushData($__attrs1fb6db8a7ceda2eeb81a64580317491c); ?>
<?php ob_start(); ?>
        <ui-switch <?php echo e($attributes->class($classes)); ?> <?php if ($showName) { ?> name="<?php echo e($name); ?>" <?php } ?> <?php if ($checked) { ?> checked data-checked <?php } ?> data-flux-control data-flux-switch>
            <span class="<?php echo e(Arr::toCssClasses($indicatorClasses)); ?>"></span>
        </ui-switch>
    <?php $__slots1fb6db8a7ceda2eeb81a64580317491c['slot'] = new ComponentSlot(trim(ob_get_clean()), []); ?>
<?php $__blaze->pushSlots($__slots1fb6db8a7ceda2eeb81a64580317491c); ?>
<?php _1fb6db8a7ceda2eeb81a64580317491c($__blaze, $__attrs1fb6db8a7ceda2eeb81a64580317491c, $__slots1fb6db8a7ceda2eeb81a64580317491c, ['attributes'], [], $__this ?? (isset($this) ? $this : null)); ?>
<?php if (! empty($__slotsStack1fb6db8a7ceda2eeb81a64580317491c)) {
        $__slots1fb6db8a7ceda2eeb81a64580317491c = array_pop($__slotsStack1fb6db8a7ceda2eeb81a64580317491c);
    } ?>
<?php if (! empty($__attrsStack1fb6db8a7ceda2eeb81a64580317491c)) {
        $__attrs1fb6db8a7ceda2eeb81a64580317491c = array_pop($__attrsStack1fb6db8a7ceda2eeb81a64580317491c);
    } ?>
<?php $__blaze->popData(); ?>
<?php } else { ?>
    <?php $__blaze->ensureRequired('/var/www/html/mediction/ravedental.mediction.id/vendor/livewire/flux/src/../stubs/resources/views/flux/with-reversed-inline-field.blade.php', $__blaze->compiledPath.'/de9674c2c3f2fc781c5a5adb5b82e69b.php'); ?>
<?php if (isset($__slotsde9674c2c3f2fc781c5a5adb5b82e69b)) {
        $__slotsStackde9674c2c3f2fc781c5a5adb5b82e69b[] = $__slotsde9674c2c3f2fc781c5a5adb5b82e69b;
    } ?>
<?php if (isset($__attrsde9674c2c3f2fc781c5a5adb5b82e69b)) {
        $__attrsStackde9674c2c3f2fc781c5a5adb5b82e69b[] = $__attrsde9674c2c3f2fc781c5a5adb5b82e69b;
    } ?>
<?php $__attrsde9674c2c3f2fc781c5a5adb5b82e69b = ['attributes' => $attributes]; ?>
<?php $__slotsde9674c2c3f2fc781c5a5adb5b82e69b = []; ?>
<?php $__blaze->pushData($__attrsde9674c2c3f2fc781c5a5adb5b82e69b); ?>
<?php ob_start(); ?>
        <ui-switch <?php echo e($attributes->class($classes)); ?> <?php if ($showName) { ?> name="<?php echo e($name); ?>" <?php } ?> <?php if ($checked) { ?> checked data-checked <?php } ?> data-flux-control data-flux-switch>
            <span class="<?php echo e(Arr::toCssClasses($indicatorClasses)); ?>"></span>
        </ui-switch>
    <?php $__slotsde9674c2c3f2fc781c5a5adb5b82e69b['slot'] = new ComponentSlot(trim(ob_get_clean()), []); ?>
<?php $__blaze->pushSlots($__slotsde9674c2c3f2fc781c5a5adb5b82e69b); ?>
<?php _de9674c2c3f2fc781c5a5adb5b82e69b($__blaze, $__attrsde9674c2c3f2fc781c5a5adb5b82e69b, $__slotsde9674c2c3f2fc781c5a5adb5b82e69b, ['attributes'], [], $__this ?? (isset($this) ? $this : null)); ?>
<?php if (! empty($__slotsStackde9674c2c3f2fc781c5a5adb5b82e69b)) {
        $__slotsde9674c2c3f2fc781c5a5adb5b82e69b = array_pop($__slotsStackde9674c2c3f2fc781c5a5adb5b82e69b);
    } ?>
<?php if (! empty($__attrsStackde9674c2c3f2fc781c5a5adb5b82e69b)) {
        $__attrsde9674c2c3f2fc781c5a5adb5b82e69b = array_pop($__attrsStackde9674c2c3f2fc781c5a5adb5b82e69b);
    } ?>
<?php $__blaze->popData(); ?>
<?php } ?>
<?php
        echo ltrim(ob_get_clean());
}
} ?><?php /**PATH /var/www/html/mediction/ravedental.mediction.id/vendor/livewire/flux/stubs/resources/views/flux/switch.blade.php ENDPATH**/ ?>