<div role="tabpanel"
     x-show="parseInt(selected) === <?php
use Illuminate\Support\Js;

echo e($step); ?>"
     x-init="steps.push({ step: <?php echo Js::from($step)->toHtml() ?>, title: <?php echo Js::from($title)->toHtml() ?>, description: <?php echo Js::from($description)->toHtml() ?>, completed: <?php echo Js::from($completed)->toHtml() ?> })">
    <?php echo e($slot); ?>

</div>
<?php /**PATH /var/www/html/mediction/ravedental.mediction.id/vendor/tallstackui/tallstackui/src/resources/views/components/step/items.blade.php ENDPATH**/ ?>