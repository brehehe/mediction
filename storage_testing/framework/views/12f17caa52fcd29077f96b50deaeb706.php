<div x-show="selected === <?php
use Illuminate\Support\Js;

echo Js::from($tab)->toHtml() ?>" role="tabpanel" x-init="tabs.push({ tab: <?php echo Js::from($tab)->toHtml() ?>, title: <?php echo Js::from($title)->toHtml() ?>, right: <?php echo Js::from($content['right'])->toHtml() ?>, left: <?php echo Js::from($content['left'])->toHtml() ?> });" aria-labelledby="<?php echo e($tab); ?>">
    <?php echo e($slot); ?>

</div>
<?php /**PATH /var/www/html/mediction/ravedental.mediction.id/vendor/tallstackui/tallstackui/src/resources/views/components/tab/items.blade.php ENDPATH**/ ?>