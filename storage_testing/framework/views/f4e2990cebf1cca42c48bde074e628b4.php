<?php

use Illuminate\View\ComponentAttributeBag;
use Illuminate\View\ComponentSlot;
use Livewire\Blaze\Memoizer\Memo;
use Livewire\Blaze\Runtime\BlazeAttributeBag;

if (! function_exists('_f4e2990cebf1cca42c48bde074e628b4')) {
    function _f4e2990cebf1cca42c48bde074e628b4($__blaze, $__data = [], $__slots = [], $__bound = [], $__keys = [], $__this = null)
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
            'iconTrailing' => null,
            'iconVariant' => 'mini',
            'variant' => 'default',
            'suffix' => null,
            'value' => null,
            'icon' => null,
            'kbd' => null,
        ];
        $iconTrailing ??= $attributes['icon-trailing'] ?? $attributes['iconTrailing'] ?? $__defaults['iconTrailing'];
        unset($attributes['iconTrailing'], $attributes['icon-trailing']);
        $iconVariant ??= $attributes['icon-variant'] ?? $attributes['iconVariant'] ?? $__defaults['iconVariant'];
        unset($attributes['iconVariant'], $attributes['icon-variant']);
        $variant ??= $attributes['variant'] ?? $__defaults['variant'];
        unset($attributes['variant']);
        $suffix ??= $attributes['suffix'] ?? $__defaults['suffix'];
        unset($attributes['suffix']);
        $value ??= $attributes['value'] ?? $__defaults['value'];
        unset($attributes['value']);
        $icon ??= $attributes['icon'] ?? $__defaults['icon'];
        unset($attributes['icon']);
        $kbd ??= $attributes['kbd'] ?? $__defaults['kbd'];
        unset($attributes['kbd']);
        unset($__defaults);
        ?>

<?php
if ($kbd) {
    $suffix = $kbd;
}

        $iconClasses = Flux::classes()
            ->add('me-2')
            // When using the outline icon variant, we need to size it down to match the default icon sizes...
            ->add($iconVariant === 'outline' ? 'size-5' : null);

        $trailingIconClasses = Flux::classes()
            ->add('ms-auto text-zinc-400 [[data-flux-menu-item-icon]:hover_&]:text-current')
            // When using the outline icon variant, we need to size it down to match the default icon sizes...
            ->add($iconVariant === 'outline' ? 'size-5' : null);

        $classes = Flux::classes()
            ->add('flex items-center px-2 py-1.5 w-full focus:outline-hidden')
            ->add('rounded-md')
            ->add('text-start text-sm font-medium')
            ->add('[&[disabled]]:opacity-50')
            ->add(match ($variant) {
                'danger' => [
                    'text-zinc-800 data-active:text-red-600 data-active:bg-red-50 dark:text-white dark:data-active:bg-red-400/20 dark:data-active:text-red-400',
                    '**:data-flux-menu-item-icon:text-zinc-400 dark:**:data-flux-menu-item-icon:text-white/60 [&[data-active]_[data-flux-menu-item-icon]]:text-current',
                ],
                'default' => [
                    'text-zinc-800 data-active:bg-zinc-50 dark:text-white dark:data-active:bg-zinc-600',
                    '**:data-flux-menu-item-icon:text-zinc-400 dark:**:data-flux-menu-item-icon:text-white/60 [&[data-active]_[data-flux-menu-item-icon]]:text-current',
                ]
            });

        $suffixClasses = Flux::classes()
            ->add('ms-auto text-xs text-zinc-400');
        ?>

