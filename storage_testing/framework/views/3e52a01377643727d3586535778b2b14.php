<?php
use Illuminate\View\ComponentAttributeBag;
use Illuminate\View\ComponentSlot;
use Livewire\Blaze\Runtime\BlazeAttributeBag;

// [BlazeFolded]:{flux::container}:{/var/www/html/mediction/ravedental.mediction.id/vendor/livewire/flux/src/../stubs/resources/views/flux/container.blade.php}:{1781835918}?>
<?php
if (! function_exists('_3e52a01377643727d3586535778b2b14')) {
    function _3e52a01377643727d3586535778b2b14($__blaze, $__data = [], $__slots = [], $__bound = [], $__keys = [], $__this = null)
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
            'container' => null,
        ];
        $container ??= $attributes['container'] ?? $__defaults['container'];
        unset($attributes['container']);
        unset($__defaults);
        ?>

<?php if ($container) { ?>
    <?php ob_start(); ?><div class="mx-auto w-full [:where(&amp;)]:max-w-7xl px-6 lg:px-8 <?php echo $attributes->get('class'); ?>" data-flux-container>
    <?php ob_start(); ?>
        <?php echo e($slot); ?>

    <?php echo trim(ob_get_clean()); ?>

</div>
<?php echo ltrim(ob_get_clean()); ?>
<?php } else { ?>
    <?php echo e($slot); ?>

<?php } ?>
<?php
        echo ltrim(ob_get_clean());
}
} ?><?php /**PATH /var/www/html/mediction/ravedental.mediction.id/vendor/livewire/flux/stubs/resources/views/flux/with-container.blade.php ENDPATH**/ ?>