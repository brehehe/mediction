<?php

use Illuminate\Support\Arr;
use Illuminate\Support\Js;
use Illuminate\View\ComponentAttributeBag;
use Illuminate\View\DynamicComponent;
use Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys;
use Livewire\Mechanisms\ExtendBlade\ExtendBlade;
use Livewire\WireDirective;

    $personalize = $classes();
?>

<div x-cloak
     <?php if ($id) { ?> id="<?php echo e($id); ?>" <?php } ?>
     class="<?php echo Arr::toCssClasses(['relative', $configurations['zIndex']]); ?>"
     aria-labelledby="modal-title"
     role="dialog"
     aria-modal="true"
     <?php if ($wire) { ?>
         x-data="tallstackui_modal(<?php if ((object) ($entangle) instanceof WireDirective) { ?>window.Livewire.find('<?php echo e($__livewire->getId()); ?>').entangle('<?php echo e($entangle->value()); ?>')<?php echo e($entangle->hasModifier('live') ? '.live' : ''); ?><?php } else { ?>window.Livewire.find('<?php echo e($__livewire->getId()); ?>').entangle('<?php echo e($entangle); ?>')<?php } ?>, <?php echo Js::from($configurations['overflow'] ?? false)->toHtml() ?>)"
     <?php } else { ?>
         x-data="tallstackui_modal(false, <?php echo Js::from($configurations['overflow'] ?? false)->toHtml() ?>)"
     <?php } ?>
     x-show="show"
     <?php if (! $configurations['persistent']) { ?> x-on:keydown.escape.window="top_ui && (show = false)" <?php } ?>
     x-on:modal:<?php echo e($open); ?>.window="show = true;"
     x-on:modal:<?php echo e($close); ?>.window="show = false;"
     <?php echo e($attributes->whereStartsWith('x-on:')); ?>>
    <div x-show="show"
         x-transition:enter="ease-out duration-300"
         x-transition:enter-start="opacity-0"
         x-transition:enter-end="opacity-100"
         x-transition:leave="ease-in duration-200"
         x-transition:leave-start="opacity-100"
         x-transition:leave-end="opacity-0"
         class="<?php echo Arr::toCssClasses([$personalize['wrapper.first'], $personalize['blur.'.($configurations['blur'] === true ? 'sm' : $configurations['blur'])] ?? null => $configurations['blur']]); ?>"></div>
    <div class="<?php echo e($personalize['wrapper.second']); ?>">
        <div class="<?php echo Arr::toCssClasses([
            $personalize['wrapper.third'],
            $configurations['size'],
            $personalize['positions.top'] => ! $configurations['center'],
            $personalize['positions.center'] => $configurations['center'],
        ]); ?>">
            <div x-show="show"
                 <?php if (! $configurations['persistent']) { ?> x-on:mousedown.away="top_ui && (show = false)" <?php } ?>
                 x-transition:enter="ease-out duration-300"
                 x-transition:enter-start="opacity-0 translate-y-4 sm:translate-y-0 sm:scale-95"
                 x-transition:enter-end="opacity-100 translate-y-0 sm:scale-100"
                 x-transition:leave="ease-in duration-200"
                 x-transition:leave-start="opacity-100 translate-y-0 sm:scale-100"
                 x-transition:leave-end="opacity-0 translate-y-4 sm:translate-y-0 sm:scale-95"
                 class="<?php echo Arr::toCssClasses([$personalize['wrapper.fourth'], $configurations['size'], $personalize['wrapper.scrollable'] => $configurations['scrollable']]); ?>">
                <?php if (ExtendBlade::isRenderingLivewireComponent()) { ?><!--[if BLOCK]><![endif]--><?php } ?><?php if ($title) { ?>
                    <div class="<?php echo e($personalize['title.wrapper']); ?>">
                        <h3 class="<?php echo e($personalize['title.text']); ?>"><?php echo e($title); ?></h3>
                         <button type="button" x-on:click="show = false">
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
<?php $component->withAttributes(['icon' => TallStackUi::icon('x-mark'), 'internal' => true, 'class' => ''.e($personalize['title.close']).'']); ?>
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
                    $personalize['body'],
                    $personalize['body.scrollable'] => $configurations['scrollable'],
                    'soft-scrollbar' => $configurations['scrollable'] && $configurations['scrollbar'] === 'thin',
                    'custom-scrollbar' => $configurations['scrollable'] && $configurations['scrollbar'] === 'thick',
                ]); ?>">
                    <?php echo e($slot); ?>

                </div>
                <?php if (ExtendBlade::isRenderingLivewireComponent()) { ?><!--[if BLOCK]><![endif]--><?php } ?><?php if ($footer) { ?>
                    <div class="<?php echo Arr::toCssClasses([$personalize['footer'], $personalize['footer.scrollable'] => $configurations['scrollable']]); ?>">
                        <?php echo e($footer); ?>

                    </div>
                <?php } ?><?php if (ExtendBlade::isRenderingLivewireComponent()) { ?><!--[if ENDBLOCK]><![endif]--><?php } ?>
            </div>
        </div>
    </div>
</div>
<?php /**PATH /var/www/html/mediction/ravedental.mediction.id/vendor/tallstackui/tallstackui/src/resources/views/components/modal.blade.php ENDPATH**/ ?>