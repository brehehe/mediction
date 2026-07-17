<?php

use Illuminate\View\ComponentAttributeBag;
use Illuminate\View\DynamicComponent;
use Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys;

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
<?php $component->withAttributes(['id' => $id, 'property' => $property, 'error' => $error, 'label' => $label, 'hint' => $hint, 'invalidate' => $invalidate, 'wrapper' => $personalize['input.wrapper']]); ?>
<?php SupportCompiledWireKeys::processComponentKey($component); ?>

    <input <?php if ($id) { ?> id="<?php echo e($id); ?>" <?php } ?>
           type="range"
           <?php echo e($attributes->class([
               $personalize['input.base'],
               $personalize['input.sizes.'.$size],
               $personalize['input.disabled'] => $attributes->get('disabled') || $attributes->get('readonly'),
               $colors['thumb'],
           ])); ?> dusk="tallstackui_form_range_input">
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
<?php /**PATH /var/www/html/mediction/ravedental.mediction.id/vendor/tallstackui/tallstackui/src/resources/views/components/form/range.blade.php ENDPATH**/ ?>