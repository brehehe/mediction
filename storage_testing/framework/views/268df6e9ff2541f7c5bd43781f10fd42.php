<?php

use Illuminate\View\ComponentAttributeBag;
use Illuminate\View\ComponentSlot;
use Livewire\Blaze\Runtime\BlazeAttributeBag;

if (! function_exists('_268df6e9ff2541f7c5bd43781f10fd42')) {
    function _268df6e9ff2541f7c5bd43781f10fd42($__blaze, $__data = [], $__slots = [], $__bound = [], $__keys = [], $__this = null)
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
            'resize' => 'vertical',
            'invalid' => null,
            'rows' => 4,
        ];
        $name ??= $attributes['name'] ?? $__defaults['name'];
        unset($attributes['name']);
        $resize ??= $attributes['resize'] ?? $__defaults['resize'];
        unset($attributes['resize']);
        $invalid ??= $attributes['invalid'] ?? $__defaults['invalid'];
        unset($attributes['invalid']);
        $rows ??= $attributes['rows'] ?? $__defaults['rows'];
        unset($attributes['rows']);
        unset($__defaults);
        ?>

<?php
        $classes = Flux::classes()
            ->add('block p-3 w-full')
            ->add('shadow-xs disabled:shadow-none border rounded-lg')
            ->add('bg-white dark:bg-white/10 dark:disabled:bg-white/[7%]')
            ->add($resize ? 'resize-y' : 'resize-none')
            ->add('text-base sm:text-sm text-zinc-700 disabled:text-zinc-500 placeholder-zinc-400 disabled:placeholder-zinc-400/70 dark:text-zinc-300 dark:disabled:text-zinc-400 dark:placeholder-zinc-400 dark:disabled:placeholder-zinc-500')
            ->add('border-zinc-200 border-b-zinc-300/80 dark:border-white/10')
            ->add('data-invalid:shadow-none data-invalid:border-red-500 dark:data-invalid:border-red-500');

        $resizeStyle = match ($resize) {
            'none' => 'resize: none',
            'both' => 'resize: both',
            'horizontal' => 'resize: horizontal',
            'vertical' => 'resize: vertical',
        };
        ?>

<?php $__blaze->ensureRequired('/var/www/html/mediction/ravedental.mediction.id/vendor/livewire/flux/src/../stubs/resources/views/flux/with-field.blade.php', $__blaze->compiledPath.'/d42d4d59881e08891031b9211d3362b4.php'); ?>
<?php if (isset($__slotsd42d4d59881e08891031b9211d3362b4)) {
    $__slotsStackd42d4d59881e08891031b9211d3362b4[] = $__slotsd42d4d59881e08891031b9211d3362b4;
} ?>
<?php if (isset($__attrsd42d4d59881e08891031b9211d3362b4)) {
    $__attrsStackd42d4d59881e08891031b9211d3362b4[] = $__attrsd42d4d59881e08891031b9211d3362b4;
} ?>
<?php $__attrsd42d4d59881e08891031b9211d3362b4 = ['attributes' => $attributes]; ?>
<?php $__slotsd42d4d59881e08891031b9211d3362b4 = []; ?>
<?php $__blaze->pushData($__attrsd42d4d59881e08891031b9211d3362b4); ?>
<?php ob_start(); ?>
    <textarea
        <?php echo e($attributes->class($classes)); ?>

        rows="<?php echo e($rows); ?>"
        style="<?php echo e($resizeStyle); ?>; <?php echo e($rows === 'auto' ? 'field-sizing: content' : ''); ?>"
        <?php if (isset($name)) { ?> name="<?php echo e($name); ?>" <?php } ?>
        <?php $__getScope = fn ($scope = []) => $scope; ?><?php if (isset($scope)) {
            $__scope = $scope;
        } ?><?php $scope = $__getScope(scope: ['name' => $name ?? null, 'invalid' => $invalid ?? false]); ?>
        <?php if ($scope['invalid'] || ($scope['name'] && $errors->has($scope['name']))) { ?>
        aria-invalid="true" data-invalid
        <?php } ?>
        <?php if (isset($__scope)) {
            $scope = $__scope;
            unset($__scope);
        } ?>
        data-flux-control
        data-flux-textarea
    ><?php echo e($slot); ?></textarea>
<?php $__slotsd42d4d59881e08891031b9211d3362b4['slot'] = new ComponentSlot(trim(ob_get_clean()), []); ?>
<?php $__blaze->pushSlots($__slotsd42d4d59881e08891031b9211d3362b4); ?>
<?php _d42d4d59881e08891031b9211d3362b4($__blaze, $__attrsd42d4d59881e08891031b9211d3362b4, $__slotsd42d4d59881e08891031b9211d3362b4, ['attributes'], [], $__this ?? (isset($this) ? $this : null)); ?>
<?php if (! empty($__slotsStackd42d4d59881e08891031b9211d3362b4)) {
    $__slotsd42d4d59881e08891031b9211d3362b4 = array_pop($__slotsStackd42d4d59881e08891031b9211d3362b4);
} ?>
<?php if (! empty($__attrsStackd42d4d59881e08891031b9211d3362b4)) {
    $__attrsd42d4d59881e08891031b9211d3362b4 = array_pop($__attrsStackd42d4d59881e08891031b9211d3362b4);
} ?>
<?php $__blaze->popData(); ?>
<?php
        echo ltrim(ob_get_clean());
}
} ?><?php /**PATH /var/www/html/mediction/ravedental.mediction.id/vendor/livewire/flux/stubs/resources/views/flux/textarea.blade.php ENDPATH**/ ?>