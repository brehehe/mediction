<?php

use Illuminate\View\ComponentAttributeBag;
use Illuminate\View\ComponentSlot;
use Livewire\Blaze\Memoizer\Memo;
use Livewire\Blaze\Runtime\BlazeAttributeBag;

if (! function_exists('_62af944b4a3273954f516e231dfe6ddc')) {
    function _62af944b4a3273954f516e231dfe6ddc($__blaze, $__data = [], $__slots = [], $__bound = [], $__keys = [], $__this = null)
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


<?php $tooltipPosition = $tooltipPosition ??= $attributes->pluck('tooltip:position'); ?>
<?php $tooltipKbd = $tooltipKbd ??= $attributes->pluck('tooltip:kbd'); ?>
<?php $tooltip = $tooltip ??= $attributes->pluck('tooltip'); ?>
<?php $iconTrailing ??= $attributes->pluck('icon:trailing'); ?>
<?php $iconVariant ??= $attributes->pluck('icon:variant'); ?>

<?php
        $__defaults = [
            'tooltipPosition' => 'right',
            'tooltipKbd' => null,
            'tooltip' => null,
            'iconVariant' => 'outline',
            'iconTrailing' => null,
            'badgeColor' => null,
            'iconDot' => null,
            'accent' => true,
            'badge' => null,
            'icon' => null,
        ];
        $tooltipPosition ??= $attributes['tooltip-position'] ?? $attributes['tooltipPosition'] ?? $__defaults['tooltipPosition'];
        unset($attributes['tooltipPosition'], $attributes['tooltip-position']);
        $tooltipKbd ??= $attributes['tooltip-kbd'] ?? $attributes['tooltipKbd'] ?? $__defaults['tooltipKbd'];
        unset($attributes['tooltipKbd'], $attributes['tooltip-kbd']);
        $tooltip ??= $attributes['tooltip'] ?? $__defaults['tooltip'];
        unset($attributes['tooltip']);
        $iconVariant ??= $attributes['icon-variant'] ?? $attributes['iconVariant'] ?? $__defaults['iconVariant'];
        unset($attributes['iconVariant'], $attributes['icon-variant']);
        $iconTrailing ??= $attributes['icon-trailing'] ?? $attributes['iconTrailing'] ?? $__defaults['iconTrailing'];
        unset($attributes['iconTrailing'], $attributes['icon-trailing']);
        $badgeColor ??= $attributes['badge-color'] ?? $attributes['badgeColor'] ?? $__defaults['badgeColor'];
        unset($attributes['badgeColor'], $attributes['badge-color']);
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
        $tooltip ??= $slot->isNotEmpty() ? (string) $slot : null;

        // Size-up icons in square/icon-only buttons...
        $iconClasses = Flux::classes('size-4')
            ->add('in-data-flux-sidebar-group-dropdown:text-zinc-400! dark:in-data-flux-sidebar-group-dropdown:text-white/80!')
            ->add('[[data-flux-sidebar-item]:hover_&]:text-current!');

        $classes = Flux::classes()
            ->add('h-8 in-data-flux-sidebar-on-mobile:h-10 relative flex items-center gap-3 rounded-lg')
            ->add('in-data-flux-sidebar-collapsed-desktop:w-10 in-data-flux-sidebar-collapsed-desktop:justify-center')
            ->add('py-0 text-start w-full px-3 has-data-flux-navlist-badge:not-in-data-flux-sidebar-collapsed-desktop:pe-1.5 my-px')
            ->add('text-zinc-500 dark:text-white/80')
            ->add(match ($accent) {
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
            })
            // Override the default styles to match dropdowns for when the item is inside a collapsed group dropdown...
            ->add('in-data-flux-sidebar-group-dropdown:w-auto! in-data-flux-sidebar-group-dropdown:px-2!')
            ->add('in-data-flux-sidebar-group-dropdown:text-zinc-800! in-data-flux-sidebar-group-dropdown:bg-white! in-data-flux-sidebar-group-dropdown:hover:bg-zinc-50!')
            ->add('dark:in-data-flux-sidebar-group-dropdown:text-white! dark:in-data-flux-sidebar-group-dropdown:bg-transparent! dark:in-data-flux-sidebar-group-dropdown:hover:bg-zinc-600!');
        ?>

<?php $__blaze->ensureRequired('/var/www/html/mediction/otto.mediction.id/vendor/livewire/flux/src/../stubs/resources/views/flux/tooltip/index.blade.php', $__blaze->compiledPath.'/0af39d4714351f35606f87244e1602ef.php'); ?>
<?php if (isset($__slots0af39d4714351f35606f87244e1602ef)) {
    $__slotsStack0af39d4714351f35606f87244e1602ef[] = $__slots0af39d4714351f35606f87244e1602ef;
} ?>
<?php if (isset($__attrs0af39d4714351f35606f87244e1602ef)) {
    $__attrsStack0af39d4714351f35606f87244e1602ef[] = $__attrs0af39d4714351f35606f87244e1602ef;
} ?>
<?php $__attrs0af39d4714351f35606f87244e1602ef = ['position' => $tooltipPosition]; ?>
<?php $__slots0af39d4714351f35606f87244e1602ef = []; ?>
<?php $__blaze->pushData($__attrs0af39d4714351f35606f87244e1602ef); ?>
<?php ob_start(); ?>
    <?php $__blaze->ensureRequired('/var/www/html/mediction/otto.mediction.id/vendor/livewire/flux/src/../stubs/resources/views/flux/button-or-link.blade.php', $__blaze->compiledPath.'/baa340a3ce886ee4b23d507327022928.php'); ?>
<?php if (isset($__slotsbaa340a3ce886ee4b23d507327022928)) {
        $__slotsStackbaa340a3ce886ee4b23d507327022928[] = $__slotsbaa340a3ce886ee4b23d507327022928;
    } ?>
<?php if (isset($__attrsbaa340a3ce886ee4b23d507327022928)) {
        $__attrsStackbaa340a3ce886ee4b23d507327022928[] = $__attrsbaa340a3ce886ee4b23d507327022928;
    } ?>
<?php $__attrsbaa340a3ce886ee4b23d507327022928 = ['attributes' => $attributes->class($classes), 'dataFluxSidebarItem' => true]; ?>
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
            <div class="
                in-data-flux-sidebar-collapsed-desktop:not-in-data-flux-sidebar-group-dropdown:hidden
                flex-1 text-sm font-medium truncate [[data-nav-footer]_&]:hidden [[data-nav-sidebar]_[data-nav-footer]_&]:block" data-content><?php echo e($slot); ?></div>
        <?php } ?>

        <?php if (is_string($iconTrailing) && $iconTrailing !== '') { ?>
            <?php $blaze_memoized_key = Memo::key('flux::icon', ['icon' => $iconTrailing, 'variant' => $iconVariant, 'class' => 'in-data-flux-sidebar-collapsed-desktop:not-in-data-flux-sidebar-group-dropdown:hidden size-4!']); ?><?php if ($blaze_memoized_key !== null && Memo::has($blaze_memoized_key)) { ?><?php echo Memo::get($blaze_memoized_key); ?><?php } else { ?><?php ob_start(); ?><?php $__blaze->ensureRequired('/var/www/html/mediction/otto.mediction.id/vendor/livewire/flux/src/../stubs/resources/views/flux/icon/index.blade.php', $__blaze->compiledPath.'/170a48480342b5ebcd5f1f0cde3a4d58.php'); ?>
<?php $__blaze->pushData(['icon' => $iconTrailing, 'variant' => $iconVariant, 'class' => 'in-data-flux-sidebar-collapsed-desktop:not-in-data-flux-sidebar-group-dropdown:hidden size-4!']); ?>
<?php _170a48480342b5ebcd5f1f0cde3a4d58($__blaze, ['icon' => $iconTrailing, 'variant' => $iconVariant, 'class' => 'in-data-flux-sidebar-collapsed-desktop:not-in-data-flux-sidebar-group-dropdown:hidden size-4!'], [], ['icon', 'variant'], [], $__this ?? (isset($this) ? $this : null)); ?>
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
<?php $__attrs20c877bcd1626232b7148ecc50316d49 = ['attributes' => $badgeAttributes, 'class' => 'in-data-flux-sidebar-collapsed-desktop:not-in-data-flux-sidebar-group-dropdown:hidden']; ?>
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
<?php _baa340a3ce886ee4b23d507327022928($__blaze, $__attrsbaa340a3ce886ee4b23d507327022928, $__slotsbaa340a3ce886ee4b23d507327022928, ['attributes', 'dataFluxSidebarItem'], ['dataFluxSidebarItem' => 'data-flux-sidebar-item'], $__this ?? (isset($this) ? $this : null)); ?>
<?php if (! empty($__slotsStackbaa340a3ce886ee4b23d507327022928)) {
        $__slotsbaa340a3ce886ee4b23d507327022928 = array_pop($__slotsStackbaa340a3ce886ee4b23d507327022928);
    } ?>
<?php if (! empty($__attrsStackbaa340a3ce886ee4b23d507327022928)) {
        $__attrsbaa340a3ce886ee4b23d507327022928 = array_pop($__attrsStackbaa340a3ce886ee4b23d507327022928);
    } ?>
<?php $__blaze->popData(); ?>

    <?php $__blaze->ensureRequired('/var/www/html/mediction/otto.mediction.id/vendor/livewire/flux/src/../stubs/resources/views/flux/tooltip/content.blade.php', $__blaze->compiledPath.'/1c0c1d271d648cc0afbe89360904d536.php'); ?>
<?php if (isset($__slots1c0c1d271d648cc0afbe89360904d536)) {
        $__slotsStack1c0c1d271d648cc0afbe89360904d536[] = $__slots1c0c1d271d648cc0afbe89360904d536;
    } ?>
<?php if (isset($__attrs1c0c1d271d648cc0afbe89360904d536)) {
        $__attrsStack1c0c1d271d648cc0afbe89360904d536[] = $__attrs1c0c1d271d648cc0afbe89360904d536;
    } ?>
<?php $__attrs1c0c1d271d648cc0afbe89360904d536 = ['kbd' => $tooltipKbd, 'class' => 'not-in-data-flux-sidebar-collapsed-desktop:hidden in-data-flux-sidebar-group-dropdown:hidden cursor-default']; ?>
<?php $__slots1c0c1d271d648cc0afbe89360904d536 = []; ?>
<?php $__blaze->pushData($__attrs1c0c1d271d648cc0afbe89360904d536); ?>
<?php ob_start(); ?>
        <?php echo e($tooltip); ?>

    <?php $__slots1c0c1d271d648cc0afbe89360904d536['slot'] = new ComponentSlot(trim(ob_get_clean()), []); ?>
<?php $__blaze->pushSlots($__slots1c0c1d271d648cc0afbe89360904d536); ?>
<?php _1c0c1d271d648cc0afbe89360904d536($__blaze, $__attrs1c0c1d271d648cc0afbe89360904d536, $__slots1c0c1d271d648cc0afbe89360904d536, ['kbd'], [], $__this ?? (isset($this) ? $this : null)); ?>
<?php if (! empty($__slotsStack1c0c1d271d648cc0afbe89360904d536)) {
        $__slots1c0c1d271d648cc0afbe89360904d536 = array_pop($__slotsStack1c0c1d271d648cc0afbe89360904d536);
    } ?>
<?php if (! empty($__attrsStack1c0c1d271d648cc0afbe89360904d536)) {
        $__attrs1c0c1d271d648cc0afbe89360904d536 = array_pop($__attrsStack1c0c1d271d648cc0afbe89360904d536);
    } ?>
<?php $__blaze->popData(); ?>
<?php $__slots0af39d4714351f35606f87244e1602ef['slot'] = new ComponentSlot(trim(ob_get_clean()), []); ?>
<?php $__blaze->pushSlots($__slots0af39d4714351f35606f87244e1602ef); ?>
<?php _0af39d4714351f35606f87244e1602ef($__blaze, $__attrs0af39d4714351f35606f87244e1602ef, $__slots0af39d4714351f35606f87244e1602ef, ['position'], [], $__this ?? (isset($this) ? $this : null)); ?>
<?php if (! empty($__slotsStack0af39d4714351f35606f87244e1602ef)) {
        $__slots0af39d4714351f35606f87244e1602ef = array_pop($__slotsStack0af39d4714351f35606f87244e1602ef);
    } ?>
<?php if (! empty($__attrsStack0af39d4714351f35606f87244e1602ef)) {
        $__attrs0af39d4714351f35606f87244e1602ef = array_pop($__attrsStack0af39d4714351f35606f87244e1602ef);
    } ?>
<?php $__blaze->popData(); ?><?php
        echo ltrim(ob_get_clean());
}
} ?><?php /**PATH /var/www/html/mediction/otto.mediction.id/vendor/livewire/flux/stubs/resources/views/flux/sidebar/item.blade.php ENDPATH**/ ?>