<?php

use Illuminate\Support\Arr;
use Illuminate\Support\Js;
use Illuminate\View\ComponentAttributeBag;
use Illuminate\View\ComponentSlot;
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
<?php $component->withAttributes(['id' => $id, 'property' => $property, 'error' => $error, 'label' => $label, 'hint' => $hint, 'invalidate' => $invalidate, 'floatable' => $attributes->get('floatable', false)]); ?>
<?php SupportCompiledWireKeys::processComponentKey($component); ?>

    <?php if (ExtendBlade::isRenderingLivewireComponent()) { ?><!--[if BLOCK]><![endif]--><?php } ?><?php if ($icon) { ?>
        <div class="<?php echo Arr::toCssClasses([$personalize['icon.wrapper'], $personalize['icon.paddings.'.$position]]); ?>">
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
<?php $component->withAttributes(['icon' => $icon, 'error' => $error, 'internal' => true, 'class' => Arr::toCssClasses([
                $personalize['icon.size'],
                $personalize['error'] => $error,
                $personalize['icon.color'] => ! $error && ! $invalidate,
            ])]); ?>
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
        </div>
    <?php } ?><?php if (ExtendBlade::isRenderingLivewireComponent()) { ?><!--[if ENDBLOCK]><![endif]--><?php } ?>
    <?php if (ExtendBlade::isRenderingLivewireComponent()) { ?><!--[if BLOCK]><![endif]--><?php } ?><?php if ($clearable) { ?>
        <div x-data="tallstackui_formInputClearable(<?php echo Js::from($ref)->toHtml() ?>)" class="<?php echo Arr::toCssClasses([$personalize['clearable.wrapper'], $personalize['clearable.padding'], '!pr-8' => $icon && $position === 'right']); ?>" x-show="clearable">
            <button type="button" class="cursor-pointer" dusk="tallstackui_form_input_clearable">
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
<?php $component->withAttributes(['icon' => TallStackUi::icon('x-mark'), 'x-on:click' => 'clear()', 'internal' => true, 'class' => Arr::toCssClasses([
                    $personalize['clearable.size'],
                    $personalize['clearable.color'] => ! $error && ! $invalidate,
                ])]); ?>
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
        </div>
    <?php } ?><?php if (ExtendBlade::isRenderingLivewireComponent()) { ?><!--[if ENDBLOCK]><![endif]--><?php } ?>
    <div class="<?php echo Arr::toCssClasses([
        $personalize['input.wrapper'],
        $personalize['input.color.base'] => ! $error,
        $personalize['input.color.background'] => ! $attributes->get('disabled') && ! $attributes->get('readonly'),
        $personalize['input.color.disabled'] => $attributes->get('disabled') || $attributes->get('readonly'),
        $personalize['error'] => $error,
    ]); ?>">
        <?php if (ExtendBlade::isRenderingLivewireComponent()) { ?><!--[if BLOCK]><![endif]--><?php } ?><?php if ($prefix instanceof ComponentSlot) { ?>
            <div <?php echo e($prefix->attributes->merge(['class' => $personalize['input.slot']])); ?>>
                <?php echo e($prefix); ?>

            </div>
        <?php } elseif (is_string($prefix)) { ?>
            <span class="<?php echo Arr::toCssClasses(['ml-2 mr-1', $personalize['input.slot'], $personalize['error'] => $error]); ?>"><?php echo e($prefix); ?></span>
        <?php } ?><?php if (ExtendBlade::isRenderingLivewireComponent()) { ?><!--[if ENDBLOCK]><![endif]--><?php } ?>
        <input <?php if ($id) { ?> id="<?php echo e($id); ?>" <?php } ?>
               type="<?php echo e($attributes->get('type', 'text')); ?>"
               x-ref="<?php echo e($attributes->get('x-ref', $ref)); ?>"
               <?php if ($stripZeros) { ?> x-data="tallstackui_formInputStripZeros(<?php echo Js::from($ref)->toHtml() ?>)" <?php } ?>
               <?php if ($prefix || $suffix) { ?> autocomplete="<?php echo e($attributes->get('autocomplete', 'off')); ?>" <?php } ?>
               <?php echo e($attributes->class([
                   $personalize['input.base'],
                   $personalize['input.paddings.prefix'] => $prefix,
                   $personalize['input.paddings.suffix'] => $suffix,
                   $personalize['input.paddings.left'] => $icon && ($position === null || $position === 'left'),
                   $personalize['input.paddings.right'] => $icon && $position === 'right' || $icon && $clearable,
                   $personalize['input.paddings.clearable'] => $icon && $clearable && $position === 'right',
               ])); ?>>
        <?php if (ExtendBlade::isRenderingLivewireComponent()) { ?><!--[if BLOCK]><![endif]--><?php } ?><?php if ($suffix instanceof ComponentSlot) { ?>
            <div <?php echo e($suffix->attributes->merge(['class' => $personalize['input.slot']])); ?>>
                <?php echo e($suffix); ?>

            </div>
        <?php } elseif (is_string($suffix)) { ?>
            <span class="<?php echo Arr::toCssClasses(['ml-1 mr-2', $personalize['input.slot'], $personalize['error'] => $error]); ?>"><?php echo e($suffix); ?></span>
        <?php } ?><?php if (ExtendBlade::isRenderingLivewireComponent()) { ?><!--[if ENDBLOCK]><![endif]--><?php } ?>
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
<?php /**PATH /var/www/html/mediction/ravedental.mediction.id/vendor/tallstackui/tallstackui/src/resources/views/components/form/input.blade.php ENDPATH**/ ?>