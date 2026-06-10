<?php

use Illuminate\View\ComponentAttributeBag;
use Illuminate\View\ComponentSlot;
use Livewire\Blaze\Runtime\BlazeAttributeBag;

if (! function_exists('_547e9666f5760c870f9f76b9e5c59f10')) {
    function _547e9666f5760c870f9f76b9e5c59f10($__blaze, $__data = [], $__slots = [], $__bound = [], $__keys = [], $__this = null)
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
    <?php $__blaze->ensureRequired('/var/www/html/mediction/otto.mediction.id/vendor/livewire/flux/src/../stubs/resources/views/flux/with-container.blade.php', $__blaze->compiledPath.'/14ec7a845e512b204fc0281dc2db117f.php'); ?>
<?php if (isset($__slots14ec7a845e512b204fc0281dc2db117f)) {
        $__slotsStack14ec7a845e512b204fc0281dc2db117f[] = $__slots14ec7a845e512b204fc0281dc2db117f;
    } ?>
<?php if (isset($__attrs14ec7a845e512b204fc0281dc2db117f)) {
        $__attrsStack14ec7a845e512b204fc0281dc2db117f[] = $__attrs14ec7a845e512b204fc0281dc2db117f;
    } ?>
<?php $__attrs14ec7a845e512b204fc0281dc2db117f = ['attributes' => $attributes->except('class')->class('p-6 lg:p-8')]; ?>
<?php $__slots14ec7a845e512b204fc0281dc2db117f = []; ?>
<?php $__blaze->pushData($__attrs14ec7a845e512b204fc0281dc2db117f); ?>
<?php ob_start(); ?>
        <?php echo e($slot); ?>

    <?php $__slots14ec7a845e512b204fc0281dc2db117f['slot'] = new ComponentSlot(trim(ob_get_clean()), []); ?>
<?php $__blaze->pushSlots($__slots14ec7a845e512b204fc0281dc2db117f); ?>
<?php _14ec7a845e512b204fc0281dc2db117f($__blaze, $__attrs14ec7a845e512b204fc0281dc2db117f, $__slots14ec7a845e512b204fc0281dc2db117f, ['attributes'], [], $__this ?? (isset($this) ? $this : null)); ?>
<?php if (! empty($__slotsStack14ec7a845e512b204fc0281dc2db117f)) {
        $__slots14ec7a845e512b204fc0281dc2db117f = array_pop($__slotsStack14ec7a845e512b204fc0281dc2db117f);
    } ?>
<?php if (! empty($__attrsStack14ec7a845e512b204fc0281dc2db117f)) {
        $__attrs14ec7a845e512b204fc0281dc2db117f = array_pop($__attrsStack14ec7a845e512b204fc0281dc2db117f);
    } ?>
<?php $__blaze->popData(); ?>
</div>
<?php
echo ltrim(ob_get_clean());
    }
} ?><?php /**PATH /var/www/html/mediction/otto.mediction.id/vendor/livewire/flux/stubs/resources/views/flux/footer.blade.php ENDPATH**/ ?>