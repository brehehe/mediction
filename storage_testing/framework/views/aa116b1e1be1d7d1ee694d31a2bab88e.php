<?php

use Livewire\Mechanisms\ExtendBlade\ExtendBlade;

    $personalize = $classes();
?>

<?php if (ExtendBlade::isRenderingLivewireComponent()) { ?><!--[if BLOCK]><![endif]--><?php } ?><?php $__errorArgs = [$property];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) {
    if (isset($message)) {
        $__messageOriginal = $message;
    }
    $message = $__bag->first($__errorArgs[0]); ?>
    <span class="<?php echo e($personalize['text']); ?>">
        <?php echo e($message); ?>

    </span>
<?php unset($message);
    if (isset($__messageOriginal)) {
        $message = $__messageOriginal;
    }
}
unset($__errorArgs, $__bag); ?><?php if (ExtendBlade::isRenderingLivewireComponent()) { ?><!--[if ENDBLOCK]><![endif]--><?php } ?>
<?php /**PATH /var/www/html/mediction/ravedental.mediction.id/vendor/tallstackui/tallstackui/src/resources/views/components/form/error.blade.php ENDPATH**/ ?>