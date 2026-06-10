<?php

use Illuminate\View\ComponentAttributeBag;
use Illuminate\View\ComponentSlot;
use Livewire\Blaze\Memoizer\Memo;
use Livewire\Blaze\Runtime\BlazeAttributeBag;

if (! function_exists('_a3efdc0980d6dede75597d4e62a4a1a0')) {
    function _a3efdc0980d6dede75597d4e62a4a1a0($__blaze, $__data = [], $__slots = [], $__bound = [], $__keys = [], $__this = null)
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
        $iconClasses = Flux::classes($square ? 'size-5!' : 'size-4!');

        $classes = Flux::classes()
            ->add('h-10 lg:h-8 relative flex items-center gap-3 rounded-lg')
            ->add($square ? 'px-2.5!' : '')
            ->add('py-0 text-start w-full px-3 my-px')
            ->add('text-zinc-500 dark:text-white/80')
            ->add(match ($variant) {
                'outline' => match ($accent) {
                    true => [
                        'data-current:text-(--color-accent-content) hover:data-current:text-(--color-accent-content)',
                        'data-current:bg-white dark:data-current:bg-white/[7%] data-current:border data-current:border-zinc-200 dark:data-current:border-transparent',
                        'hover:text-zinc-800 dark:hover:text-white dark:hover:bg-white/[7%] hover:bg-zinc-800/5 ',
                        'border border-transparent',
                    ],
                    false => [
                        'data-current:text-zinc-800 dark:data-current:text-zinc-100 data-current:border-zinc-200',
                        'data-current:bg-white dark:data-current:bg-white/10 data-current:border data-current:border-zinc-200 dark:data-current:border-white/10 data-current:shadow-xs',
                        'hover:text-zinc-800 dark:hover:text-white',
                    ],
                },
                default => match ($accent) {
                    true => [
                        'data-current:text-(--color-accent-content) hover:data-current:text-(--color-accent-content)',
                        'data-current:bg-zinc-800/[4%] dark:data-current:bg-white/[7%]',
                        'hover:text-zinc-800 dark:hover:text-white hover:bg-zinc-800/[4%] dark:hover:bg-white/[7%]',
                    ],
                    false => [
                        'data-current:text-zinc-800 dark:data-current:text-zinc-100',
                        'data-current:bg-zinc-800/[4%] dark:data-current:bg-white/10',
                        'hover:text-zinc-800 dark:hover:text-white hover:bg-zinc-800/[4%] dark:hover:bg-white/10',
                    ],
                },
            });
        ?>

<?php $__blaze->ensureRequired('/var/www/html/mediction/otto.mediction.id/vendor/livewire/flux/src/../stubs/resources/views/flux/button-or-link.blade.php', $__blaze->compiledPath.'/baa340a3ce886ee4b23d507327022928.php'); ?>
<?php if (isset($__slotsbaa340a3ce886ee4b23d507327022928)) {
    $__slotsStackbaa340a3ce886ee4b23d507327022928[] = $__slotsbaa340a3ce886ee4b23d507327022928;
} ?>
<?php if (isset($__attrsbaa340a3ce886ee4b23d507327022928)) {
    $__attrsStackbaa340a3ce886ee4b23d507327022928[] = $__attrsbaa340a3ce886ee4b23d507327022928;
} ?>
<?php $__attrsbaa340a3ce886ee4b23d507327022928 = ['attributes' => $attributes->class($classes), 'dataFluxNavlistItem' => true]; ?>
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
        <div class="flex-1 text-sm font-medium leading-none whitespace-nowrap [[data-nav-footer]_&]:hidden [[data-nav-sidebar]_[data-nav-footer]_&]:block" data-content><?php echo e($slot); ?></div>
    <?php } ?>

    <?php if (is_string($iconTrailing) && $iconTrailing !== '') { ?>
        <?php $blaze_memoized_key = Memo::key('flux::icon', ['icon' => $iconTrailing, 'variant' => $iconVariant, 'class' => 'size-4!']); ?><?php if ($blaze_memoized_key !== null && Memo::has($blaze_memoized_key)) { ?><?php echo Memo::get($blaze_memoized_key); ?><?php } else { ?><?php ob_start(); ?><?php $__blaze->ensureRequired('/var/www/html/mediction/otto.mediction.id/vendor/livewire/flux/src/../stubs/resources/views/flux/icon/index.blade.php', $__blaze->compiledPath.'/170a48480342b5ebcd5f1f0cde3a4d58.php'); ?>
<?php $__blaze->pushData(['icon' => $iconTrailing, 'variant' => $iconVariant, 'class' => 'size-4!']); ?>
<?php _170a48480342b5ebcd5f1f0cde3a4d58($__blaze, ['icon' => $iconTrailing, 'variant' => $iconVariant, 'class' => 'size-4!'], [], ['icon', 'variant'], [], $__this ?? (isset($this) ? $this : null)); ?>
<?php $__blaze->popData(); ?><?php $blaze_memoized_html = ob_get_clean(); ?><?php if ($blaze_memoized_key !== null) {
            Memo::put($blaze_memoized_key, $blaze_memoized_html);
        } ?><?php echo $blaze_memoized_html; ?><?php } ?>
    <?php } elseif ($iconTrailing) { ?>
        <?php echo e($iconTrailing); ?>

    <?php } ?>

    <?php if (isset($badge) && $badge !== '') { ?>
        <?php $badgeAttributes = Flux::attributesAfter('badge:', $attributes, ['color' => $badgeColor]); ?>
        <?php $__blaze->ensureRequired('/var/www/html/mediction/otto.mediction.id/vendor/livewire/flux/src/../stubs/resources/views/flux/navlist/badge.blade.php', $__blaze->compiledPath.'/20c877bcd1626232b7148ecc50316d49.php'); ?>
<?php if (isset($__slots20c877bcd1626232b7148ecc50316d49)) {
            $__slotsStack20c877bcd1626232b7148ecc50316d49[] = $__slots20c877bcd1626232b7148ecc50316d49;
        } ?>
<?php if (isset($__attrs20c877bcd1626232b7148ecc50316d49)) {
            $__attrsStack20c877bcd1626232b7148ecc50316d49[] = $__attrs20c877bcd1626232b7148ecc50316d49;
        } ?>
<?php $__attrs20c877bcd1626232b7148ecc50316d49 = ['attributes' => $badgeAttributes]; ?>
<?php $__slots20c877bcd1626232b7148ecc50316d49 = []; ?>
<?php $__blaze->pushData($__attrs20c877bcd1626232b7148ecc50316d49); ?>
<?php ob_start(); ?><?php echo e($badge); ?><?php $__slots20c877bcd1626232b7148ecc50316d49['slot'] = new ComponentSlot(trim(ob_get_clean()), []); ?>
<?php $__blaze->pushSlots($__slots20c877bcd1626232b7148ecc50316d49); ?>
<?php _20c877bcd1626232b7148ecc50316d49($__blaze, $__attrs20c877bcd1626232b7148ecc50316d49, $__slots20c877bcd1626232b7148ecc50316d49, ['attributes'], [], $__this ?? (isset($this) ? $this : null)); ?>
<?php if (! empty($__slotsStack20c877bcd1626232b7148ecc50316d49)) {
            $__slots20c877bcd1626232b7148ecc50316d49 = array_pop($__slotsStack20c877bcd1626232b7148ecc50316d49);
        } ?>
<?php if (! empty($__attrsStack20c877bcd1626232b7148ecc50316d49)) {
            $__attrs20c877bcd1626232b7148ecc50316d49 = array_pop($__attrsStack20c877bcd1626232b7148ecc50316d49);
        } ?>
<?php $__blaze->popData(); ?>
    <?php } ?>
<?php $__slotsbaa340a3ce886ee4b23d507327022928['slot'] = new ComponentSlot(trim(ob_get_clean()), []); ?>
<?php $__blaze->pushSlots($__slotsbaa340a3ce886ee4b23d507327022928); ?>
<?php _baa340a3ce886ee4b23d507327022928($__blaze, $__attrsbaa340a3ce886ee4b23d507327022928, $__slotsbaa340a3ce886ee4b23d507327022928, ['attributes', 'dataFluxNavlistItem'], ['dataFluxNavlistItem' => 'data-flux-navlist-item'], $__this ?? (isset($this) ? $this : null)); ?>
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
} ?><?php /**PATH /var/www/html/mediction/otto.mediction.id/vendor/livewire/flux/src/../stubs/resources/views/flux/navlist/item.blade.php ENDPATH**/ ?>