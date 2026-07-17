<?php

use Illuminate\Support\Arr;
use Livewire\Mechanisms\ExtendBlade\ExtendBlade;

    $personalize = $classes();
?>

<label <?php if ($id) { ?> for="<?php echo e($id); ?>" <?php } ?> class="<?php echo Arr::toCssClasses([$personalize['text'], $personalize['error'] => $error && ! $invalidate]); ?>" <?php echo e($attributes); ?>>
    <?php echo $word; ?>

    <?php if (ExtendBlade::isRenderingLivewireComponent()) { ?><!--[if BLOCK]><![endif]--><?php } ?><?php if ($asterisk) { ?>
        <span class="<?php echo e($personalize['asterisk']); ?>">*</span>
    <?php } ?><?php if (ExtendBlade::isRenderingLivewireComponent()) { ?><!--[if ENDBLOCK]><![endif]--><?php } ?>
</label>
<?php /**PATH /var/www/html/mediction/ravedental.mediction.id/vendor/tallstackui/tallstackui/src/resources/views/components/form/label.blade.php ENDPATH**/ ?>