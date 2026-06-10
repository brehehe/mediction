<?php

use Illuminate\View\ComponentAttributeBag;
use Illuminate\View\ComponentSlot;
use Livewire\Blaze\Memoizer\Memo;
use Livewire\Blaze\Runtime\BlazeAttributeBag;

if (! function_exists('_97c57ae7e98ab4b8b77d7e87769673fd')) {
    function _97c57ae7e98ab4b8b77d7e87769673fd($__blaze, $__data = [], $__slots = [], $__bound = [], $__keys = [], $__this = null)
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
        $__awareDefaults = ['variant'];
        $variant = $__blaze->getConsumableData('variant');
        unset($attributes['variant']);
        unset($__awareDefaults);
        ?>

<?php
        $__defaults = [
            'iconVariant' => 'outline',
            'iconTrailing' => null,
            'badgeColor' => null,
            'variant' => null,
            'iconDot' => null,
            'accent' => true,
            'square' => null,
            'badge' => null,
            'icon' => null,
        ];
        $iconVariant ??= $attributes['icon-variant'] ?? $attributes['iconVariant'] ?? $__defaults['iconVariant'];
        unset($attributes['iconVariant'], $attributes['icon-variant']);
        $iconTrailing ??= $attributes['icon-trailing'] ?? $attributes['iconTrailing'] ?? $__defaults['iconTrailing'];
        unset($attributes['iconTrailing'], $attributes['icon-trailing']);
        $badgeColor ??= $attributes['badge-color'] ?? $attributes['badgeColor'] ?? $__defaults['badgeColor'];
        unset($attributes['badgeColor'], $attributes['badge-color']);
        $variant ??= $attributes['variant'] ?? $__defaults['variant'];
        unset($attributes['variant']);
        $iconDot ??= $attributes['icon-dot'] ?? $attributes['iconDot'] ?? $__defaults['iconDot'];
        unset($attributes['iconDot'], $attributes['icon-dot']);
        $accent ??= $attributes['accent'] ?? $__defaults['accent'];
        unset($attributes['accent']);
        $square ??= $attributes['square'] ?? $__defaults['square'];
        unset($attributes['square']);
        $badge ??= $attributes['badge'] ?? $__defaults['badge'];
        unset($attributes['badge']);
        $icon ??= $attributes['icon'] ?? $__defaults['icon'];
        unset($attributes['icon']);
        unset($__defaults);
        ?>

<?php
        // Button should be a square if it has no text contents...
        $square ??= $slot->isEmpty();

        // Size-up icons in square/icon-only buttons...
        $iconClasses = Flux::classes($square ? 'size-6' : 'size-5');

        $classes = Flux::classes()
            ->add('px-3 h-8 flex items-center rounded-lg')
            ->add('relative') // This is here for the "active" bar at the bottom to be positioned correctly...
            ->add($square ? '' : 'px-2.5!')
            ->add('text-zinc-500 dark:text-white/80 ')
            // Styles for when this link is the "current" one...
            ->add('data-current:after:absolute data-current:after:-bottom-3 data-current:after:inset-x-0 data-current:after:h-[2px]')
            ->add([
                '[--hover-fill:color-mix(in_oklab,_var(--color-accent-content),_transparent_90%)]',

            ])
            ->add(match ($accent) {
                true => [
                    'hover:text-zinc-800 dark:hover:text-white',
                    'data-current:text-(--color-accent-content) hover:data-current:text-(--color-accent-content) hover:bg-zinc-800/5 dark:hover:bg-white/10 hover:data-current:bg-(--hover-fill)',
                    'data-current:after:bg-(--color-accent-content)',
                ],
                false => [
                    'hover:text-zinc-800 dark:hover:text-white',
                    'data-current:text-zinc-800 dark:data-current:text-zinc-100 hover:bg-zinc-100 dark:hover:bg-white/10',
                    'data-current:after:bg-zinc-800 dark:data-current:after:bg-white',
                ],
            });
        ?>

<?php $__blaze->ensureRequired('/var/www/html/mediction/otto.mediction.id/vendor/livewire/flux/src/../stubs/resources/views/flux/button-or-link.blade.php', $__blaze->compiledPath.'/baa340a3ce886ee4b23d507327022928.php'); ?>
<?php if (isset($__slotsbaa340a3ce886ee4b23d507327022928)) {
    $__slotsStackbaa340a3ce886ee4b23d507327022928[] = $__slotsbaa340a3ce886ee4b23d507327022928;
} ?>
<?php if (isset($__attrsbaa340a3ce886ee4b23d507327022928)) {
    $__attrsStackbaa340a3ce886ee4b23d507327022928[] = $__attrsbaa340a3ce886ee4b23d507327022928;
} ?>
<?php $__attrsbaa340a3ce886ee4b23d507327022928 = ['attributes' => $attributes->class($classes), 'dataFluxNavbarItems' => true]; ?>
<?php $__slotsbaa340a3ce886ee4b23d507327022928 = []; ?>
<?php $__blaze->pushData($__attrsbaa340a3ce886ee4b23d507327022928); ?>
<?php ob_start(); ?>
    <?php if ($icon) { ?>
        <div class="relative">
            <?php if (is_string($icon) && $icon !== '') { ?>
                <?php $blaze_memoized_key = Memo::key('flux::icon', ['icon' => $icon, 'variant' => $iconVariant, 'class' => $iconClasses]); ?><?php if ($blaze_memoized_key !== null && Memo::has($blaze_memoized_key)) { ?><?php echo Memo::get($blaze_memoized_key); ?><?php } else { ?><?php ob_start(); ?><?php $__blaze->ensureRequired('/var/www/html/mediction/otto.mediction.id/vendor/livewire/flux/src/../stubs/resources/views/flux/icon/index.blade.php', $__blaze->compiledPath.'/170a48480342b5ebcd5f1f0cde3a4d58.php'); ?>
<?php $__blaze->pushData(['icon' => $icon, 'variant' => $iconVariant, 'class' => $iconClasses]); ?>
<?php _170a48480342b5ebcd5f1f0cde3a4d58($__blaze, ['icon' => $icon, 'variant' => $iconVariant, 'class' => $iconClasses], [], ['icon', 'variant'], [], $__this ?? (isset($this) ? $this : null)); ?>
<?php $__blaze->popData(); ?><?php $blaze_memoized_html = ob_get_clean(); ?><?php if ($blaze_memoized_key !== null) {
                    Memo::put($blaze_memoized_key, $blaze_memoized_html);
                } ?><?php echo $blaze_memoized_html; ?><?php } ?>
            <?php } else { ?>
                <?php echo e($icon); ?>

            <?php } ?>

            <?php if ($iconDot) { ?>
                <div class="absolute top-[-2px] end-[-2px]">
                    <div class="size-[6px] rounded-full bg-zinc-500 dark:bg-zinc-400"></div>
                </div>
            <?php } ?>
        </div>
    <?php } ?>

    <?php if ($slot->isNotEmpty()) { ?>
        <div class="<?php echo e($icon ? 'ms-3' : ''); ?> flex-1 text-sm font-medium leading-none whitespace-nowrap [[data-nav-footer]_&]:hidden [[data-nav-sidebar]_[data-nav-footer]_&]:block" data-content><?php echo e($slot); ?></div>
    <?php } ?>

    <?php if (is_string($iconTrailing) && $iconTrailing !== '') { ?>
        <?php $blaze_memoized_key = Memo::key('flux::icon', ['icon' => $iconTrailing, 'variant' => 'micro', 'class' => 'size-4 ms-1']); ?><?php if ($blaze_memoized_key !== null && Memo::has($blaze_memoized_key)) { ?><?php echo Memo::get($blaze_memoized_key); ?><?php } else { ?><?php ob_start(); ?><?php $__blaze->ensureRequired('/var/www/html/mediction/otto.mediction.id/vendor/livewire/flux/src/../stubs/resources/views/flux/icon/index.blade.php', $__blaze->compiledPath.'/170a48480342b5ebcd5f1f0cde3a4d58.php'); ?>
<?php $__blaze->pushData(['icon' => $iconTrailing, 'variant' => 'micro', 'class' => 'size-4 ms-1']); ?>
<?php _170a48480342b5ebcd5f1f0cde3a4d58($__blaze, ['icon' => $iconTrailing, 'variant' => 'micro', 'class' => 'size-4 ms-1'], [], ['icon'], [], $__this ?? (isset($this) ? $this : null)); ?>
<?php $__blaze->popData(); ?><?php $blaze_memoized_html = ob_get_clean(); ?><?php if ($blaze_memoized_key !== null) {
            Memo::put($blaze_memoized_key, $blaze_memoized_html);
        } ?><?php echo $blaze_memoized_html; ?><?php } ?>
    <?php } elseif ($iconTrailing) { ?>
        <?php echo e($iconTrailing); ?>

    <?php } ?>

    <?php if (isset($badge) && $badge !== '') { ?>
        <?php $badgeAttributes = Flux::attributesAfter('badge:', $attributes, ['color' => $badgeColor, 'class' => 'ms-2']); ?>
        <?php $__blaze->ensureRequired('/var/www/html/mediction/otto.mediction.id/vendor/livewire/flux/src/../stubs/resources/views/flux/navbar/badge.blade.php', $__blaze->compiledPath.'/6b570ba44660c8afb4a515efd595e46a.php'); ?>
<?php if (isset($__slots6b570ba44660c8afb4a515efd595e46a)) {
            $__slotsStack6b570ba44660c8afb4a515efd595e46a[] = $__slots6b570ba44660c8afb4a515efd595e46a;
        } ?>
<?php if (isset($__attrs6b570ba44660c8afb4a515efd595e46a)) {
            $__attrsStack6b570ba44660c8afb4a515efd595e46a[] = $__attrs6b570ba44660c8afb4a515efd595e46a;
        } ?>
<?php $__attrs6b570ba44660c8afb4a515efd595e46a = ['attributes' => $badgeAttributes]; ?>
<?php $__slots6b570ba44660c8afb4a515efd595e46a = []; ?>
<?php $__blaze->pushData($__attrs6b570ba44660c8afb4a515efd595e46a); ?>
<?php ob_start(); ?><?php echo e($badge); ?><?php $__slots6b570ba44660c8afb4a515efd595e46a['slot'] = new ComponentSlot(trim(ob_get_clean()), []); ?>
<?php $__blaze->pushSlots($__slots6b570ba44660c8afb4a515efd595e46a); ?>
<?php _6b570ba44660c8afb4a515efd595e46a($__blaze, $__attrs6b570ba44660c8afb4a515efd595e46a, $__slots6b570ba44660c8afb4a515efd595e46a, ['attributes'], [], $__this ?? (isset($this) ? $this : null)); ?>
<?php if (! empty($__slotsStack6b570ba44660c8afb4a515efd595e46a)) {
            $__slots6b570ba44660c8afb4a515efd595e46a = array_pop($__slotsStack6b570ba44660c8afb4a515efd595e46a);
        } ?>
<?php if (! empty($__attrsStack6b570ba44660c8afb4a515efd595e46a)) {
            $__attrs6b570ba44660c8afb4a515efd595e46a = array_pop($__attrsStack6b570ba44660c8afb4a515efd595e46a);
        } ?>
<?php $__blaze->popData(); ?>
    <?php } ?>
<?php $__slotsbaa340a3ce886ee4b23d507327022928['slot'] = new ComponentSlot(trim(ob_get_clean()), []); ?>
<?php $__blaze->pushSlots($__slotsbaa340a3ce886ee4b23d507327022928); ?>
<?php _baa340a3ce886ee4b23d507327022928($__blaze, $__attrsbaa340a3ce886ee4b23d507327022928, $__slotsbaa340a3ce886ee4b23d507327022928, ['attributes', 'dataFluxNavbarItems'], ['dataFluxNavbarItems' => 'data-flux-navbar-items'], $__this ?? (isset($this) ? $this : null)); ?>
<?php if (! empty($__slotsStackbaa340a3ce886ee4b23d507327022928)) {
        $__slotsbaa340a3ce886ee4b23d507327022928 = array_pop($__slotsStackbaa340a3ce886ee4b23d507327022928);
    } ?>
<?php if (! empty($__attrsStackbaa340a3ce886ee4b23d507327022928)) {
        $__attrsbaa340a3ce886ee4b23d507327022928 = array_pop($__attrsStackbaa340a3ce886ee4b23d507327022928);
    } ?>
<?php $__blaze->popData(); ?>
<?php
        echo ltrim(ob_get_clean());
}
} ?><?php /**PATH /var/www/html/mediction/otto.mediction.id/vendor/livewire/flux/stubs/resources/views/flux/navbar/item.blade.php ENDPATH**/ ?>