<?php

use Illuminate\View\AnonymousComponent;
use Illuminate\View\ComponentAttributeBag;
use Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys;
use Livewire\Mechanisms\ExtendBlade\ExtendBlade;

    $personalize = $classes();
?>

<span <?php echo e($attributes->class([
    'rounded-md' => ! $round && ! $square,
    'rounded-full' => $round,
    $personalize['wrapper.class'],
    $personalize['wrapper.sizes.'.$size],
    $colors['background'],
    $colors['text'],
])); ?>>
    <?php if (ExtendBlade::isRenderingLivewireComponent()) { ?><!--[if BLOCK]><![endif]--><?php } ?><?php if ($left) { ?>
        <?php echo e($left); ?>

    <?php } ?><?php if (ExtendBlade::isRenderingLivewireComponent()) { ?><!--[if ENDBLOCK]><![endif]--><?php } ?>
    <?php echo e(__('tallstack-ui::messages.environment.environment')); ?>: <?php echo e(str(app()->environment())->title()); ?>

    <?php if (ExtendBlade::isRenderingLivewireComponent()) { ?><!--[if BLOCK]><![endif]--><?php } ?><?php if ($branch) { ?>
        (<?php echo e(__('tallstack-ui::messages.environment.branch')); ?>: <?php if (isset($component)) {
            $__componentOriginal8be4ae206c32e1dab9a7592241490b13 = $component;
        } ?>
<?php if (isset($attributes)) {
            $__attributesOriginal8be4ae206c32e1dab9a7592241490b13 = $attributes;
        } ?>
<?php $component = AnonymousComponent::resolve(['view' => 'tallstack-ui::components.icon.generic.fork', 'data' => ['class' => 'w-4 h-4']] + (isset($attributes) && $attributes instanceof ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('tallstack-ui::icon.generic.fork'); ?>
<?php if ($component->shouldRender()) { ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof ComponentAttributeBag) { ?>
<?php $attributes = $attributes->except(AnonymousComponent::ignoredParameterNames()); ?>
<?php } ?>
<?php $component->withAttributes(['class' => 'w-4 h-4']); ?>
<?php SupportCompiledWireKeys::processComponentKey($component); ?>

<?php echo $__env->renderComponent(); ?>
<?php } ?>
<?php if (isset($__attributesOriginal8be4ae206c32e1dab9a7592241490b13)) { ?>
<?php $attributes = $__attributesOriginal8be4ae206c32e1dab9a7592241490b13; ?>
<?php unset($__attributesOriginal8be4ae206c32e1dab9a7592241490b13); ?>
<?php } ?>
<?php if (isset($__componentOriginal8be4ae206c32e1dab9a7592241490b13)) { ?>
<?php $component = $__componentOriginal8be4ae206c32e1dab9a7592241490b13; ?>
<?php unset($__componentOriginal8be4ae206c32e1dab9a7592241490b13); ?>
<?php } ?> <?php echo e($branch); ?>)
    <?php } ?><?php if (ExtendBlade::isRenderingLivewireComponent()) { ?><!--[if ENDBLOCK]><![endif]--><?php } ?>
    <?php if (ExtendBlade::isRenderingLivewireComponent()) { ?><!--[if BLOCK]><![endif]--><?php } ?><?php if ($right) { ?>
        <?php echo e($right); ?>

    <?php } ?><?php if (ExtendBlade::isRenderingLivewireComponent()) { ?><!--[if ENDBLOCK]><![endif]--><?php } ?>
</span>
<?php /**PATH /var/www/html/mediction/ravedental.mediction.id/vendor/tallstackui/tallstackui/src/resources/views/components/environment.blade.php ENDPATH**/ ?>