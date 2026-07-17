<?php

use Illuminate\Support\Js;
use Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys;
use Livewire\Mechanisms\ExtendBlade\ExtendBlade;

    $personalize = $classes();
?>

<div wire:ignore>
    <button x-data="tallstackui_reaction(<?php echo $entangle; ?>, <?php echo Js::from($content($id))->toHtml() ?>, <?php echo Js::from($position)->toHtml() ?>)"
            x-on:click="show = !show"
            dusk="tallstackui_reaction_button"
            x-ref="button"
            class="<?php echo e($personalize['wrapper.first']); ?>"
            <?php echo e($attributes->only('x-on:react')); ?>

            id="<?php echo e($id); ?>">
        <div class="<?php echo e($personalize['wrapper.second']); ?>">
            <?php if (ExtendBlade::isRenderingLivewireComponent()) { ?><!--[if BLOCK]><![endif]--><?php } ?><?php if ($slot->isNotEmpty()) { ?>
                <?php echo e($slot); ?>

            <?php } else { ?>
                <?php if (ExtendBlade::isRenderingLivewireComponent()) { ?><!--[if BLOCK]><![endif]--><?php SupportCompiledWireKeys::openLoop(); ?><?php } ?><?php $__currentLoopData = $icons;
                $__env->addLoop($__currentLoopData);
                foreach ($__currentLoopData as $icon => $key) {
                    $__env->incrementLoopIndices();
                    $loop = $__env->getLastLoop(); ?><?php if (ExtendBlade::isRenderingLivewireComponent()) { ?><?php SupportCompiledWireKeys::startLoopIteration(); ?><?php } ?>
                    <?php if (ExtendBlade::isRenderingLivewireComponent()) { ?><!--[if BLOCK]><![endif]--><?php } ?><?php if ($loop->iteration <= 3) { ?>
                        <img class="<?php echo e($personalize['image']); ?>" src="https://fonts.gstatic.com/s/e/notoemoji/latest/<?php echo e($key); ?>/512.<?php echo e($extension); ?>">
                    <?php } ?><?php if (ExtendBlade::isRenderingLivewireComponent()) { ?><!--[if ENDBLOCK]><![endif]--><?php } ?>
                <?php if (ExtendBlade::isRenderingLivewireComponent()) { ?><?php SupportCompiledWireKeys::endLoop(); ?><?php } ?><?php } $__env->popLoop();
                $loop = $__env->getLastLoop(); ?><?php if (ExtendBlade::isRenderingLivewireComponent()) { ?><!--[if ENDBLOCK]><![endif]--><?php SupportCompiledWireKeys::closeLoop(); ?><?php } ?>
            <?php } ?><?php if (ExtendBlade::isRenderingLivewireComponent()) { ?><!--[if ENDBLOCK]><![endif]--><?php } ?>
        </div>
        <?php if (ExtendBlade::isRenderingLivewireComponent()) { ?><!--[if BLOCK]><![endif]--><?php } ?><?php if ($quantity) { ?>
            <?php if (ExtendBlade::isRenderingLivewireComponent()) { ?><!--[if BLOCK]><![endif]--><?php } ?><?php if (is_string($quantity)) { ?>
                <p class="<?php echo e($personalize['quantity']); ?>" x-text="quantity"></p>
            <?php } else { ?>
                <?php echo e($quantity); ?>

            <?php } ?><?php if (ExtendBlade::isRenderingLivewireComponent()) { ?><!--[if ENDBLOCK]><![endif]--><?php } ?>
        <?php } ?><?php if (ExtendBlade::isRenderingLivewireComponent()) { ?><!--[if ENDBLOCK]><![endif]--><?php } ?>
    </button>
</div>
<?php /**PATH /var/www/html/mediction/ravedental.mediction.id/vendor/tallstackui/tallstackui/src/resources/views/components/reaction.blade.php ENDPATH**/ ?>