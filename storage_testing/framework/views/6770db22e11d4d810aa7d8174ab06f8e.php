<?php

use Illuminate\Support\Arr;
use Illuminate\Support\Js;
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
<?php $component->withAttributes(['id' => $id, 'property' => $property, 'error' => $error, 'label' => $label, 'hint' => $hint, 'invalidate' => $invalidate]); ?>
<?php SupportCompiledWireKeys::processComponentKey($component); ?>

    <div class="<?php echo Arr::toCssClasses([
        $personalize['input.wrapper'],
        $personalize['input.color.base'] => ! $error,
        $personalize['input.color.background'] => ! $attributes->get('disabled') && ! $attributes->get('readonly'),
        $personalize['input.color.disabled'] => $attributes->get('disabled') || $attributes->get('readonly'),
        $personalize['error'] => $error === true,
    ]); ?>" x-data="tallstackui_formNumber(<?php echo $entangle; ?>, <?php echo Js::from($min)->toHtml() ?>, <?php echo Js::from($max)->toHtml() ?>, <?php echo Js::from($delay)->toHtml() ?>, <?php echo Js::from($step)->toHtml() ?>)">
        <div class="<?php echo Arr::toCssClasses([$personalize['buttons.wrapper'], 'justify-between' => $centralized]); ?>">
            <input <?php if ($id) { ?> id="<?php echo e($id); ?>" <?php } ?>
               type="number"
               inputmode="<?php echo e($mode()); ?>"
               pattern="<?php echo e($pattern()); ?>"
               <?php if ($min) { ?> min="<?php echo e($min); ?>" <?php } ?>
               <?php if ($max) { ?> max="<?php echo e($max); ?>" <?php } ?>
               <?php if ($step) { ?> step="<?php echo e($step); ?>" <?php } ?>
               <?php if ($selectable) { ?> x-on:keydown="$event.preventDefault()" <?php } ?>
               <?php echo e($attributes->class([
                   $personalize['input.base'],
                   'text-center' => $centralized,
                   'caret-transparent' => $selectable,
                   'appearance-number-none',
               ])); ?>

               dusk="tallstackui_form_number_input"
               x-on:blur="validate()"
               x-ref="input">
            <button <?php if (! $attributes->get('disabled', $attributes->get('readonly', false))) { ?> x-on:click="decrement()" <?php } ?>
                    x-on:mousedown="interval = setInterval(() => decrement(), delay * 100);"
                    x-on:touchstart="if (!interval) interval = setInterval(() => decrement(), delay * 100);"
                    x-on:touchend="if (interval) { clearInterval(interval); interval = null; }"
                    x-on:mouseup="if (interval) { clearInterval(interval); interval = null; }"
                    x-on:mouseleave="if (interval) { clearInterval(interval); interval = null; }"
                    x-ref="minus"
                    type="button"
                    <?php if ($attributes->get('disabled', $attributes->get('readonly', false))) {
                        echo 'disabled';
                    } ?>
                    dusk="tallstackui_form_number_decrement"
                    class="<?php echo Arr::toCssClasses([$personalize['buttons.left.base'], 'order-first' => $centralized]); ?>">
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
<?php $component->withAttributes(['icon' => $icons['left'], 'internal' => true, 'class' => Arr::toCssClasses([$personalize['buttons.left.size'], $personalize['buttons.left.color'] => ! $error, $personalize['buttons.left.error'] => $error])]); ?>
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
            <button <?php if (! $attributes->get('disabled', $attributes->get('readonly', false))) { ?> x-on:click="increment()" <?php } ?>
                    x-on:mousedown="interval = setInterval(() => increment(), delay * 100);"
                    x-on:touchstart="if (!interval) interval = setInterval(() => increment(), delay * 100);"
                    x-on:touchend="if (interval) { clearInterval(interval); interval = null; }"
                    x-on:mouseup="if (interval) { clearInterval(interval); interval = null; }"
                    x-on:mouseleave="if (interval) { clearInterval(interval); interval = null; }"
                    x-ref="plus"
                    type="button"
                    <?php if ($attributes->get('disabled', $attributes->get('readonly', false))) {
                        echo 'disabled';
                    } ?>
                    dusk="tallstackui_form_number_increment"
                    class="<?php echo Arr::toCssClasses([$personalize['buttons.right.base'], 'border-l border-gray-200 dark:border-gray-600' => ! $centralized]); ?>">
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
<?php $component->withAttributes(['icon' => $icons['right'], 'internal' => true, 'class' => Arr::toCssClasses([$personalize['buttons.right.size'], $personalize['buttons.right.color'] => ! $error, $personalize['buttons.right.error'] => $error])]); ?>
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
<?php /**PATH /var/www/html/mediction/ravedental.mediction.id/vendor/tallstackui/tallstackui/src/resources/views/components/form/number.blade.php ENDPATH**/ ?>