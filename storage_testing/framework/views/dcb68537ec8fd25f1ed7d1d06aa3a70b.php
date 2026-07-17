<?php

use Illuminate\Support\Arr;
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

    <div x-data="tallstackui_formTextArea(<?php echo Js::from($resizeAuto)->toHtml() ?>, <?php echo Js::from($personalize['count.max'])->toHtml() ?>)">
        <div class="<?php echo Arr::toCssClasses([
            $personalize['input.wrapper'],
            $personalize['input.color.base'] => ! $error,
            $personalize['input.color.background'] => ! $attributes->get('disabled') && ! $attributes->get('readonly'),
            $personalize['input.color.disabled'] => $attributes->get('disabled') || $attributes->get('readonly'),
            $personalize['error'] => $error,
        ]); ?>">
            <textarea <?php if ($id) { ?> id="<?php echo e($id); ?>" <?php } ?>
                    x-ref="textarea"
                    <?php if ($count) { ?> x-on:keyup="counter()" <?php } ?>
                    <?php if ($resizeAuto) { ?> x-on:input="resize()" <?php } ?>
                    <?php echo e($attributes->class([
                        'resize-none' => ! $resize && ! $resizeAuto,
                        $personalize['input.base'],
                    ])->merge(['rows' => 3])); ?>><?php echo e($attributes->get('value', $slot)); ?></textarea>
        </div>
        <?php if (ExtendBlade::isRenderingLivewireComponent()) { ?><!--[if BLOCK]><![endif]--><?php } ?><?php if ($count) { ?>
            <span class="<?php echo e($personalize['count.base']); ?>" x-ref="counter"></span>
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
<?php /**PATH /var/www/html/mediction/ravedental.mediction.id/vendor/tallstackui/tallstackui/src/resources/views/components/form/textarea.blade.php ENDPATH**/ ?>