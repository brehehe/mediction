<?php
use Illuminate\View\ComponentAttributeBag;
use Illuminate\View\ComponentSlot;
use Livewire\Blaze\Runtime\BlazeAttributeBag;

// [BlazeFolded]:{flux::radio.indicator}:{/var/www/html/mediction/ravedental.mediction.id/vendor/livewire/flux/src/../stubs/resources/views/flux/radio/indicator.blade.php}:{1781835918}?>
<?php
if (! function_exists('_b3f063dc77da6d8c2c8d5119b695601f')) {
    function _b3f063dc77da6d8c2c8d5119b695601f($__blaze, $__data = [], $__slots = [], $__bound = [], $__keys = [], $__this = null)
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
            'name' => $attributes->whereStartsWith('wire:model')->first(),
        ];
        $name ??= $attributes['name'] ?? $__defaults['name'];
        unset($attributes['name']);
        unset($__defaults);
        ?>

<?php $__blaze->ensureRequired('/var/www/html/mediction/ravedental.mediction.id/vendor/livewire/flux/src/../stubs/resources/views/flux/with-inline-field.blade.php', $__blaze->compiledPath.'/1fb6db8a7ceda2eeb81a64580317491c.php'); ?>
<?php if (isset($__slots1fb6db8a7ceda2eeb81a64580317491c)) {
    $__slotsStack1fb6db8a7ceda2eeb81a64580317491c[] = $__slots1fb6db8a7ceda2eeb81a64580317491c;
} ?>
<?php if (isset($__attrs1fb6db8a7ceda2eeb81a64580317491c)) {
    $__attrsStack1fb6db8a7ceda2eeb81a64580317491c[] = $__attrs1fb6db8a7ceda2eeb81a64580317491c;
} ?>
<?php $__attrs1fb6db8a7ceda2eeb81a64580317491c = ['variant' => 'inline', 'attributes' => $attributes]; ?>
<?php $__slots1fb6db8a7ceda2eeb81a64580317491c = []; ?>
<?php $__blaze->pushData($__attrs1fb6db8a7ceda2eeb81a64580317491c); ?>
<?php ob_start(); ?>
    
    
    
    <ui-radio <?php echo e($attributes->class('flex size-[1.125rem] rounded-full mt-px outline-offset-2')); ?> data-flux-control data-flux-radio tabindex="-1">
        <?php ob_start(); ?><div class="shrink-0 size-[1.125rem] rounded-full text-sm text-zinc-700 dark:text-zinc-800 shadow-xs [ui-radio[disabled]_&amp;]:opacity-75 [ui-radio[data-checked][disabled]_&amp;]:opacity-50 [ui-radio[disabled]_&amp;]:shadow-none [ui-radio[data-checked]_&amp;]:shadow-none flex justify-center items-center [ui-radio[data-checked]_&amp;&gt;div]:block border border-zinc-300 dark:border-white/10 [ui-radio[disabled]_&amp;]:border-zinc-200 dark:[ui-radio[disabled]_&amp;]:border-white/5 [ui-radio[data-checked]_&amp;]:border-transparent data-indeterminate:border-transparent [ui-radio[data-checked]_&amp;]:[ui-radio[disabled]_&amp;]:border-transparent data-indeterminate:border-transparent [print-color-adjust:exact] bg-white dark:bg-white/10 [ui-radio[data-checked]_&amp;]:bg-[var(--color-accent)] hover:[ui-radio[data-checked]_&amp;]:bg-(--color-accent) focus:[ui-radio[data-checked]_&amp;]:bg-(--color-accent)" data-flux-radio-indicator>
    <div class="hidden size-2 rounded-full bg-[var(--color-accent-foreground)]"></div>
</div>
<?php echo ltrim(ob_get_clean()); ?>
    </ui-radio>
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
<?php
        echo ltrim(ob_get_clean());
}
} ?><?php /**PATH /var/www/html/mediction/ravedental.mediction.id/vendor/livewire/flux/stubs/resources/views/flux/radio/variants/default.blade.php ENDPATH**/ ?>