<?php $__blaze->ensureRequired('/var/www/html/mediction/otto.mediction.id/vendor/livewire/flux/src/../stubs/resources/views/flux/button-or-link-pure.blade.php', $__blaze->compiledPath.'/9cc570db2652ce1b29de365c924e8410.php'); ?>
<?php if (isset($__slots9cc570db2652ce1b29de365c924e8410)) {
    $__slotsStack9cc570db2652ce1b29de365c924e8410[] = $__slots9cc570db2652ce1b29de365c924e8410;
} ?>
<?php if (isset($__attrs9cc570db2652ce1b29de365c924e8410)) {
    $__attrsStack9cc570db2652ce1b29de365c924e8410[] = $__attrs9cc570db2652ce1b29de365c924e8410;
} ?>
<?php $__attrs9cc570db2652ce1b29de365c924e8410 = ['attributes' => $attributes->class($classes), 'dataFluxMenuItem' => true, 'dataFluxMenuItemHasIcon' => (bool) $icon]; ?>
<?php $__slots9cc570db2652ce1b29de365c924e8410 = []; ?>
<?php $__blaze->pushData($__attrs9cc570db2652ce1b29de365c924e8410); ?>
<?php ob_start(); ?>
    <?php if (is_string($icon) && $icon !== '') { ?>
        <?php $blaze_memoized_key = Memo::key('flux::icon', ['icon' => $icon, 'variant' => $iconVariant, 'class' => $iconClasses, 'dataFluxMenuItemIcon' => true]); ?><?php if ($blaze_memoized_key !== null && Memo::has($blaze_memoized_key)) { ?><?php echo Memo::get($blaze_memoized_key); ?><?php } else { ?><?php ob_start(); ?><?php $__blaze->ensureRequired('/var/www/html/mediction/otto.mediction.id/vendor/livewire/flux/src/../stubs/resources/views/flux/icon/index.blade.php', $__blaze->compiledPath.'/170a48480342b5ebcd5f1f0cde3a4d58.php'); ?>
<?php $__blaze->pushData(['icon' => $icon, 'variant' => $iconVariant, 'class' => $iconClasses, 'dataFluxMenuItemIcon' => true]); ?>
<?php _170a48480342b5ebcd5f1f0cde3a4d58($__blaze, ['icon' => $icon, 'variant' => $iconVariant, 'class' => $iconClasses, 'dataFluxMenuItemIcon' => true], [], ['icon', 'variant', 'class', 'dataFluxMenuItemIcon'], ['dataFluxMenuItemIcon' => 'data-flux-menu-item-icon'], $__this ?? (isset($this) ? $this : null)); ?>
<?php $__blaze->popData(); ?><?php $blaze_memoized_html = ob_get_clean(); ?><?php if ($blaze_memoized_key !== null) {
            Memo::put($blaze_memoized_key, $blaze_memoized_html);
        } ?><?php echo $blaze_memoized_html; ?><?php } ?>
    <?php } elseif ($icon) { ?>
        <?php echo e($icon); ?>

    <?php } else { ?>
        <div class="w-7 hidden [[data-flux-menu]:has(>[data-flux-menu-item-has-icon])_&]:block"></div>
    <?php } ?>

    <?php echo e($slot); ?>


    <?php if ($suffix) { ?>
        <?php if (is_string($suffix)) { ?>
            <div class="<?php echo e($suffixClasses); ?>">
                <?php echo e($suffix); ?>

            </div>
        <?php } else { ?>
            <?php echo e($suffix); ?>

        <?php } ?>
    <?php } ?>

    <?php if (is_string($iconTrailing) && $iconTrailing !== '') { ?>
        <?php $blaze_memoized_key = Memo::key('flux::icon', ['icon' => $iconTrailing, 'variant' => $iconVariant, 'class' => $trailingIconClasses, 'dataFluxMenuItemIcon' => true]); ?><?php if ($blaze_memoized_key !== null && Memo::has($blaze_memoized_key)) { ?><?php echo Memo::get($blaze_memoized_key); ?><?php } else { ?><?php ob_start(); ?><?php $__blaze->ensureRequired('/var/www/html/mediction/otto.mediction.id/vendor/livewire/flux/src/../stubs/resources/views/flux/icon/index.blade.php', $__blaze->compiledPath.'/170a48480342b5ebcd5f1f0cde3a4d58.php'); ?>
<?php $__blaze->pushData(['icon' => $iconTrailing, 'variant' => $iconVariant, 'class' => $trailingIconClasses, 'dataFluxMenuItemIcon' => true]); ?>
<?php _170a48480342b5ebcd5f1f0cde3a4d58($__blaze, ['icon' => $iconTrailing, 'variant' => $iconVariant, 'class' => $trailingIconClasses, 'dataFluxMenuItemIcon' => true], [], ['icon', 'variant', 'class', 'dataFluxMenuItemIcon'], ['dataFluxMenuItemIcon' => 'data-flux-menu-item-icon'], $__this ?? (isset($this) ? $this : null)); ?>
<?php $__blaze->popData(); ?><?php $blaze_memoized_html = ob_get_clean(); ?><?php if ($blaze_memoized_key !== null) {
            Memo::put($blaze_memoized_key, $blaze_memoized_html);
        } ?><?php echo $blaze_memoized_html; ?><?php } ?>
    <?php } elseif ($iconTrailing) { ?>
        <?php echo e($iconTrailing); ?>

    <?php } ?>

    <?php echo e($submenu ?? ''); ?>

<?php $__slots9cc570db2652ce1b29de365c924e8410['slot'] = new ComponentSlot(trim(ob_get_clean()), []); ?>
<?php $__blaze->pushSlots($__slots9cc570db2652ce1b29de365c924e8410); ?>
<?php _9cc570db2652ce1b29de365c924e8410($__blaze, $__attrs9cc570db2652ce1b29de365c924e8410, $__slots9cc570db2652ce1b29de365c924e8410, ['attributes', 'dataFluxMenuItem', 'dataFluxMenuItemHasIcon'], ['dataFluxMenuItem' => 'data-flux-menu-item', 'dataFluxMenuItemHasIcon' => 'data-flux-menu-item-has-icon'], $__this ?? (isset($this) ? $this : null)); ?>
<?php if (! empty($__slotsStack9cc570db2652ce1b29de365c924e8410)) {
    $__slots9cc570db2652ce1b29de365c924e8410 = array_pop($__slotsStack9cc570db2652ce1b29de365c924e8410);
} ?>
<?php if (! empty($__attrsStack9cc570db2652ce1b29de365c924e8410)) {
    $__attrs9cc570db2652ce1b29de365c924e8410 = array_pop($__attrsStack9cc570db2652ce1b29de365c924e8410);
} ?>
<?php $__blaze->popData(); ?>
<?php
        echo ltrim(ob_get_clean());
}
} ?><?php /**PATH /var/www/html/mediction/otto.mediction.id/vendor/livewire/flux/stubs/resources/views/flux/menu/item.blade.php ENDPATH**/ ?>