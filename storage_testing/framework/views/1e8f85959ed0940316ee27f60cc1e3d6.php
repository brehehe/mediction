<?php

use Illuminate\View\ComponentAttributeBag;
use Illuminate\View\ComponentSlot;
use Livewire\Blaze\Runtime\BlazeAttributeBag;

if (! function_exists('_1e8f85959ed0940316ee27f60cc1e3d6')) {
    function _1e8f85959ed0940316ee27f60cc1e3d6($__blaze, $__data = [], $__slots = [], $__bound = [], $__keys = [], $__this = null)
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
        $classes = Flux::classes('[grid-area:footer]')
            ->add($attributes->has('container') ? '' : 'p-6 lg:p-8');
        ?>

<div <?php echo e($attributes->class($classes)); ?> data-flux-footer>
    <?php $__blaze->ensureRequired('/var/www/html/mediction/ravedental.mediction.id/vendor/livewire/flux/src/../stubs/resources/views/flux/with-container.blade.php', $__blaze->compiledPath.'/57f2da775595b0ff7d37920f34c648e7.php'); ?>
<?php if (isset($__slots57f2da775595b0ff7d37920f34c648e7)) {
        $__slotsStack57f2da775595b0ff7d37920f34c648e7[] = $__slots57f2da775595b0ff7d37920f34c648e7;
    } ?>
<?php if (isset($__attrs57f2da775595b0ff7d37920f34c648e7)) {
        $__attrsStack57f2da775595b0ff7d37920f34c648e7[] = $__attrs57f2da775595b0ff7d37920f34c648e7;
    } ?>
<?php $__attrs57f2da775595b0ff7d37920f34c648e7 = ['attributes' => $attributes->except('class')->class('p-6 lg:p-8')]; ?>
<?php $__slots57f2da775595b0ff7d37920f34c648e7 = []; ?>
<?php $__blaze->pushData($__attrs57f2da775595b0ff7d37920f34c648e7); ?>
<?php ob_start(); ?>
        <?php echo e($slot); ?>

    <?php $__slots57f2da775595b0ff7d37920f34c648e7['slot'] = new ComponentSlot(trim(ob_get_clean()), []); ?>
<?php $__blaze->pushSlots($__slots57f2da775595b0ff7d37920f34c648e7); ?>
<?php _57f2da775595b0ff7d37920f34c648e7($__blaze, $__attrs57f2da775595b0ff7d37920f34c648e7, $__slots57f2da775595b0ff7d37920f34c648e7, ['attributes'], [], $__this ?? (isset($this) ? $this : null)); ?>
<?php if (! empty($__slotsStack57f2da775595b0ff7d37920f34c648e7)) {
        $__slots57f2da775595b0ff7d37920f34c648e7 = array_pop($__slotsStack57f2da775595b0ff7d37920f34c648e7);
    } ?>
<?php if (! empty($__attrsStack57f2da775595b0ff7d37920f34c648e7)) {
        $__attrs57f2da775595b0ff7d37920f34c648e7 = array_pop($__attrsStack57f2da775595b0ff7d37920f34c648e7);
    } ?>
<?php $__blaze->popData(); ?>
</div>
<?php
echo ltrim(ob_get_clean());
    }
} ?><?php /**PATH /var/www/html/mediction/ravedental.mediction.id/vendor/livewire/flux/stubs/resources/views/flux/footer.blade.php ENDPATH**/ ?>