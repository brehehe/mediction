<?php

use Illuminate\Support\Js;
use Illuminate\View\ComponentAttributeBag;
use Illuminate\View\DynamicComponent;
use Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys;
use Livewire\Mechanisms\ExtendBlade\ExtendBlade;

$personalize = $classes();
?>

<?php if (isset($component)) {
    $__componentOriginal511d4862ff04963c3c16115c05a86a9d = $component;
} ?>
<?php if (isset($attributes)) {
    $__attributesOriginal511d4862ff04963c3c16115c05a86a9d = $attributes;
} ?>
<?php $component = DynamicComponent::resolve(['component' => TallStackUi::prefix('wrapper.input')] + (isset($attributes) && $attributes instanceof ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('dynamic-component'); ?>
<?php if ($component->shouldRender()) { ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof ComponentAttributeBag) { ?>
<?php $attributes = $attributes->except(DynamicComponent::ignoredParameterNames()); ?>
<?php } ?>
<?php $component->withAttributes(['id' => $id, 'property' => $property, 'error' => $error, 'label' => $label, 'hint' => $hint, 'invalidate' => $invalidate]); ?>
<?php SupportCompiledWireKeys::processComponentKey($component); ?>

    <div x-data="tallstackui_signature(<?php echo $entangle; ?>, <?php echo Js::from($color)->toHtml() ?>, <?php echo Js::from($background)->toHtml() ?>, <?php echo Js::from($line)->toHtml() ?>, <?php echo Js::from($height)->toHtml() ?>, <?php echo Js::from($jpeg)->toHtml() ?>)" class="<?php echo e($personalize['wrapper.first']); ?>" x-cloak>
        <div class="<?php echo e($personalize['wrapper.second']); ?>">
            <div class="<?php echo e($personalize['wrapper.button']); ?>">
                <button type="button" aria-label="undo" x-on:click="undo" class="cursor-pointer" dusk="tallstackui_signature_undo">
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
<?php $component->withAttributes(['icon' => TallStackUi::icon('arrow-uturn-left'), 'internal' => true, 'class' => ''.e($personalize['icons']).'']); ?>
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
                <button type="button" aria-label="redo" x-on:click="redo" class="cursor-pointer" dusk="tallstackui_signature_redo">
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
<?php $component->withAttributes(['icon' => TallStackUi::icon('arrow-uturn-right'), 'internal' => true, 'class' => ''.e($personalize['icons']).'']); ?>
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
                <?php if (ExtendBlade::isRenderingLivewireComponent()) { ?><!--[if BLOCK]><![endif]--><?php } ?><?php if ($clearable) { ?>
                    <button type="button" aria-label="clear" x-on:click="clear" class="cursor-pointer" dusk="tallstackui_signature_clear">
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
<?php $component->withAttributes(['icon' => TallStackUi::icon('trash'), 'internal' => true, 'class' => ''.e($personalize['icons']).'']); ?>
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
            </div>
            <?php if (ExtendBlade::isRenderingLivewireComponent()) { ?><!--[if BLOCK]><![endif]--><?php } ?><?php if ($exportable) { ?>
                <button type="button" aria-label="export" x-on:click="download" class="cursor-pointer" dusk="tallstackui_signature_export" <?php echo e($attributes->only('x-on:export')); ?>>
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
<?php $component->withAttributes(['icon' => TallStackUi::icon('document-arrow-down'), 'internal' => true, 'class' => ''.e($personalize['icons']).'']); ?>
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
        </div>
       <div class="<?php echo e($personalize['canvas.wrapper']); ?>">
         <canvas x-ref="canvas"
                wire:ignore
                class="<?php echo e($personalize['canvas.base']); ?>"
                :height="height"
                style="cursor: crosshair; max-height: <?php echo e($height); ?>px"
                dusk="tallstackui_signature_canva"
                x-on:mousedown="start"
                x-on:mousemove="draw"
                x-on:mouseup="stop"
                x-on:mouseleave="stop"
                x-on:touchstart="start"
                x-on:touchmove="draw"
                x-on:touchend="stop"
                x-on:touchcancel="stop">
        </canvas>
       </div>
    </div>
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
<?php /**PATH /var/www/html/mediction/ravedental.mediction.id/vendor/tallstackui/tallstackui/src/resources/views/components/signature.blade.php ENDPATH**/ ?>