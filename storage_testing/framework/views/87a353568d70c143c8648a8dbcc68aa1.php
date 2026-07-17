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

<div x-data="tallstackui_formCurrency(
    <?php echo $entangle; ?>,
    <?php echo Js::from($decimals)->toHtml() ?>,
    <?php echo Js::from($precision)->toHtml() ?>,
    <?php echo Js::from($clearable)->toHtml() ?>,
    <?php echo Js::from($mutate)->toHtml() ?>,
    <?php echo Js::from($livewire)->toHtml() ?>,
    <?php echo Js::from($property)->toHtml() ?>,
    <?php echo Js::from($value)->toHtml() ?>,
    <?php echo Js::from($locale)->toHtml() ?>)">
    <?php if (isset($component)) {
        $__componentOriginal511d4862ff04963c3c16115c05a86a9d = $component;
    } ?>
<?php if (isset($attributes)) {
        $__attributesOriginal511d4862ff04963c3c16115c05a86a9d = $attributes;
    } ?>
<?php $component = DynamicComponent::resolve(['component' => TallStackUi::prefix('input')] + (isset($attributes) && $attributes instanceof ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('dynamic-component'); ?>
<?php if ($component->shouldRender()) { ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof ComponentAttributeBag) { ?>
<?php $attributes = $attributes->except(DynamicComponent::ignoredParameterNames()); ?>
<?php } ?>
<?php $component->withAttributes(['attributes' => $attributes->whereDoesntStartWith('wire:model'), 'class' => 'appearance-number-none', 'inputmode' => 'numeric', 'label' => $label, 'hint' => $hint, 'invalidate' => $invalidate, 'alternative' => $property, 'x-on:input' => 'sync', 'x-model' => 'input']); ?>
<?php SupportCompiledWireKeys::processComponentKey($component); ?>

        <?php if (ExtendBlade::isRenderingLivewireComponent()) { ?><!--[if BLOCK]><![endif]--><?php } ?><?php if ($symbol || $currency || $clearable) { ?>
            <?php if (ExtendBlade::isRenderingLivewireComponent()) { ?><!--[if BLOCK]><![endif]--><?php } ?><?php if (! empty($symbols['symbol']) && $symbol) { ?>
                 <?php $__env->slot('prefix', null, ['class' => 'ml-2']); ?> 
                    <?php echo e(is_string($symbol) && $symbol !== '1' ? $symbol : $symbols['symbol']); ?>

                 <?php $__env->endSlot(); ?>
            <?php } ?><?php if (ExtendBlade::isRenderingLivewireComponent()) { ?><!--[if ENDBLOCK]><![endif]--><?php } ?>
             <?php $__env->slot('suffix', null, ['class' => 'mr-2']); ?> 
                <?php if (ExtendBlade::isRenderingLivewireComponent()) { ?><!--[if BLOCK]><![endif]--><?php } ?><?php if (! empty($symbols['currency']) && $currency) { ?>
                    <?php echo e(is_string($currency) && $currency !== '1' ? $currency : $symbols['currency']); ?>

                <?php } ?><?php if (ExtendBlade::isRenderingLivewireComponent()) { ?><!--[if ENDBLOCK]><![endif]--><?php } ?>
                <?php if (ExtendBlade::isRenderingLivewireComponent()) { ?><!--[if BLOCK]><![endif]--><?php } ?><?php if ($clearable) { ?>
                        <div class="<?php echo Arr::toCssClasses([
                            $personalize['clearable.wrapper'],
                            $personalize['clearable.padding.with-currency'] => $currency,
                            $personalize['clearable.padding.without-currency'] => ! $currency,
                        ]); ?>" x-show="input !== '' && clearable">
                            <button type="button" class="cursor-pointer" dusk="tallstackui_form_currency_clearable">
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
             <?php $__env->endSlot(); ?>
        <?php } ?><?php if (ExtendBlade::isRenderingLivewireComponent()) { ?><!--[if ENDBLOCK]><![endif]--><?php } ?>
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
<?php /**PATH /var/www/html/mediction/ravedental.mediction.id/vendor/tallstackui/tallstackui/src/resources/views/components/form/currency.blade.php ENDPATH**/ ?>