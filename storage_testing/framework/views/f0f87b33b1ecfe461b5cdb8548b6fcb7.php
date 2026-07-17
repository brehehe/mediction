<?php

use Illuminate\View\ComponentAttributeBag;
use Illuminate\View\ComponentSlot;
use Livewire\Blaze\Memoizer\Memo;
use Livewire\Blaze\Runtime\BlazeAttributeBag;

if (! function_exists('_f0f87b33b1ecfe461b5cdb8548b6fcb7')) {
    function _f0f87b33b1ecfe461b5cdb8548b6fcb7($__blaze, $__data = [], $__slots = [], $__bound = [], $__keys = [], $__this = null)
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

<?php $__blaze->ensureRequired('/var/www/html/mediction/ravedental.mediction.id/vendor/livewire/flux/src/../stubs/resources/views/flux/tooltip/index.blade.php', $__blaze->compiledPath.'/e35f68998dfb3adc7b76623e5e61e07c.php'); ?>
<?php if (isset($__slotse35f68998dfb3adc7b76623e5e61e07c)) {
    $__slotsStacke35f68998dfb3adc7b76623e5e61e07c[] = $__slotse35f68998dfb3adc7b76623e5e61e07c;
} ?>
<?php if (isset($__attrse35f68998dfb3adc7b76623e5e61e07c)) {
    $__attrsStacke35f68998dfb3adc7b76623e5e61e07c[] = $__attrse35f68998dfb3adc7b76623e5e61e07c;
} ?>
<?php $__attrse35f68998dfb3adc7b76623e5e61e07c = ['position' => $tooltipPosition]; ?>
<?php $__slotse35f68998dfb3adc7b76623e5e61e07c = []; ?>
<?php $__blaze->pushData($__attrse35f68998dfb3adc7b76623e5e61e07c); ?>
<?php ob_start(); ?>
    <?php $__blaze->ensureRequired('/var/www/html/mediction/ravedental.mediction.id/vendor/livewire/flux/src/../stubs/resources/views/flux/button-or-link.blade.php', $__blaze->compiledPath.'/71e0483d3731ecff2aab4114c4e449c7.php'); ?>
<?php if (isset($__slots71e0483d3731ecff2aab4114c4e449c7)) {
        $__slotsStack71e0483d3731ecff2aab4114c4e449c7[] = $__slots71e0483d3731ecff2aab4114c4e449c7;
    } ?>
<?php if (isset($__attrs71e0483d3731ecff2aab4114c4e449c7)) {
        $__attrsStack71e0483d3731ecff2aab4114c4e449c7[] = $__attrs71e0483d3731ecff2aab4114c4e449c7;
    } ?>
<?php $__attrs71e0483d3731ecff2aab4114c4e449c7 = ['attributes' => $attributes->class($classes), 'dataFluxSidebarItem' => true]; ?>
<?php $__slots71e0483d3731ecff2aab4114c4e449c7 = []; ?>
<?php $__blaze->pushData($__attrs71e0483d3731ecff2aab4114c4e449c7); ?>
<?php ob_start(); ?>
        <?php if ($icon) { ?>
            <div class="relative">
                <?php if (is_string($icon) && $icon !== '') { ?>
                    <?php $blaze_memoized_key = Memo::key('flux::icon', ['icon' => $icon, 'variant' => $iconVariant, 'class' => $iconClasses]); ?><?php if ($blaze_memoized_key !== null && Memo::has($blaze_memoized_key)) { ?><?php echo Memo::get($blaze_memoized_key); ?><?php } else { ?><?php ob_start(); ?><?php $__blaze->ensureRequired('/var/www/html/mediction/ravedental.mediction.id/vendor/livewire/flux/src/../stubs/resources/views/flux/icon/index.blade.php', $__blaze->compiledPath.'/e2082cfbfe2a1acc92e9b6dfd7865b0a.php'); ?>
<?php $__blaze->pushData(['icon' => $icon, 'variant' => $iconVariant, 'class' => $iconClasses]); ?>
<?php _e2082cfbfe2a1acc92e9b6dfd7865b0a($__blaze, ['icon' => $icon, 'variant' => $iconVariant, 'class' => $iconClasses], [], ['icon', 'variant'], [], $__this ?? (isset($this) ? $this : null)); ?>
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
            <?php $blaze_memoized_key = Memo::key('flux::icon', ['icon' => $iconTrailing, 'variant' => $iconVariant, 'class' => 'in-data-flux-sidebar-collapsed-desktop:not-in-data-flux-sidebar-group-dropdown:hidden size-4!']); ?><?php if ($blaze_memoized_key !== null && Memo::has($blaze_memoized_key)) { ?><?php echo Memo::get($blaze_memoized_key); ?><?php } else { ?><?php ob_start(); ?><?php $__blaze->ensureRequired('/var/www/html/mediction/ravedental.mediction.id/vendor/livewire/flux/src/../stubs/resources/views/flux/icon/index.blade.php', $__blaze->compiledPath.'/e2082cfbfe2a1acc92e9b6dfd7865b0a.php'); ?>
<?php $__blaze->pushData(['icon' => $iconTrailing, 'variant' => $iconVariant, 'class' => 'in-data-flux-sidebar-collapsed-desktop:not-in-data-flux-sidebar-group-dropdown:hidden size-4!']); ?>
<?php _e2082cfbfe2a1acc92e9b6dfd7865b0a($__blaze, ['icon' => $iconTrailing, 'variant' => $iconVariant, 'class' => 'in-data-flux-sidebar-collapsed-desktop:not-in-data-flux-sidebar-group-dropdown:hidden size-4!'], [], ['icon', 'variant'], [], $__this ?? (isset($this) ? $this : null)); ?>
<?php $__blaze->popData(); ?><?php $blaze_memoized_html = ob_get_clean(); ?><?php if ($blaze_memoized_key !== null) {
                Memo::put($blaze_memoized_key, $blaze_memoized_html);
            } ?><?php echo $blaze_memoized_html; ?><?php } ?>
        <?php } elseif ($iconTrailing) { ?>
            <?php echo e($iconTrailing); ?>

        <?php } ?>

        <?php if (isset($badge) && $badge !== '') { ?>
            <?php $badgeAttributes = Flux::attributesAfter('badge:', $attributes, ['color' => $badgeColor]); ?>
            <?php $__blaze->ensureRequired('/var/www/html/mediction/ravedental.mediction.id/vendor/livewire/flux/src/../stubs/resources/views/flux/navlist/badge.blade.php', $__blaze->compiledPath.'/5a324a86301a4ea374d00cff9a8c52a4.php'); ?>
<?php if (isset($__slots5a324a86301a4ea374d00cff9a8c52a4)) {
                $__slotsStack5a324a86301a4ea374d00cff9a8c52a4[] = $__slots5a324a86301a4ea374d00cff9a8c52a4;
            } ?>
<?php if (isset($__attrs5a324a86301a4ea374d00cff9a8c52a4)) {
                $__attrsStack5a324a86301a4ea374d00cff9a8c52a4[] = $__attrs5a324a86301a4ea374d00cff9a8c52a4;
            } ?>
<?php $__attrs5a324a86301a4ea374d00cff9a8c52a4 = ['attributes' => $badgeAttributes, 'class' => 'in-data-flux-sidebar-collapsed-desktop:not-in-data-flux-sidebar-group-dropdown:hidden']; ?>
<?php $__slots5a324a86301a4ea374d00cff9a8c52a4 = []; ?>
<?php $__blaze->pushData($__attrs5a324a86301a4ea374d00cff9a8c52a4); ?>
<?php ob_start(); ?><?php echo e($badge); ?><?php $__slots5a324a86301a4ea374d00cff9a8c52a4['slot'] = new ComponentSlot(trim(ob_get_clean()), []); ?>
<?php $__blaze->pushSlots($__slots5a324a86301a4ea374d00cff9a8c52a4); ?>
<?php _5a324a86301a4ea374d00cff9a8c52a4($__blaze, $__attrs5a324a86301a4ea374d00cff9a8c52a4, $__slots5a324a86301a4ea374d00cff9a8c52a4, ['attributes'], [], $__this ?? (isset($this) ? $this : null)); ?>
<?php if (! empty($__slotsStack5a324a86301a4ea374d00cff9a8c52a4)) {
                $__slots5a324a86301a4ea374d00cff9a8c52a4 = array_pop($__slotsStack5a324a86301a4ea374d00cff9a8c52a4);
            } ?>
<?php if (! empty($__attrsStack5a324a86301a4ea374d00cff9a8c52a4)) {
                $__attrs5a324a86301a4ea374d00cff9a8c52a4 = array_pop($__attrsStack5a324a86301a4ea374d00cff9a8c52a4);
            } ?>
<?php $__blaze->popData(); ?>
        <?php } ?>
    <?php $__slots71e0483d3731ecff2aab4114c4e449c7['slot'] = new ComponentSlot(trim(ob_get_clean()), []); ?>
<?php $__blaze->pushSlots($__slots71e0483d3731ecff2aab4114c4e449c7); ?>
<?php _71e0483d3731ecff2aab4114c4e449c7($__blaze, $__attrs71e0483d3731ecff2aab4114c4e449c7, $__slots71e0483d3731ecff2aab4114c4e449c7, ['attributes', 'dataFluxSidebarItem'], ['dataFluxSidebarItem' => 'data-flux-sidebar-item'], $__this ?? (isset($this) ? $this : null)); ?>
<?php if (! empty($__slotsStack71e0483d3731ecff2aab4114c4e449c7)) {
        $__slots71e0483d3731ecff2aab4114c4e449c7 = array_pop($__slotsStack71e0483d3731ecff2aab4114c4e449c7);
    } ?>
<?php if (! empty($__attrsStack71e0483d3731ecff2aab4114c4e449c7)) {
        $__attrs71e0483d3731ecff2aab4114c4e449c7 = array_pop($__attrsStack71e0483d3731ecff2aab4114c4e449c7);
    } ?>
<?php $__blaze->popData(); ?>

    <?php $__blaze->ensureRequired('/var/www/html/mediction/ravedental.mediction.id/vendor/livewire/flux/src/../stubs/resources/views/flux/tooltip/content.blade.php', $__blaze->compiledPath.'/5f59d210592fd98dac6d27253819b991.php'); ?>
<?php if (isset($__slots5f59d210592fd98dac6d27253819b991)) {
        $__slotsStack5f59d210592fd98dac6d27253819b991[] = $__slots5f59d210592fd98dac6d27253819b991;
    } ?>
<?php if (isset($__attrs5f59d210592fd98dac6d27253819b991)) {
        $__attrsStack5f59d210592fd98dac6d27253819b991[] = $__attrs5f59d210592fd98dac6d27253819b991;
    } ?>
<?php $__attrs5f59d210592fd98dac6d27253819b991 = ['kbd' => $tooltipKbd, 'class' => 'not-in-data-flux-sidebar-collapsed-desktop:hidden in-data-flux-sidebar-group-dropdown:hidden cursor-default']; ?>
<?php $__slots5f59d210592fd98dac6d27253819b991 = []; ?>
<?php $__blaze->pushData($__attrs5f59d210592fd98dac6d27253819b991); ?>
<?php ob_start(); ?>
        <?php echo e($tooltip); ?>

    <?php $__slots5f59d210592fd98dac6d27253819b991['slot'] = new ComponentSlot(trim(ob_get_clean()), []); ?>
<?php $__blaze->pushSlots($__slots5f59d210592fd98dac6d27253819b991); ?>
<?php _5f59d210592fd98dac6d27253819b991($__blaze, $__attrs5f59d210592fd98dac6d27253819b991, $__slots5f59d210592fd98dac6d27253819b991, ['kbd'], [], $__this ?? (isset($this) ? $this : null)); ?>
<?php if (! empty($__slotsStack5f59d210592fd98dac6d27253819b991)) {
        $__slots5f59d210592fd98dac6d27253819b991 = array_pop($__slotsStack5f59d210592fd98dac6d27253819b991);
    } ?>
<?php if (! empty($__attrsStack5f59d210592fd98dac6d27253819b991)) {
        $__attrs5f59d210592fd98dac6d27253819b991 = array_pop($__attrsStack5f59d210592fd98dac6d27253819b991);
    } ?>
<?php $__blaze->popData(); ?>
<?php $__slotse35f68998dfb3adc7b76623e5e61e07c['slot'] = new ComponentSlot(trim(ob_get_clean()), []); ?>
<?php $__blaze->pushSlots($__slotse35f68998dfb3adc7b76623e5e61e07c); ?>
<?php _e35f68998dfb3adc7b76623e5e61e07c($__blaze, $__attrse35f68998dfb3adc7b76623e5e61e07c, $__slotse35f68998dfb3adc7b76623e5e61e07c, ['position'], [], $__this ?? (isset($this) ? $this : null)); ?>
<?php if (! empty($__slotsStacke35f68998dfb3adc7b76623e5e61e07c)) {
        $__slotse35f68998dfb3adc7b76623e5e61e07c = array_pop($__slotsStacke35f68998dfb3adc7b76623e5e61e07c);
    } ?>
<?php if (! empty($__attrsStacke35f68998dfb3adc7b76623e5e61e07c)) {
        $__attrse35f68998dfb3adc7b76623e5e61e07c = array_pop($__attrsStacke35f68998dfb3adc7b76623e5e61e07c);
    } ?>
<?php $__blaze->popData(); ?><?php
        echo ltrim(ob_get_clean());
    }
} ?><?php /**PATH /var/www/html/mediction/ravedental.mediction.id/vendor/livewire/flux/stubs/resources/views/flux/sidebar/item.blade.php ENDPATH**/ ?>