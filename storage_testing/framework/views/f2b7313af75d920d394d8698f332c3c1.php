<?php

use Illuminate\Support\Arr;
use Illuminate\Support\Js;
use Illuminate\View\ComponentAttributeBag;
use Illuminate\View\DynamicComponent;
use Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys;

    $personalize = $classes();
?>

<div x-cloak
     x-data="tallstackui_dialog(<?php echo Js::from(session()->pull('tallstackui:dialog'))->toHtml() ?>, <?php echo Js::from(trans('tallstack-ui::messages.dialog.button'))->toHtml() ?>, <?php echo Js::from($configurations['overflow'] ?? false)->toHtml() ?>)"
     x-on:tallstackui:dialog.window="add($event.detail)"
     class="<?php echo Arr::toCssClasses(['relative', $configurations['z-index']]); ?>"
     aria-labelledby="modal-title"
     role="dialog"
     aria-modal="true"
     x-show="show">
    <div x-show="show"
         x-transition:enter="ease-out duration-300"
         x-transition:enter-start="opacity-0"
         x-transition:enter-end="opacity-100"
         x-transition:leave="ease-in duration-200"
         x-transition:leave-start="opacity-100"
         x-transition:leave-end="opacity-0"
         class="<?php echo e($personalize['background']); ?>"></div>
    <div class="<?php echo Arr::toCssClasses([$personalize['wrapper.first'], 'backdrop-blur-sm' => $configurations['blur']]); ?>">
        <div class="<?php echo e($personalize['wrapper.second']); ?>">
            <div x-show="show"
                 x-transition:enter="ease-out duration-300"
                 x-transition:enter-start="opacity-0 translate-y-4 sm:translate-y-0 sm:scale-95"
                 x-transition:enter-end="opacity-100 translate-y-0 sm:scale-100"
                 x-transition:leave="ease-in duration-200"
                 x-transition:leave-start="opacity-100 translate-y-0 sm:scale-100"
                 x-transition:leave-end="opacity-0 translate-y-4 sm:translate-y-0 sm:scale-95"
                 class="<?php echo e($personalize['wrapper.third']); ?>"
                 <?php if (! $configurations['persistent']) { ?> x-on:click.outside="top_ui && remove(true)" <?php } ?>>
                <div class="<?php echo e($personalize['buttons.close.wrapper']); ?>">
                    <button x-on:click="remove()">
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
<?php $component->withAttributes(['icon' => TallStackUi::icon('x-mark'), 'dusk' => 'tallstackui_dialog_close', 'internal' => true, 'class' => ''.e($personalize['buttons.close.icon']).'']); ?>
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
                <div>
                    <div class="<?php echo e($personalize['icon.wrapper']); ?>"
                         x-bind:class="{
                            '<?php echo e($colors['icon']['background']['success']); ?>': dialog.type === 'success',
                            '<?php echo e($colors['icon']['background']['error']); ?>': dialog.type === 'error',
                            '<?php echo e($colors['icon']['background']['info']); ?>': dialog.type === 'info',
                            '<?php echo e($colors['icon']['background']['warning']); ?>': dialog.type === 'warning',
                            '<?php echo e($colors['icon']['background']['question']); ?>': dialog.type === 'question'
                        }">
                        <div x-show="dialog.type === 'success'">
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
<?php $component->withAttributes(['icon' => TallStackUi::icon('check-circle'), 'outline' => true, 'internal' => true, 'class' => Arr::toCssClasses([$personalize['icon.size'], $colors['icon']['icon']['success']])]); ?>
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
                        </div>
                        <div x-show="dialog.type === 'error'">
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
<?php $component->withAttributes(['icon' => TallStackUi::icon('x-circle'), 'outline' => true, 'internal' => true, 'class' => Arr::toCssClasses([$personalize['icon.size'], $colors['icon']['icon']['error']])]); ?>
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
                        </div>
                        <div x-show="dialog.type === 'info'">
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
<?php $component->withAttributes(['icon' => TallStackUi::icon('information-circle'), 'outline' => true, 'internal' => true, 'class' => Arr::toCssClasses([$personalize['icon.size'], $colors['icon']['icon']['info']])]); ?>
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
                        </div>
                        <div x-show="dialog.type === 'warning'">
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
<?php $component->withAttributes(['icon' => TallStackUi::icon('exclamation-circle'), 'outline' => true, 'internal' => true, 'class' => Arr::toCssClasses([$personalize['icon.size'], $colors['icon']['icon']['warning']])]); ?>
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
                        </div>
                        <div x-show="dialog.type === 'question'">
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
<?php $component->withAttributes(['icon' => TallStackUi::icon('question-mark-circle'), 'outline' => true, 'internal' => true, 'class' => Arr::toCssClasses([$personalize['icon.size'], $colors['icon']['icon']['question']])]); ?>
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
                        </div>
                    </div>
                    <div class="<?php echo e($personalize['text.wrapper']); ?>">
                        <h3 class="<?php echo e($personalize['text.title']); ?>" x-html="dialog.title"></h3>
                        <div class="<?php echo e($personalize['text.description.wrapper']); ?>">
                            <p class="<?php echo e($personalize['text.description.text']); ?>" x-html="dialog.description"></p>
                        </div>
                    </div>
                </div>
                <div class="<?php echo e($personalize['buttons.wrapper']); ?>">
                    <div x-show="dialog.options?.cancel">
                        <?php if (isset($component)) {
                            $__componentOriginal511d4862ff04963c3c16115c05a86a9d = $component;
                        } ?>
<?php if (isset($attributes)) {
                            $__attributesOriginal511d4862ff04963c3c16115c05a86a9d = $attributes;
                        } ?>
<?php $component = DynamicComponent::resolve(['component' => TallStackUi::prefix('button')] + (isset($attributes) && $attributes instanceof ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('dynamic-component'); ?>
<?php if ($component->shouldRender()) { ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof ComponentAttributeBag) { ?>
<?php $attributes = $attributes->except(DynamicComponent::ignoredParameterNames()); ?>
<?php } ?>
<?php $component->withAttributes(['color' => $colors['cancel'], 'class' => 'w-full text-sm', 'x-on:click' => 'reject(dialog, $el)', 'x-text' => 'dialog.options?.cancel?.text', 'dusk' => 'tallstackui_dialog_rejection']); ?>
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
                    </div>
                    <button class="<?php echo e($personalize['buttons.confirm']); ?>" x-bind:class="{
                            'sm:w-auto' : dialog.options?.cancel,
                            'col-span-full' : !dialog.options?.cancel,
                            '<?php echo e($colors['confirm']['success']); ?>': dialog.type === 'success',
                            '<?php echo e($colors['confirm']['error']); ?>': dialog.type === 'error',
                            '<?php echo e($colors['confirm']['info']); ?>': dialog.type === 'info',
                            '<?php echo e($colors['confirm']['warning']); ?>': dialog.type === 'warning',
                            '<?php echo e($colors['confirm']['question']); ?>': dialog.type === 'question'
                        }" dusk="tallstackui_dialog_confirmation"
                           x-on:click="accept(dialog, $el)"
                           x-show="dialog.options?.confirm"
                           x-text="dialog.options?.confirm?.text ?? text.ok"></button>
                </div>
            </div>
        </div>
    </div>
</div>
<?php /**PATH /var/www/html/mediction/otto.mediction.id/vendor/tallstackui/tallstackui/src/resources/views/components/interaction/dialog.blade.php ENDPATH**/ ?>