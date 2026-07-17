<?php

use Illuminate\Support\Arr;
use Illuminate\Support\Js;
use Illuminate\View\ComponentAttributeBag;
use Illuminate\View\DynamicComponent;
use Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys;
use Livewire\Mechanisms\ExtendBlade\ExtendBlade;

$personalize = $classes();
?>

<?php if (ExtendBlade::isRenderingLivewireComponent()) { ?><!--[if BLOCK]><![endif]--><?php } ?><?php if (! $livewire && $property) { ?>
    <input hidden name="<?php echo e($property); ?>">
<?php } ?><?php if (ExtendBlade::isRenderingLivewireComponent()) { ?><!--[if ENDBLOCK]><![endif]--><?php } ?>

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

    <div x-data="tallstackui_formTag(<?php echo $entangle; ?>, <?php echo Js::from($limit)->toHtml() ?>, <?php echo Js::from($prefix)->toHtml() ?>, <?php echo Js::from($livewire)->toHtml() ?>, <?php echo Js::from($property)->toHtml() ?>, <?php echo Js::from($value)->toHtml() ?>)"
         x-cloak
         x-on:click="$refs.input.focus()"
         <?php echo e($attributes->whereStartsWith('x-on')->except('x-on:erase')); ?>

         class="<?php echo Arr::toCssClasses([
             '!block',
             $personalize['input.wrapper'],
             $personalize['input.color.base'] => ! $error,
             $personalize['input.color.background'] => ! $attributes->get('disabled') && ! $attributes->get('readonly'),
             $personalize['input.color.disabled'] => $attributes->get('disabled') || $attributes->get('readonly'),
             $personalize['error'] => $error,
         ]); ?>">
        <div class="<?php echo e($personalize['wrapper']); ?>">
            <template x-for="(tag, index) in (model ?? [])" :key="index">
                <span class="<?php echo e($personalize['label.base']); ?>">
                    <span x-text="tag"></span>
                    <button type="button" <?php echo $attributes->only('x-on:remove'); ?> x-on:click="remove(index)">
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
<?php $component->withAttributes(['icon' => TallStackUi::icon('x-mark'), 'internal' => true, 'class' => $personalize['label.icon']]); ?>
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
                </span>
            </template>
            <input <?php echo e($attributes->whereDoesntStartWith('wire:model')
                        // We need to remove the value and name attributes to avoid
                        // conflicts when component is used in non-livewire mode
    ->except(['value', 'name'])
    ->class([
        'w-4',
        $personalize['input.base'],
        $personalize['input.color.base'] => ! $error,
        $personalize['input.color.background'],
        $personalize['error'] => $error,
    ])); ?>

                   x-on:keydown="add($event)"
                   x-on:keydown.backspace="remove(model?.length - 1, $event)"
                   x-model="tag"
                   x-ref="input"
                   enterkeyhint="done">
        </div>
        <button type="button"
                x-on:click.prevent="erase()"
                x-show="model?.length > 0"
                dusk="tallstackui_tag_erase"
                class="<?php echo e($personalize['button.wrapper']); ?>"
                <?php echo e($attributes->only('x-on:erase')); ?>>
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
<?php $component->withAttributes(['icon' => TallStackUi::icon('x-mark'), 'internal' => true, 'class' => $personalize['button.icon']]); ?>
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
<?php /**PATH /var/www/html/mediction/ravedental.mediction.id/vendor/tallstackui/tallstackui/src/resources/views/components/form/tag.blade.php ENDPATH**/ ?>