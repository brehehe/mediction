<?php

use Illuminate\Support\Arr;
use Illuminate\View\ComponentAttributeBag;
use Illuminate\View\DynamicComponent;
use Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys;
use Livewire\Mechanisms\ExtendBlade\ExtendBlade;

    $personalize = $classes();
?>

<div>
    <div class="<?php echo e($personalize['wrapper.first']); ?>">
        <label <?php if ($id) { ?> for="<?php echo e($id); ?>" <?php } ?> class="<?php echo e($personalize['label.wrapper']); ?>">
            <div class="<?php echo Arr::toCssClasses($personalize['wrapper.second.'.$alignment]); ?>">
                <?php if (ExtendBlade::isRenderingLivewireComponent()) { ?><!--[if BLOCK]><![endif]--><?php } ?><?php if ($label && $position === 'left') { ?>
                <span class="<?php echo Arr::toCssClasses([$personalize['label.text'], $personalize['label.error'] => $error, 'mr-2']); ?>">
                    <?php echo $label; ?>

                </span>
                <?php } ?><?php if (ExtendBlade::isRenderingLivewireComponent()) { ?><!--[if ENDBLOCK]><![endif]--><?php } ?>
                <?php echo $slot; ?>

                <?php if (ExtendBlade::isRenderingLivewireComponent()) { ?><!--[if BLOCK]><![endif]--><?php } ?><?php if ($label && $position === 'right') { ?>
                <span class="<?php echo Arr::toCssClasses([$personalize['label.text'], $personalize['label.error'] => $error, 'ml-2']); ?>">
                    <?php echo $label; ?>

                </span>
                <?php } ?><?php if (ExtendBlade::isRenderingLivewireComponent()) { ?><!--[if ENDBLOCK]><![endif]--><?php } ?>
            </div>
        </label>
    </div>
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
<?php /**PATH /var/www/html/mediction/otto.mediction.id/vendor/tallstackui/tallstackui/src/resources/views/components/wrapper/radio.blade.php ENDPATH**/ ?>