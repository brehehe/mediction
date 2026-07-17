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

<div x-cloak
     x-data="tallstackui_keyValue(<?php echo $entangle; ?>, <?php echo Js::from($this->getId())->toHtml() ?>, <?php echo Js::from($limit)->toHtml() ?>, <?php echo Js::from($static)->toHtml() ?>, <?php echo Js::from($deleteMethod)->toHtml() ?>)"
     class="<?php echo e($personalize['wrapper.first']); ?>">
    <div class="<?php echo e($personalize['header.wrapper']); ?>">
        <p class="<?php echo e($personalize['header.key']); ?>"><?php echo e($label ?? trans('tallstack-ui::messages.key-value.headers.key')); ?></p>
        <p class="<?php echo e($personalize['header.value']); ?>"><?php echo e($value ?? trans('tallstack-ui::messages.key-value.headers.value')); ?></p>
        <?php if (ExtendBlade::isRenderingLivewireComponent()) { ?><!--[if BLOCK]><![endif]--><?php } ?><?php if ($header) { ?>
            <?php echo e($header); ?>

        <?php } ?><?php if (ExtendBlade::isRenderingLivewireComponent()) { ?><!--[if ENDBLOCK]><![endif]--><?php } ?>
    </div>
    <div x-bind:class="{ 'divide-y divide-gray-300 dark:divide-dark-500' : rows.length > 0 }">
        <div class="<?php echo e($personalize['empty.wrapper']); ?>" dusk="tallstackui_empty_message" x-show="rows.length === 0">
            <p class="<?php echo e($personalize['empty.text']); ?>"><?php echo e(trans('tallstack-ui::messages.key-value.empty')); ?></p>
        </div>
        <template x-for="(row, index) in rows" :key="row.index ?? index">
            <div class="<?php echo Arr::toCssClasses([
                $personalize['list.wrapper'],
                'py-4' => ! $deletable,
            ]); ?>">
                <div>
                    <input x-model="row.key"
                           x-on:keyup.shift.enter="add"
                           x-on:keyup.enter="sync"
                           dusk="tallstackui_input_key"
                           <?php if ($static) {
                               echo 'readonly';
                           } ?>
                           <?php if ($placeholders) { ?> placeholder="<?php echo e(trans('tallstack-ui::messages.key-value.placeholders.key')); ?>"
                           <?php } ?>
                           class="<?php echo e($personalize['list.input.key']); ?>"/>
                </div>
                <div class="<?php echo Arr::toCssClasses([
                    'relative pr-8 mr-2',
                    'top-2' => $deletable,
                ]); ?>">
                    <div>
                        <input x-model="row.value"
                               x-on:keyup.shift.enter="add"
                               x-on:keyup.enter="sync"
                               dusk="tallstackui_input_value"
                               <?php if ($placeholders) { ?> placeholder="<?php echo e(trans('tallstack-ui::messages.key-value.placeholders.value')); ?>"
                               <?php } ?>
                               <?php if ($static) {
                                   echo 'readonly';
                               } ?>
                               class="<?php echo e($personalize['list.input.value']); ?>"/>
                    </div>
                    <?php if (ExtendBlade::isRenderingLivewireComponent()) { ?><!--[if BLOCK]><![endif]--><?php } ?><?php if ($deletable) { ?>
                        <button class="cursor-pointer"
                                type="button"
                                <?php echo e($attributes->only('x-on:remove')); ?>

                                x-on:click="remove(index)">
                            <?php if (ExtendBlade::isRenderingLivewireComponent()) { ?><!--[if BLOCK]><![endif]--><?php } ?><?php if ($icon instanceof ComponentSlot) { ?>
                                <?php echo e($icon); ?>

                            <?php } else { ?>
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
<?php $component->withAttributes(['icon' => TallStackUi::icon($icon ?? 'trash'), 'dusk' => 'tallstackui_delete_row_button', 'internal' => true, 'class' => ''.e($personalize['button.delete']).'']); ?>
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
                        </button>
                    <?php } ?><?php if (ExtendBlade::isRenderingLivewireComponent()) { ?><!--[if ENDBLOCK]><![endif]--><?php } ?>
                </div>
            </div>
        </template>
    </div>
    <button x-on:click="add"
            type="button"
            dusk="tallstackui_add_row_button"
            <?php echo e($attributes->only('x-on:add')); ?>

            class="<?php echo e($personalize['button.add']); ?>"
            x-show="addable">
        <?php echo e(trans('tallstack-ui::messages.key-value.add-row')); ?>

    </button>
</div>
<?php /**PATH /var/www/html/mediction/ravedental.mediction.id/vendor/tallstackui/tallstackui/src/resources/views/components/key-value.blade.php ENDPATH**/ ?>