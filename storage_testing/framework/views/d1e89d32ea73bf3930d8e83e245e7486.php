<?php
use Illuminate\View\ComponentAttributeBag;
use Illuminate\View\ComponentSlot;
use Livewire\Blaze\Memoizer\Memo;
use Livewire\Blaze\Runtime\BlazeAttributeBag;

// [BlazeFolded]:{flux::menu}:{/var/www/html/mediction/otto.mediction.id/vendor/livewire/flux/src/../stubs/resources/views/flux/menu/index.blade.php}:{1776985208}?>
<?php
if (! function_exists('_d1e89d32ea73bf3930d8e83e245e7486')) {
    function _d1e89d32ea73bf3930d8e83e245e7486($__blaze, $__data = [], $__slots = [], $__bound = [], $__keys = [], $__this = null)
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


<?php $iconTrailing ??= $attributes->pluck('icon:trailing'); ?>
<?php $iconVariant ??= $attributes->pluck('icon:variant'); ?>

<?php
        $__defaults = [
            'iconVariant' => 'mini',
            'iconTrailing' => null,
            'heading' => '',
            'icon' => null,
            'keepOpen' => false,
        ];
        $iconVariant ??= $attributes['icon-variant'] ?? $attributes['iconVariant'] ?? $__defaults['iconVariant'];
        unset($attributes['iconVariant'], $attributes['icon-variant']);
        $iconTrailing ??= $attributes['icon-trailing'] ?? $attributes['iconTrailing'] ?? $__defaults['iconTrailing'];
        unset($attributes['iconTrailing'], $attributes['icon-trailing']);
        $heading ??= $attributes['heading'] ?? $__defaults['heading'];
        unset($attributes['heading']);
        $icon ??= $attributes['icon'] ?? $__defaults['icon'];
        unset($attributes['icon']);
        $keepOpen ??= $attributes['keep-open'] ?? $attributes['keepOpen'] ?? $__defaults['keepOpen'];
        unset($attributes['keepOpen'], $attributes['keep-open']);
        unset($__defaults);
        ?>

<?php
        $iconClasses = Flux::classes()
            ->add('ms-auto text-zinc-400 [[data-flux-menu-item]:hover_&]:text-current')
            // When using the outline icon variant, we need to size it down to match the default icon sizes...
            ->add($iconVariant === 'outline' ? 'size-5' : '');
        ?>

<ui-submenu data-flux-menu-submenu>
    <?php $__blaze->ensureRequired('/var/www/html/mediction/otto.mediction.id/vendor/livewire/flux/src/../stubs/resources/views/flux/menu/item.blade.php', $__blaze->compiledPath.'/c7d8b8e5efbfd2133b59a894b6cf3996.php'); ?>
<?php if (isset($__slotsc7d8b8e5efbfd2133b59a894b6cf3996)) {
        $__slotsStackc7d8b8e5efbfd2133b59a894b6cf3996[] = $__slotsc7d8b8e5efbfd2133b59a894b6cf3996;
    } ?>
<?php if (isset($__attrsc7d8b8e5efbfd2133b59a894b6cf3996)) {
        $__attrsStackc7d8b8e5efbfd2133b59a894b6cf3996[] = $__attrsc7d8b8e5efbfd2133b59a894b6cf3996;
    } ?>
<?php $__attrsc7d8b8e5efbfd2133b59a894b6cf3996 = ['icon' => $icon, 'iconVariant' => $iconVariant]; ?>
<?php $__slotsc7d8b8e5efbfd2133b59a894b6cf3996 = []; ?>
<?php $__blaze->pushData($__attrsc7d8b8e5efbfd2133b59a894b6cf3996); ?>
<?php ob_start(); ?>
        <?php echo e($heading); ?>


             <?php $__slotsc7d8b8e5efbfd2133b59a894b6cf3996['slot'] = new ComponentSlot(trim(ob_get_clean()), []); ?>
<?php ob_start(); ?>
            <?php if (is_string($iconTrailing) && $iconTrailing !== '') { ?>
                <?php $blaze_memoized_key = Memo::key('flux::icon', ['icon' => $iconTrailing, 'variant' => $iconVariant, 'class' => $iconClasses]); ?><?php if ($blaze_memoized_key !== null && Memo::has($blaze_memoized_key)) { ?><?php echo Memo::get($blaze_memoized_key); ?><?php } else { ?><?php ob_start(); ?><?php $__blaze->ensureRequired('/var/www/html/mediction/otto.mediction.id/vendor/livewire/flux/src/../stubs/resources/views/flux/icon/index.blade.php', $__blaze->compiledPath.'/170a48480342b5ebcd5f1f0cde3a4d58.php'); ?>
<?php $__blaze->pushData(['icon' => $iconTrailing, 'variant' => $iconVariant, 'class' => $iconClasses]); ?>
<?php _170a48480342b5ebcd5f1f0cde3a4d58($__blaze, ['icon' => $iconTrailing, 'variant' => $iconVariant, 'class' => $iconClasses], [], ['icon', 'variant', 'class'], [], $__this ?? (isset($this) ? $this : null)); ?>
<?php $__blaze->popData(); ?><?php $blaze_memoized_html = ob_get_clean(); ?><?php if ($blaze_memoized_key !== null) {
                    Memo::put($blaze_memoized_key, $blaze_memoized_html);
                } ?><?php echo $blaze_memoized_html; ?><?php } ?>
            <?php } elseif ($iconTrailing) { ?>
                <?php echo e($iconTrailing); ?>

            <?php } else { ?>
                <?php $blaze_memoized_key = Memo::key('flux::icon', ['icon' => 'chevron-right', 'variant' => $iconVariant, 'class' => $iconClasses->add('rtl:hidden')]); ?><?php if ($blaze_memoized_key !== null && Memo::has($blaze_memoized_key)) { ?><?php echo Memo::get($blaze_memoized_key); ?><?php } else { ?><?php ob_start(); ?><?php $__blaze->ensureRequired('/var/www/html/mediction/otto.mediction.id/vendor/livewire/flux/src/../stubs/resources/views/flux/icon/index.blade.php', $__blaze->compiledPath.'/170a48480342b5ebcd5f1f0cde3a4d58.php'); ?>
<?php $__blaze->pushData(['icon' => 'chevron-right', 'variant' => $iconVariant, 'class' => $iconClasses->add('rtl:hidden')]); ?>
<?php _170a48480342b5ebcd5f1f0cde3a4d58($__blaze, ['icon' => 'chevron-right', 'variant' => $iconVariant, 'class' => $iconClasses->add('rtl:hidden')], [], ['variant', 'class'], [], $__this ?? (isset($this) ? $this : null)); ?>
<?php $__blaze->popData(); ?><?php $blaze_memoized_html = ob_get_clean(); ?><?php if ($blaze_memoized_key !== null) {
                    Memo::put($blaze_memoized_key, $blaze_memoized_html);
                } ?><?php echo $blaze_memoized_html; ?><?php } ?>
                <?php $blaze_memoized_key = Memo::key('flux::icon', ['icon' => 'chevron-left', 'variant' => $iconVariant, 'class' => $iconClasses->add('hidden rtl:inline')]); ?><?php if ($blaze_memoized_key !== null && Memo::has($blaze_memoized_key)) { ?><?php echo Memo::get($blaze_memoized_key); ?><?php } else { ?><?php ob_start(); ?><?php $__blaze->ensureRequired('/var/www/html/mediction/otto.mediction.id/vendor/livewire/flux/src/../stubs/resources/views/flux/icon/index.blade.php', $__blaze->compiledPath.'/170a48480342b5ebcd5f1f0cde3a4d58.php'); ?>
<?php $__blaze->pushData(['icon' => 'chevron-left', 'variant' => $iconVariant, 'class' => $iconClasses->add('hidden rtl:inline')]); ?>
<?php _170a48480342b5ebcd5f1f0cde3a4d58($__blaze, ['icon' => 'chevron-left', 'variant' => $iconVariant, 'class' => $iconClasses->add('hidden rtl:inline')], [], ['variant', 'class'], [], $__this ?? (isset($this) ? $this : null)); ?>
<?php $__blaze->popData(); ?><?php $blaze_memoized_html = ob_get_clean(); ?><?php if ($blaze_memoized_key !== null) {
                    Memo::put($blaze_memoized_key, $blaze_memoized_html);
                } ?><?php echo $blaze_memoized_html; ?><?php } ?>
            <?php } ?>
        <?php $__slotsc7d8b8e5efbfd2133b59a894b6cf3996['suffix'] = new ComponentSlot(trim(ob_get_clean()), []); ?>
<?php $__blaze->pushSlots($__slotsc7d8b8e5efbfd2133b59a894b6cf3996); ?>
<?php _c7d8b8e5efbfd2133b59a894b6cf3996($__blaze, $__attrsc7d8b8e5efbfd2133b59a894b6cf3996, $__slotsc7d8b8e5efbfd2133b59a894b6cf3996, ['icon', 'iconVariant'], [], $__this ?? (isset($this) ? $this : null)); ?>
<?php if (! empty($__slotsStackc7d8b8e5efbfd2133b59a894b6cf3996)) {
            $__slotsc7d8b8e5efbfd2133b59a894b6cf3996 = array_pop($__slotsStackc7d8b8e5efbfd2133b59a894b6cf3996);
        } ?>
<?php if (! empty($__attrsStackc7d8b8e5efbfd2133b59a894b6cf3996)) {
            $__attrsc7d8b8e5efbfd2133b59a894b6cf3996 = array_pop($__attrsStackc7d8b8e5efbfd2133b59a894b6cf3996);
        } ?>
<?php $__blaze->popData(); ?>

    <?php ob_start(); ?><ui-menu
    class="[:where(&amp;)]:min-w-48 p-[.3125rem] rounded-lg shadow-xs border border-zinc-200 dark:border-zinc-600 bg-white dark:bg-zinc-700 focus:outline-hidden" <?php if (($__blazeAttr = $keepOpen) !== false && ! is_null($__blazeAttr)) { ?>keep-open="<?php echo e($__blazeAttr === true ? 'keep-open' : $__blazeAttr); ?>"<?php } unset($__blazeAttr); ?>

    popover="manual"
    data-flux-menu
>
    <?php ob_start(); ?>
        <?php echo e($slot); ?>

    <?php echo trim(ob_get_clean()); ?>

</ui-menu>
<?php echo ltrim(ob_get_clean()); ?>
</ui-submenu>
<?php
echo ltrim(ob_get_clean());
}
} ?><?php /**PATH /var/www/html/mediction/otto.mediction.id/vendor/livewire/flux/stubs/resources/views/flux/menu/submenu.blade.php ENDPATH**/ ?>