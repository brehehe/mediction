<?php

use Illuminate\Support\Arr;
use Illuminate\Support\Js;
use Illuminate\View\ComponentAttributeBag;
use Illuminate\View\ComponentSlot;
use Illuminate\View\DynamicComponent;
use Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys;
use Livewire\Mechanisms\ExtendBlade\ExtendBlade;
use Livewire\WireDirective;

    $personalize = $classes();
?>

<div x-cloak
     <?php if ($wire) { ?>
         x-data="tallstackui_slide(<?php if ((object) ($entangle) instanceof WireDirective) { ?>window.Livewire.find('<?php echo e($__livewire->getId()); ?>').entangle('<?php echo e($entangle->value()); ?>')<?php echo e($entangle->hasModifier('live') ? '.live' : ''); ?><?php } else { ?>window.Livewire.find('<?php echo e($__livewire->getId()); ?>').entangle('<?php echo e($entangle); ?>')<?php } ?>, <?php echo Js::from($configurations['overflow'] ?? false)->toHtml() ?>)"
     <?php } else { ?>
         x-data="tallstackui_slide(false, <?php echo Js::from($configurations['overflow'] ?? false)->toHtml() ?>)"
     <?php } ?>
     x-show="show"
     <?php if (! $configurations['persistent']) { ?> x-on:keydown.escape.window="top_ui && (show = false)" <?php } ?>
     x-on:slide:<?php echo e($open); ?>.window="show = true;"
     x-on:slide:<?php echo e($close); ?>.window="show = false;"
     class="<?php echo Arr::toCssClasses(['relative', $configurations['zIndex']]); ?>"
     <?php echo e($attributes->whereStartsWith('x-on:')); ?>>
    <div x-show="show"
         x-transition:enter="ease-in-out duration-300"
         x-transition:enter-start="opacity-0"
         x-transition:enter-end="opacity-100"
         x-transition:leave="ease-in-out duration-200"
         x-transition:leave-start="opacity-100"
         x-transition:leave-end="opacity-0"
         class="<?php echo Arr::toCssClasses([$personalize['wrapper.first'], $personalize['blur.'.($configurations['blur'] === true ? 'sm' : $configurations['blur'])] ?? null => $configurations['blur']]); ?>"></div>
    <div class="<?php echo e($personalize['wrapper.second']); ?>">
        <div class="<?php echo e($personalize['wrapper.third']); ?>">
            <div class="<?php echo Arr::toCssClasses([
                $personalize['wrapper.fourth'],
                'inset-y-0' => ! $configurations['bottom'],
                'bottom-0' => $configurations['bottom'],
                'left-0' => $configurations['left'],
                'pr-10' => $configurations['left'] && $configurations['size'] !== 'full',
                'right-0' => $configurations['left'] === false,
                'pl-10' => $configurations['left'] === false &&
                    $configurations['size'] !== 'full' &&
                    $configurations['top'] === false &&
                    $configurations['bottom'] === false,
                $configurations['size'] => $configurations['top'] || $configurations['bottom'],
                'h-full' => ! $configurations['top'] || ! $configurations['bottom'],
                'w-[100dvw]' => $configurations['top'] || $configurations['bottom'],
            ]); ?>">
                <div x-show="show"
                    x-transition:enter="transform transition ease-in-out duration-700"
                    x-transition:enter-start="<?php if ($configurations['left']) { ?> -translate-x-full <?php } elseif ($configurations['top']) { ?> -translate-y-full <?php } elseif ($configurations['bottom']) { ?> translate-y-full <?php } else { ?> translate-x-full <?php } ?>"
                    x-transition:enter-end="<?php if ($configurations['left']) { ?> translate-x-0 <?php } elseif ($configurations['top']) { ?> translate-y-0 <?php } elseif ($configurations['bottom']) { ?> translate-y-0 <?php } else { ?> translate-x-0 <?php } ?>"
                    x-transition:leave="transform transition ease-in-out duration-700"
                    x-transition:leave-start="<?php if ($configurations['left']) { ?> translate-x-0 <?php } elseif ($configurations['top']) { ?> translate-y-0 <?php } elseif ($configurations['bottom']) { ?> translate-y-0 <?php } else { ?> translate-x-0 <?php } ?>"
                    x-transition:leave-end="<?php if ($configurations['left']) { ?> -translate-x-full <?php } elseif ($configurations['top']) { ?> -translate-y-full <?php } elseif ($configurations['bottom']) { ?> translate-y-full <?php } else { ?> translate-x-full <?php } ?>"
                     class="<?php echo Arr::toCssClasses(['pointer-events-auto w-screen', $configurations['size'],  'h-full' => ! $configurations['top'] || ! $configurations['bottom']]); ?>"
                     <?php if (! $configurations['persistent']) { ?> x-on:mousedown.away="top_ui && (show = false)" <?php } ?>>
                    <div class="<?php echo Arr::toCssClasses([
                        $personalize['wrapper.fifth'],
                        $configurations['size'],
                        'h-full' => ! $configurations['top'] || ! $configurations['bottom'],
                    ]); ?>">
                        <div class="<?php echo e($personalize['header']); ?>">
                            <div class="<?php echo Arr::toCssClasses(['flex items-start', 'justify-between' => $title !== null, 'justify-end' => $title === null]); ?>">
                                <?php if (ExtendBlade::isRenderingLivewireComponent()) { ?><!--[if BLOCK]><![endif]--><?php } ?><?php if ($title) { ?>
                                    <h2 <?php if ($title instanceof ComponentSlot) { ?>
                                            <?php echo e($title->attributes->class($personalize['title.text'])); ?>

                                        <?php } else { ?>
                                            class="<?php echo e($personalize['title.text']); ?>"
                                        <?php } ?>><?php echo e($title); ?></h2>
                                <?php } ?><?php if (ExtendBlade::isRenderingLivewireComponent()) { ?><!--[if ENDBLOCK]><![endif]--><?php } ?>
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
                        </div>
                        <div class="<?php echo e($personalize['body']); ?>">
                            <?php echo e($slot); ?>

                        </div>
                        <?php if (ExtendBlade::isRenderingLivewireComponent()) { ?><!--[if BLOCK]><![endif]--><?php } ?><?php if ($footer) { ?>
                            <div <?php if ($footer instanceof ComponentSlot) { ?> <?php echo e($footer->attributes->class([
                                $personalize['footer'],
                                'justify-start' => $footer->attributes->get('start', false),
                                'justify-end' => $footer->attributes->get('end', false),
                            ])); ?> <?php } else { ?> class="<?php echo e($personalize['footer']); ?>" <?php } ?>>
                                <?php echo e($footer); ?>

                            </div>
                        <?php } ?><?php if (ExtendBlade::isRenderingLivewireComponent()) { ?><!--[if ENDBLOCK]><![endif]--><?php } ?>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
<?php /**PATH /var/www/html/mediction/ravedental.mediction.id/vendor/tallstackui/tallstackui/src/resources/views/components/slide.blade.php ENDPATH**/ ?>