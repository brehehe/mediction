<?php

use Illuminate\View\ComponentAttributeBag;
use Illuminate\View\ComponentSlot;
use Livewire\Blaze\Runtime\BlazeAttributeBag;

if (! function_exists('_dc67df0f0f7081ed8215de0a942525ba')) {
    function _dc67df0f0f7081ed8215de0a942525ba($__blaze, $__data = [], $__slots = [], $__bound = [], $__keys = [], $__this = null)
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


<?php $tooltipPosition = $tooltipPosition ??= $attributes->pluck('tooltip:position'); ?>
<?php $tooltipKbd = $tooltipKbd ??= $attributes->pluck('tooltip:kbd'); ?>
<?php $tooltip = $tooltip ??= $attributes->pluck('tooltip'); ?>

<?php
        $__defaults = [
            'tooltipPosition' => 'right',
            'tooltipKbd' => null,
            'tooltip' => __('Toggle sidebar'),
            'inset' => null,
        ];
        $tooltipPosition ??= $attributes['tooltip-position'] ?? $attributes['tooltipPosition'] ?? $__defaults['tooltipPosition'];
        unset($attributes['tooltipPosition'], $attributes['tooltip-position']);
        $tooltipKbd ??= $attributes['tooltip-kbd'] ?? $attributes['tooltipKbd'] ?? $__defaults['tooltipKbd'];
        unset($attributes['tooltipKbd'], $attributes['tooltip-kbd']);
        $tooltip ??= $attributes['tooltip'] ?? $__defaults['tooltip'];
        unset($attributes['tooltip']);
        $inset ??= $attributes['inset'] ?? $__defaults['inset'];
        unset($attributes['inset']);
        unset($__defaults);
        ?>

<?php
        $classes = Flux::classes()
            ->add('w-10 h-8 flex items-center justify-center')
            ->add('in-data-flux-sidebar-collapsed-desktop:opacity-0')
            ->add('in-data-flux-sidebar-collapsed-desktop:absolute')
            ->add('in-data-flux-sidebar-collapsed-desktop:in-data-flux-sidebar-active:opacity-100')
            ->add($inset ? Flux::applyInset($inset, top: '-mt-2.5', right: '-me-2.5', bottom: '-mb-2.5', left: '-ms-2.5') : '');

        $buttonClasses = Flux::classes()
            ->add('size-10 relative items-center font-medium justify-center gap-2 whitespace-nowrap disabled:opacity-75 dark:disabled:opacity-75 disabled:cursor-default disabled:pointer-events-none text-sm rounded-lg inline-flex  bg-transparent hover:bg-zinc-800/5 dark:hover:bg-white/15 text-zinc-500 hover:text-zinc-800 dark:text-zinc-400 dark:hover:text-white')
            ->add('in-data-flux-sidebar-collapsed-desktop:cursor-e-resize rtl:in-data-flux-sidebar-collapsed-desktop:cursor-w-resize')
            ->add('[&[collapsible="mobile"]]:in-data-flux-sidebar-on-desktop:hidden')
            ->add('rtl:rotate-180');
        ?>

<ui-sidebar-toggle <?php echo e($attributes->class($classes)); ?> data-flux-sidebar-collapse>
    <?php $__blaze->ensureRequired('/var/www/html/mediction/otto.mediction.id/vendor/livewire/flux/src/../stubs/resources/views/flux/tooltip/index.blade.php', $__blaze->compiledPath.'/0af39d4714351f35606f87244e1602ef.php'); ?>
<?php if (isset($__slots0af39d4714351f35606f87244e1602ef)) {
        $__slotsStack0af39d4714351f35606f87244e1602ef[] = $__slots0af39d4714351f35606f87244e1602ef;
    } ?>
<?php if (isset($__attrs0af39d4714351f35606f87244e1602ef)) {
        $__attrsStack0af39d4714351f35606f87244e1602ef[] = $__attrs0af39d4714351f35606f87244e1602ef;
    } ?>
<?php $__attrs0af39d4714351f35606f87244e1602ef = ['content' => $tooltip, 'position' => $tooltipPosition, 'kbd' => $tooltipKbd]; ?>
<?php $__slots0af39d4714351f35606f87244e1602ef = []; ?>
<?php $__blaze->pushData($__attrs0af39d4714351f35606f87244e1602ef); ?>
<?php ob_start(); ?>
        <button type="button" class="<?php echo e($buttonClasses); ?>">
            <svg class="text-zinc-500 dark:text-zinc-400" width="20" height="20" viewBox="0 0 20 20" fill="none" xmlns="http://www.w3.org/2000/svg">
                <path d="M7.5 3.75V16.25M3.4375 16.25H16.5625C17.08 16.25 17.5 15.83 17.5 15.3125V4.6875C17.5 4.17 17.08 3.75 16.5625 3.75H3.4375C2.92 3.75 2.5 4.17 2.5 4.6875V15.3125C2.5 15.83 2.92 16.25 3.4375 16.25Z" stroke="currentColor" stroke-width="1.25" stroke-linecap="round" stroke-linejoin="round"></path>
            </svg>
        </button>
    <?php $__slots0af39d4714351f35606f87244e1602ef['slot'] = new ComponentSlot(trim(ob_get_clean()), []); ?>
<?php $__blaze->pushSlots($__slots0af39d4714351f35606f87244e1602ef); ?>
<?php _0af39d4714351f35606f87244e1602ef($__blaze, $__attrs0af39d4714351f35606f87244e1602ef, $__slots0af39d4714351f35606f87244e1602ef, ['content', 'position', 'kbd'], [], $__this ?? (isset($this) ? $this : null)); ?>
<?php if (! empty($__slotsStack0af39d4714351f35606f87244e1602ef)) {
        $__slots0af39d4714351f35606f87244e1602ef = array_pop($__slotsStack0af39d4714351f35606f87244e1602ef);
    } ?>
<?php if (! empty($__attrsStack0af39d4714351f35606f87244e1602ef)) {
        $__attrs0af39d4714351f35606f87244e1602ef = array_pop($__attrsStack0af39d4714351f35606f87244e1602ef);
    } ?>
<?php $__blaze->popData(); ?>
</ui-sidebar-toggle>
<?php
echo ltrim(ob_get_clean());
}
} ?><?php /**PATH /var/www/html/mediction/otto.mediction.id/vendor/livewire/flux/stubs/resources/views/flux/sidebar/collapse.blade.php ENDPATH**/ ?>