<?php

use Illuminate\Support\Arr;
use Illuminate\View\AnonymousComponent;
use Illuminate\View\Compilers\BladeCompiler;
use Illuminate\View\ComponentAttributeBag;
use Illuminate\View\DynamicComponent;
use Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys;
use Livewire\Mechanisms\ExtendBlade\ExtendBlade;

    $personalize = $classes();
?>

<<?php echo e($tag); ?> <?php if ($href) { ?> href="<?php echo $href; ?>" <?php } else { ?> role="button" <?php } ?> <?php echo e($attributes->except('type')->class([
    $personalize['wrapper.class'],
    $personalize['wrapper.sizes.'.$size],
    $colors['background'],
    $personalize['wrapper.border.radius.rounded'] => ! $square && ! $round,
    $personalize['wrapper.border.radius.circle'] => ! $square && $round !== null,
])); ?> type="<?php echo e($attributes->get('type', $submit ? 'submit' : 'button')); ?>" <?php if ($livewire && $loading) { ?> wire:loading.attr="disabled" wire:loading.class="!cursor-wait" <?php } ?> <?php if ($tooltip) { ?> x-tooltip="<?php echo e($tooltip); ?>" <?php } ?>>
    <?php if (ExtendBlade::isRenderingLivewireComponent()) { ?><!--[if BLOCK]><![endif]--><?php } ?><?php if ($livewire && $loading && $position === 'left') { ?>
        <?php if (isset($component)) {
            $__componentOriginalc04097038db3b0d406796d5abe088a72 = $component;
        } ?>
<?php if (isset($attributes)) {
            $__attributesOriginalc04097038db3b0d406796d5abe088a72 = $attributes;
        } ?>
<?php $component = AnonymousComponent::resolve(['view' => 'tallstack-ui::components.icon.generic.loading-button', 'data' => ['loading' => $loading, 'delay' => $delay, 'class' => Arr::toCssClasses([
            'animate-spin',
            $personalize['icon.sizes.'.$size],
            $colors['icon'],
        ])]] + (isset($attributes) && $attributes instanceof ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('tallstack-ui::icon.generic.loading-button'); ?>
<?php if ($component->shouldRender()) { ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof ComponentAttributeBag) { ?>
<?php $attributes = $attributes->except(AnonymousComponent::ignoredParameterNames()); ?>
<?php } ?>
<?php $component->withAttributes(['loading' => BladeCompiler::sanitizeComponentAttribute($loading), 'delay' => BladeCompiler::sanitizeComponentAttribute($delay), 'class' => BladeCompiler::sanitizeComponentAttribute(Arr::toCssClasses([
            'animate-spin',
            $personalize['icon.sizes.'.$size],
            $colors['icon'],
        ]))]); ?>
<?php SupportCompiledWireKeys::processComponentKey($component); ?>

<?php echo $__env->renderComponent(); ?>
<?php } ?>
<?php if (isset($__attributesOriginalc04097038db3b0d406796d5abe088a72)) { ?>
<?php $attributes = $__attributesOriginalc04097038db3b0d406796d5abe088a72; ?>
<?php unset($__attributesOriginalc04097038db3b0d406796d5abe088a72); ?>
<?php } ?>
<?php if (isset($__componentOriginalc04097038db3b0d406796d5abe088a72)) { ?>
<?php $component = $__componentOriginalc04097038db3b0d406796d5abe088a72; ?>
<?php unset($__componentOriginalc04097038db3b0d406796d5abe088a72); ?>
<?php } ?>
    <?php } ?><?php if (ExtendBlade::isRenderingLivewireComponent()) { ?><!--[if ENDBLOCK]><![endif]--><?php } ?>
    <?php if (ExtendBlade::isRenderingLivewireComponent()) { ?><!--[if BLOCK]><![endif]--><?php } ?><?php if ($left) { ?>
        <?php echo $left; ?>

    <?php } elseif ($icon && $position === 'left') { ?>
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
<?php $component->withAttributes(['internal' => true, 'icon' => $icon, 'class' => Arr::toCssClasses([$personalize['icon.sizes.'.$size], $colors['icon']])]); ?>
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
    <?php } ?><?php if (ExtendBlade::isRenderingLivewireComponent()) { ?><!--[if ENDBLOCK]><![endif]--><?php } ?>
    <?php echo e($text ?? $slot); ?>

    <?php if (ExtendBlade::isRenderingLivewireComponent()) { ?><!--[if BLOCK]><![endif]--><?php } ?><?php if ($right) { ?>
        <?php echo $right; ?>

    <?php } elseif ($icon && $position === 'right') { ?>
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
<?php $component->withAttributes(['internal' => true, 'icon' => $icon, 'class' => Arr::toCssClasses([$personalize['icon.sizes.'.$size], $colors['icon']])]); ?>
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
    <?php } ?><?php if (ExtendBlade::isRenderingLivewireComponent()) { ?><!--[if ENDBLOCK]><![endif]--><?php } ?>
    <?php if (ExtendBlade::isRenderingLivewireComponent()) { ?><!--[if BLOCK]><![endif]--><?php } ?><?php if ($livewire && $loading && $position === 'right') { ?>
        <?php if (isset($component)) {
            $__componentOriginalc04097038db3b0d406796d5abe088a72 = $component;
        } ?>
<?php if (isset($attributes)) {
            $__attributesOriginalc04097038db3b0d406796d5abe088a72 = $attributes;
        } ?>
<?php $component = AnonymousComponent::resolve(['view' => 'tallstack-ui::components.icon.generic.loading-button', 'data' => ['loading' => $loading, 'delay' => $delay, 'class' => Arr::toCssClasses([
            'animate-spin',
            $personalize['icon.sizes.'.$size],
            $colors['icon'],
        ])]] + (isset($attributes) && $attributes instanceof ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('tallstack-ui::icon.generic.loading-button'); ?>
<?php if ($component->shouldRender()) { ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof ComponentAttributeBag) { ?>
<?php $attributes = $attributes->except(AnonymousComponent::ignoredParameterNames()); ?>
<?php } ?>
<?php $component->withAttributes(['loading' => BladeCompiler::sanitizeComponentAttribute($loading), 'delay' => BladeCompiler::sanitizeComponentAttribute($delay), 'class' => BladeCompiler::sanitizeComponentAttribute(Arr::toCssClasses([
            'animate-spin',
            $personalize['icon.sizes.'.$size],
            $colors['icon'],
        ]))]); ?>
<?php SupportCompiledWireKeys::processComponentKey($component); ?>

<?php echo $__env->renderComponent(); ?>
<?php } ?>
<?php if (isset($__attributesOriginalc04097038db3b0d406796d5abe088a72)) { ?>
<?php $attributes = $__attributesOriginalc04097038db3b0d406796d5abe088a72; ?>
<?php unset($__attributesOriginalc04097038db3b0d406796d5abe088a72); ?>
<?php } ?>
<?php if (isset($__componentOriginalc04097038db3b0d406796d5abe088a72)) { ?>
<?php $component = $__componentOriginalc04097038db3b0d406796d5abe088a72; ?>
<?php unset($__componentOriginalc04097038db3b0d406796d5abe088a72); ?>
<?php } ?>
    <?php } ?><?php if (ExtendBlade::isRenderingLivewireComponent()) { ?><!--[if ENDBLOCK]><![endif]--><?php } ?>
</<?php echo e($tag); ?>>
<?php /**PATH /var/www/html/mediction/ravedental.mediction.id/vendor/tallstackui/tallstackui/src/resources/views/components/button/button.blade.php ENDPATH**/ ?>