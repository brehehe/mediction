<div class="<?php
use Illuminate\Support\Arr;
use Livewire\Mechanisms\ExtendBlade\ExtendBlade;

echo Arr::toCssClasses([$personalize['simple.wrapper'], $personalize['sizes.'.$size]]); ?>"
     role="progressbar"
     aria-valuenow="<?php echo e($percent); ?>"
     aria-valuemin="0"
     aria-valuemax="100">
    <div class="<?php echo Arr::toCssClasses([$personalize['simple.progress'], $colors['background']]); ?>"
         style="width: <?php echo e($percent); ?>%">
          <?php if (ExtendBlade::isRenderingLivewireComponent()) { ?><!--[if BLOCK]><![endif]--><?php } ?><?php if (! $withoutText) { ?>
               <?php echo e($percent); ?>%
          <?php } ?><?php if (ExtendBlade::isRenderingLivewireComponent()) { ?><!--[if ENDBLOCK]><![endif]--><?php } ?>    
     </div>
</div>
<?php /**PATH /var/www/html/mediction/ravedental.mediction.id/vendor/tallstackui/tallstackui/src/resources/views/components/progress/variations/simple.blade.php ENDPATH**/ ?>