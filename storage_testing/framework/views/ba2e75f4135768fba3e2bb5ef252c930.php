<?php

use Illuminate\Support\Arr;
use Illuminate\Support\Js;
use Illuminate\View\ComponentAttributeBag;
use Illuminate\View\DynamicComponent;
use Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys;
use Livewire\Mechanisms\ExtendBlade\ExtendBlade;

    $personalize = $classes();
?>

<?php if (ExtendBlade::isRenderingLivewireComponent()) { ?><!--[if BLOCK]><![endif]--><?php } ?><?php if ($livewire) { ?>
    <div hidden id="<?php echo e($hash); ?>"><?php echo Js::from($error)->toHtml() ?></div>
<?php } elseif ($property) { ?>
    <div hidden id="<?php echo e($hash); ?>"><?php echo Js::from($errors->has($property))->toHtml() ?></div>
    <input hidden name="<?php echo e($property); ?>" <?php if ($attributes->has('value')) { ?> value="<?php echo e($attributes->get('value')); ?>" <?php } ?>>
<?php } ?><?php if (ExtendBlade::isRenderingLivewireComponent()) { ?><!--[if ENDBLOCK]><![endif]--><?php } ?>

<div>
    <?php if (ExtendBlade::isRenderingLivewireComponent()) { ?><!--[if BLOCK]><![endif]--><?php } ?><?php if ($label) { ?>
        <?php if (isset($component)) {
            $__componentOriginal511d4862ff04963c3c16115c05a86a9d = $component;
        } ?>
<?php if (isset($attributes)) {
            $__attributesOriginal511d4862ff04963c3c16115c05a86a9d = $attributes;
        } ?>
<?php $component = DynamicComponent::resolve(['component' => TallStackUi::prefix('label')] + (isset($attributes) && $attributes instanceof ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('dynamic-component'); ?>
<?php if ($component->shouldRender()) { ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof ComponentAttributeBag) { ?>
<?php $attributes = $attributes->except(DynamicComponent::ignoredParameterNames()); ?>
<?php } ?>
<?php $component->withAttributes(['label' => $label, 'error' => $error]); ?>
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
    <div x-data="tallstackui_formPin(
             <?php echo $entangle; ?>,
             <?php echo Js::from($hash)->toHtml() ?>,
             <?php echo Js::from($length)->toHtml() ?>,
             <?php echo Js::from($clear)->toHtml() ?>,
             <?php echo Js::from($numbers)->toHtml() ?>,
             <?php echo Js::from($letters)->toHtml() ?>,
             <?php echo Js::from($livewire)->toHtml() ?>,
             <?php echo Js::from($property)->toHtml() ?>,
             <?php echo Js::from($attributes->get('value'))->toHtml() ?>,
             <?php echo Js::from($change)->toHtml() ?>)"
         x-on:paste="pasting = true; paste($event)" x-cloak wire:ignore.self>
        <div class="<?php echo e($personalize['wrapper']); ?>" x-ref="wrapper" <?php echo e($attributes->only(['x-on:filled', 'x-on:clear'])); ?>>
            <?php if (ExtendBlade::isRenderingLivewireComponent()) { ?><!--[if BLOCK]><![endif]--><?php } ?><?php if ($prefix) { ?>
                <input type="text"
                       value="<?php echo e($prefix); ?>"
                       dusk="form_pin_prefix"
                       class="<?php echo Arr::toCssClasses([
                           $personalize['input.size.prefix'],
                           $personalize['input.base'],
                           $personalize['input.color.background'],
                           $personalize['input.color.base'],
                       ]); ?>" disabled />
            <?php } ?><?php if (ExtendBlade::isRenderingLivewireComponent()) { ?><!--[if ENDBLOCK]><![endif]--><?php } ?>
            <?php if (ExtendBlade::isRenderingLivewireComponent()) { ?><!--[if BLOCK]><![endif]--><?php SupportCompiledWireKeys::openLoop(); ?><?php } ?><?php $__currentLoopData = range(1, $length);
