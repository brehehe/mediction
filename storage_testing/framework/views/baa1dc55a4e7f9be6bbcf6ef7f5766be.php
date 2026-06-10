<?php
use Illuminate\View\ComponentAttributeBag;
use Illuminate\View\ComponentSlot;
use Livewire\Blaze\Runtime\BlazeAttributeBag;
use Livewire\Mechanisms\ExtendBlade\ExtendBlade;

// [BlazeFolded]:{flux::sidebar.backdrop}:{/var/www/html/mediction/otto.mediction.id/vendor/livewire/flux/src/../stubs/resources/views/flux/sidebar/backdrop.blade.php}:{1776985208}?>
<?php
if (! function_exists('_baa1dc55a4e7f9be6bbcf6ef7f5766be')) {
    function _baa1dc55a4e7f9be6bbcf6ef7f5766be($__blaze, $__data = [], $__slots = [], $__bound = [], $__keys = [], $__this = null)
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


<?php
        $__defaults = [
            'collapsible' => null,
            'stashable' => null, // @deprecated
            'sticky' => null,
        ];
        $collapsible ??= $attributes['collapsible'] ?? $__defaults['collapsible'];
        unset($attributes['collapsible']);
        $stashable ??= $attributes['stashable'] ?? $__defaults['stashable'];
        unset($attributes['stashable']);
        $sticky ??= $attributes['sticky'] ?? $__defaults['sticky'];
        unset($attributes['sticky']);
        unset($__defaults);
        ?>

<?php
        $collapsibleOnMobile = $stashable || $collapsible === 'mobile' || $collapsible === true;

        if ($stashable && $collapsible === null) {
            $collapsible = 'mobile';
        }

        $classes = Flux::classes('[grid-area:sidebar]')
            ->add('z-1 flex flex-col gap-4 [:where(&)]:w-64 p-4')
            ->add('data-flux-sidebar-collapsed-desktop:w-14 data-flux-sidebar-collapsed-desktop:px-2')
            ->add('data-flux-sidebar-collapsed-desktop:cursor-e-resize rtl:data-flux-sidebar-collapsed-desktop:cursor-w-resize');

        if ($sticky) {
            $attributes = $attributes->merge([
                'class' => 'max-h-dvh overflow-y-auto overscroll-contain',
            ]);
        }

        if ($collapsibleOnMobile) {
            $attributes = $attributes->merge([
                // Prevent mobile sidebar from transitioning out on load...
                'x-init' => '$el.classList.add(\'transition-transform\')',
            ])->class([
                // Prevent mobile sidebar from flashing on-load...
                'max-lg:data-flux-sidebar-cloak:hidden',
                'data-flux-sidebar-on-mobile:data-flux-sidebar-collapsed-mobile:-translate-x-full data-flux-sidebar-on-mobile:data-flux-sidebar-collapsed-mobile:rtl:translate-x-full',
                'z-20! data-flux-sidebar-on-mobile:start-0! data-flux-sidebar-on-mobile:fixed! data-flux-sidebar-on-mobile:top-0! data-flux-sidebar-on-mobile:min-h-dvh! data-flux-sidebar-on-mobile:max-h-dvh!',
            ]);
        }
        ?>

<?php if (ExtendBlade::isRenderingLivewireComponent()) { ?><!--[if BLOCK]><![endif]--><?php } ?><?php if ($collapsibleOnMobile) { ?>
    <?php ob_start(); ?><ui-sidebar-toggle class="z-20 fixed inset-0 bg-black/10 hidden data-flux-sidebar-on-mobile:not-data-flux-sidebar-collapsed-mobile:block" data-flux-sidebar-backdrop></ui-sidebar-toggle>
<?php echo ltrim(ob_get_clean()); ?>
<?php } ?><?php if (ExtendBlade::isRenderingLivewireComponent()) { ?><!--[if ENDBLOCK]><![endif]--><?php } ?>

<ui-sidebar
    <?php echo e($attributes->class($classes)); ?>

    <?php if ($collapsible) { ?> collapsible="<?php echo e($collapsible === 'mobile' ? 'mobile' : 'true'); ?>" <?php } ?>
    <?php if ($stashable) { ?> stashable <?php } ?>
    <?php if ($sticky) { ?> sticky <?php } ?>
    x-data
    data-flux-sidebar-cloak
    data-flux-sidebar
>
    <?php echo e($slot); ?>

</ui-sidebar>
<?php
        echo ltrim(ob_get_clean());
}
} ?><?php /**PATH /var/www/html/mediction/otto.mediction.id/vendor/livewire/flux/stubs/resources/views/flux/sidebar/index.blade.php ENDPATH**/ ?>