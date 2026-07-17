<?php

use Illuminate\View\ComponentAttributeBag;
use Illuminate\View\DynamicComponent;
use Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys;
use Livewire\Mechanisms\ExtendBlade\ExtendBlade;

$personalize = $classes();
?>

<div <?php echo e($attributes->class([
    $personalize['wrapper'],
    'justify-start' => $left && ! $middle && ! $right,
    'justify-center' => ! $left && $middle && ! $right,
    'justify-end' => ! $left && ! $middle && $right,
    'justify-between' => ((int) isset($left) + (int) isset($middle) + (int) isset($right)) >= 2,
])); ?>>
    <?php if (ExtendBlade::isRenderingLivewireComponent()) { ?><!--[if BLOCK]><![endif]--><?php } ?><?php if (! $withoutMobileButton || $left) { ?>
    <div class="<?php echo e($personalize['slots.left']); ?>">
        <?php if (ExtendBlade::isRenderingLivewireComponent()) { ?><!--[if BLOCK]><![endif]--><?php } ?><?php if (! $withoutMobileButton) { ?>
        <button x-on:click="tallStackUiMenuMobile = !tallStackUiMenuMobile" type="button" class="<?php echo e($personalize['button.class']); ?>">
            <?php if (isset($component)) {
                $__componentOriginal511d4862ff04963c3c16115c05a86a9d = $component;
            } ?>
<?php if (isset($attributes)) {
                $__attributesOriginal511d4862ff04963c3c16115c05a86a9d = $attributes;
            } ?>
<?php $component = DynamicComponent::resolve(['component' => TallStackUi::prefix('icon')] + (isset($attributes) && $attributes instanceof ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('dynamic-component'); ?>
<?php if ($component->shouldRender()) { ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof ComponentAttributeBag) { ?>
<?php $attributes = $attributes->except(DynamicComponent::ignoredParameterNames()); ?>
<?php } ?>
<?php $component->withAttributes(['icon' => TallStackUi::icon('bars-4'), 'internal' => true, 'class' => ''.e($personalize['button.icon.size']).'']); ?>
<?php SupportCompiledWireKeys::processComponentKey($component); ?>

<?php echo $__env->renderComponent(); ?>
<?php } ?>
<?php if (isset($__attributesOriginal511d4862ff04963c3c16115c05a86a9d)) { ?>
<?php $attributes = $__attributesOriginal511d4862ff04963c3c16115c05a86a9d; ?>
<?php unset($__attributesOriginal511d4862ff04963c3c16115c05a86a9d); ?>
<?php } ?>
<?php if (isset($__componentOriginal511d4862ff04963c3c16115c05a86a9d)) { ?>
<?php $component = $__componentOriginal511d4862ff04963c3c16115c05a86a9d; ?>
<?php unset($__componentOriginal511d4862ff04963c3c16115c05a86a9d); ?>
<?php } ?>
        </button>
        <?php } ?><?php if (ExtendBlade::isRenderingLivewireComponent()) { ?><!--[if ENDBLOCK]><![endif]--><?php } ?>
        <?php if (ExtendBlade::isRenderingLivewireComponent()) { ?><!--[if BLOCK]><![endif]--><?php } ?><?php if ($left) { ?>
            <?php echo e($left); ?>

        <?php } ?><?php if (ExtendBlade::isRenderingLivewireComponent()) { ?><!--[if ENDBLOCK]><![endif]--><?php } ?>
    </div>
    <?php } ?><?php if (ExtendBlade::isRenderingLivewireComponent()) { ?><!--[if ENDBLOCK]><![endif]--><?php } ?>
    <?php if (ExtendBlade::isRenderingLivewireComponent()) { ?><!--[if BLOCK]><![endif]--><?php } ?><?php if ($middle) { ?>
    <div class="<?php echo e($personalize['slots.middle']); ?>">
        <?php echo e($middle); ?>

    </div>
    <?php } ?><?php if (ExtendBlade::isRenderingLivewireComponent()) { ?><!--[if ENDBLOCK]><![endif]--><?php } ?>
    <?php if (ExtendBlade::isRenderingLivewireComponent()) { ?><!--[if BLOCK]><![endif]--><?php } ?><?php if ($right) { ?>
    <div class="<?php echo e($personalize['slots.right']); ?>">
        <?php echo e($right); ?>

    </div>
    <?php } ?><?php if (ExtendBlade::isRenderingLivewireComponent()) { ?><!--[if ENDBLOCK]><![endif]--><?php } ?>
    <?php echo e($slot); ?>

</div>
<?php /**PATH /var/www/html/mediction/ravedental.mediction.id/vendor/tallstackui/tallstackui/src/resources/views/components/layout/header.blade.php ENDPATH**/ ?>