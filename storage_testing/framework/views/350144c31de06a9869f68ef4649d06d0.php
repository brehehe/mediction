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

<div x-data="{
        selected: <?php if (! $selected) { ?> <?php echo TallStackUi::blade($attributes, $livewire)->entangle(); ?> <?php } else { ?> <?php echo Js::from($selected)->toHtml() ?> <?php } ?>,
        navigate: <?php echo Js::from($navigate)->toHtml() ?>,
        previous: <?php echo Js::from($navigatePrevious)->toHtml() ?>,
        steps: [],
    }">
    <nav <?php if ($variation === 'panels') { ?> class="overflow-hidden rounded-md" <?php } ?>>
        <ul role="list"
            class="<?php echo Arr::toCssClasses($personalize['wrapper.'.$variation]); ?>">
            <template x-for="item in steps">
                <?php if (isset($component)) {
                    $__componentOriginal511d4862ff04963c3c16115c05a86a9d = $component;
                } ?>
<?php if (isset($attributes)) {
                    $__attributesOriginal511d4862ff04963c3c16115c05a86a9d = $attributes;
                } ?>
<?php $component = DynamicComponent::resolve(['component' => 'tallstack-ui::step.variations.'.e($variation).''] + (isset($attributes) && $attributes instanceof ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('dynamic-component'); ?>
<?php if ($component->shouldRender()) { ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof ComponentAttributeBag) { ?>
<?php $attributes = $attributes->except(DynamicComponent::ignoredParameterNames()); ?>
<?php } ?>
<?php $component->withAttributes(['personalize' => $personalize, 'navigate' => $navigate]); ?>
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
            </template>
        </ul>
    </nav>
    <div class="<?php echo e($personalize['content']); ?>">
        <?php echo e($slot); ?>

    </div>
    <?php if (ExtendBlade::isRenderingLivewireComponent()) { ?><!--[if BLOCK]><![endif]--><?php } ?><?php if ($helpers) { ?>
        <div class="<?php echo e($personalize['helpers.wrapper']); ?>" <?php echo e($attributes->only('x-on:change')); ?> x-ref="buttons">
            <div>
                <?php if (ExtendBlade::isRenderingLivewireComponent()) { ?><!--[if BLOCK]><![endif]--><?php } ?><?php if ($navigatePrevious) { ?>
                    <button type="button"
                            x-show="selected > 1"
                            x-on:click="selected--; $refs.buttons.dispatchEvent(new CustomEvent('change', {detail: {step: selected}}));"
                            dusk="tallstackui_step_previous"
                            class="<?php echo e($personalize['button.base']); ?>">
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
<?php $component->withAttributes(['icon' => TallStackUi::icon('chevron-left'), 'internal' => true, 'class' => Arr::toCssClasses(['mr-1', $personalize['button.icon']])]); ?>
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
                        <?php echo e(trans('tallstack-ui::messages.step.previous')); ?>

                    </button>
                <?php } ?><?php if (ExtendBlade::isRenderingLivewireComponent()) { ?><!--[if ENDBLOCK]><![endif]--><?php } ?>
            </div>
            <div>
                <button type="button"
                        x-show="selected < steps.length"
                        x-on:click="selected++; $refs.buttons.dispatchEvent(new CustomEvent('change', {detail: {step: selected}}));"
                        dusk="tallstackui_step_next"
                        class="<?php echo e($personalize['button.base']); ?>">
                    <?php echo e(trans('tallstack-ui::messages.step.next')); ?>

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
<?php $component->withAttributes(['icon' => TallStackUi::icon('chevron-right'), 'internal' => true, 'class' => Arr::toCssClasses(['ml-1', $personalize['button.icon']])]); ?>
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
                <?php if (ExtendBlade::isRenderingLivewireComponent()) { ?><!--[if BLOCK]><![endif]--><?php } ?><?php if ($finish) { ?>
                    <?php if (ExtendBlade::isRenderingLivewireComponent()) { ?><!--[if BLOCK]><![endif]--><?php } ?><?php if ($finish instanceof ComponentSlot) { ?>
                        <div x-show="selected === steps.length">
                            <?php echo e($finish); ?>

                        </div>
                    <?php } else { ?>
                        <button type="button"
                                x-show="selected === steps.length"
                                x-on:click="$el.dispatchEvent(new CustomEvent('finish', {detail: {step: selected}}))"
                                dusk="tallstackui_step_finish"
                                <?php echo e($attributes->only('x-on:finish')); ?>

                                class="<?php echo e($personalize['button.base']); ?>">
                            <?php echo e(trans('tallstack-ui::messages.step.finish')); ?>

                        </button>
                    <?php } ?><?php if (ExtendBlade::isRenderingLivewireComponent()) { ?><!--[if ENDBLOCK]><![endif]--><?php } ?>
                <?php } ?><?php if (ExtendBlade::isRenderingLivewireComponent()) { ?><!--[if ENDBLOCK]><![endif]--><?php } ?>
            </div>
        </div>
    <?php } ?><?php if (ExtendBlade::isRenderingLivewireComponent()) { ?><!--[if ENDBLOCK]><![endif]--><?php } ?>
</div>
<?php /**PATH /var/www/html/mediction/otto.mediction.id/vendor/tallstackui/tallstackui/src/resources/views/components/step/step.blade.php ENDPATH**/ ?>