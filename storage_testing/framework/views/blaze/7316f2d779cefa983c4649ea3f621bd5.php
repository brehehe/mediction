<?php

use Illuminate\View\ComponentAttributeBag;
use Illuminate\View\ComponentSlot;
use Livewire\Blaze\Runtime\BlazeAttributeBag;

if (! function_exists('__7316f2d779cefa983c4649ea3f621bd5')) {
    function __7316f2d779cefa983c4649ea3f621bd5($__blaze, $__data = [], $__slots = [], $__bound = [], $__keys = [], $__this = null)
    {
        $__env = $__blaze->env;
        $errors = $__blaze->errors;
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
            'name' => $attributes->whereStartsWith('wire:model')->first(),
            'placeholder' => null,
            'invalid' => null,
            'size' => null,
        ];
        $name ??= $attributes['name'] ?? $__defaults['name'];
        unset($attributes['name']);
        $placeholder ??= $attributes['placeholder'] ?? $__defaults['placeholder'];
        unset($attributes['placeholder']);
        $invalid ??= $attributes['invalid'] ?? $__defaults['invalid'];
        unset($attributes['invalid']);
        $size ??= $attributes['size'] ?? $__defaults['size'];
        unset($attributes['size']);
        unset($__defaults);
        ?>

<?php
        $invalid ??= ($name && $errors->has($name));

        $classes = Flux::classes()
            ->add('appearance-none') // Strip the browser's default <select> styles...
            ->add('[:where(&)]:w-full ps-3 pe-10 block')
            ->add(match ($size) {
                default => 'h-10 py-2 text-base sm:text-sm leading-[1.375rem] rounded-lg',
                'sm' => 'h-8 py-1.5 text-sm leading-[1.125rem] rounded-md',
                'xs' => 'h-6 text-xs leading-[1.125rem] rounded-md',
            })
            ->add('shadow-xs border')
            ->add('bg-white dark:bg-white/10 dark:disabled:bg-white/[7%]')
            ->add('text-zinc-700 dark:text-zinc-300 disabled:text-zinc-500 dark:disabled:text-zinc-400')
            // Make the placeholder match the text color of standard input placeholders...
            ->add('has-[option.placeholder:checked]:text-zinc-400 dark:has-[option.placeholder:checked]:text-zinc-400')
            // Options on Windows don't inherit dark mode styles, so we need to force them...
            ->add('dark:[&>option]:bg-zinc-700 dark:[&>option]:text-white')
            ->add('disabled:shadow-none')
            ->add($invalid
                ? 'border border-red-500'
                : 'border border-zinc-200 border-b-zinc-300/80 dark:border-white/10'
            );
        ?>

<select
    <?php echo e($attributes->class($classes)); ?>

    <?php if ($invalid) { ?> aria-invalid="true" data-invalid <?php } ?>
    <?php if (isset($name)) { ?> name="<?php echo e($name); ?>" <?php } ?>
    <?php if (is_numeric($size)) { ?> size="<?php echo e($size); ?>" <?php } ?>
    data-flux-control
    data-flux-select-native
    data-flux-group-target
>
    <?php if ($placeholder) { ?>
        <option value="" disabled selected class="placeholder"><?php echo e($placeholder); ?></option>
    <?php } ?>

    <?php echo e($slot); ?>

</select>
<?php
        echo $__blaze->processPassthroughContent('ltrim', ltrim(ob_get_clean()));
}
} ?><?php /**PATH /var/www/html/mediction/otto.mediction.id/vendor/livewire/flux/src/../stubs/resources/views/flux/select/variants/default.blade.php ENDPATH**/ ?>