$__env->addLoop($__currentLoopData);
foreach ($__currentLoopData as $index) {
    $__env->incrementLoopIndices();
    $loop = $__env->getLastLoop(); ?><?php if (ExtendBlade::isRenderingLivewireComponent()) { ?><?php SupportCompiledWireKeys::startLoopIteration(); ?><?php } ?>
                <input type="text"
                       id="pin-<?php echo e($hash); ?>-<?php echo e($index); ?>"
                       dusk="pin-<?php echo e($index); ?>"
                       <?php if ($mask) { ?> x-mask="<?php echo e($mask); ?>" <?php } ?>
                       <?php if ($livewire) { ?>
                           value="<?php echo e(isset($__livewire->{$property}) ? (strval($__livewire->{$property})[$index - 1] ?? '') : ''); ?>"
                       <?php } elseif ($property) { ?>
                           value="<?php echo e($attributes->get('value')[$index - 1] ?? ''); ?>"
                       <?php } ?>
                       class="<?php echo Arr::toCssClasses([
                   $personalize['input.size.base'],
                   $personalize['input.base'],
                   $personalize['input.color.background'],
               ]); ?>" x-bind:class="{
                           '<?php echo e($personalize['input.color.base']); ?>': !error,
                           '<?php echo e($personalize['input.color.error']); ?>': <?php echo Js::from($invalidate ?? false)->toHtml() ?> === false && error,
                       }" maxlength="1"
                       autocomplete="false"
                       <?php if ($numbers) { ?>
                          inputmode="numeric"
                       <?php } ?>
                       <?php if ($attributes->get('required', false)) {
                           echo 'required';
                       } ?>
                       x-on:focus="setTimeout(() => $el.selectionStart = $el.selectionEnd = $el.value.length, 0)"
                       x-on:keyup="keyup(<?php echo Js::from($index)->toHtml() ?>)"
                       x-on:keyup.left="left(<?php echo Js::from($index)->toHtml() ?>)"
                       x-on:keyup.right="right(<?php echo Js::from($index)->toHtml() ?>)"
                       x-on:keyup.up="left(<?php echo Js::from($index)->toHtml() ?>)"
                       x-on:keyup.down="right(<?php echo Js::from($index)->toHtml() ?>)"
                       x-on:keyup.delete="backspace($event, <?php echo Js::from($index)->toHtml() ?>)"
                       x-on:keyup.backspace="backspace($event, <?php echo Js::from($index)->toHtml() ?>)" />
            <?php if (ExtendBlade::isRenderingLivewireComponent()) { ?><?php SupportCompiledWireKeys::endLoop(); ?><?php } ?><?php } $__env->popLoop();
$loop = $__env->getLastLoop(); ?><?php if (ExtendBlade::isRenderingLivewireComponent()) { ?><!--[if ENDBLOCK]><![endif]--><?php SupportCompiledWireKeys::closeLoop(); ?><?php } ?>
            <template x-if="clear && model">
                <button class="cursor-pointer" x-on:click="erase();" dusk="form_pin_clear">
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
<?php $component->withAttributes(['icon' => TallStackUi::icon('x-circle'), 'solid' => true, 'internal' => true, 'class' => ''.e($personalize['button']).'']); ?>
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
            </template>
        </div>
    </div>
    <?php if (ExtendBlade::isRenderingLivewireComponent()) { ?><!--[if BLOCK]><![endif]--><?php } ?><?php if ($hint && ! $error) { ?>
        <?php if (isset($component)) {
            $__componentOriginal511d4862ff04963c3c16115c05a86a9d = $component;
        } ?>
<?php if (isset($attributes)) {
            $__attributesOriginal511d4862ff04963c3c16115c05a86a9d = $attributes;
        } ?>
<?php $component = DynamicComponent::resolve(['component' => TallStackUi::prefix('hint')] + (isset($attributes) && $attributes instanceof ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('dynamic-component'); ?>
<?php if ($component->shouldRender()) { ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof ComponentAttributeBag) { ?>
<?php $attributes = $attributes->except(DynamicComponent::ignoredParameterNames()); ?>
<?php } ?>
<?php $component->withAttributes(['hint' => $hint]); ?>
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
    <?php if (ExtendBlade::isRenderingLivewireComponent()) { ?><!--[if BLOCK]><![endif]--><?php } ?><?php if ($error) { ?>
        <?php if (isset($component)) {
            $__componentOriginal511d4862ff04963c3c16115c05a86a9d = $component;
        } ?>
<?php if (isset($attributes)) {
            $__attributesOriginal511d4862ff04963c3c16115c05a86a9d = $attributes;
        } ?>
<?php $component = DynamicComponent::resolve(['component' => TallStackUi::prefix('error')] + (isset($attributes) && $attributes instanceof ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('dynamic-component'); ?>
<?php if ($component->shouldRender()) { ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof ComponentAttributeBag) { ?>
<?php $attributes = $attributes->except(DynamicComponent::ignoredParameterNames()); ?>
<?php } ?>
<?php $component->withAttributes(['property' => $property]); ?>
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
</div>
<?php /**PATH /var/www/html/mediction/ravedental.mediction.id/vendor/tallstackui/tallstackui/src/resources/views/components/form/pin.blade.php ENDPATH**/ ?>