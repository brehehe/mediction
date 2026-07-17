<?php

use Illuminate\Support\Arr;
use Illuminate\Support\Js;
use Illuminate\View\ComponentAttributeBag;
use Illuminate\View\DynamicComponent;
use Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys;
use Livewire\Mechanisms\ExtendBlade\ExtendBlade;

    $personalize = $classes();
?>

<div x-data="tallstackui_formUpload(
        <?php echo Js::from($this->getId())->toHtml() ?>,
        <?php echo Js::from($property)->toHtml() ?>,
        <?php echo Js::from($multiple)->toHtml() ?>,
        <?php echo Js::from($error)->toHtml() ?>,
        <?php echo Js::from($static)->toHtml() ?>,
        <?php echo Js::from($placeholder)->toHtml() ?>,
        <?php echo Js::from(trans('tallstack-ui::messages.upload.uploaded'))->toHtml() ?>,
        <?php echo Js::from($overflow)->toHtml() ?>,
        <?php echo Js::from($closeAfterUpload)->toHtml() ?>)"
     x-cloak
     x-on:livewire-upload-start="uploading = true"
     x-on:livewire-upload-finish="uploading = false"
     x-on:livewire-upload-error="uploading = false"
     x-on:livewire-upload-progress="progress = $event.detail.progress"
     class="relative" x-on:click.outside="show = false">
     <?php if (ExtendBlade::isRenderingLivewireComponent()) { ?><!--[if BLOCK]><![endif]--><?php } ?><?php if ($static) { ?> <p hidden x-ref="placeholder"><?php echo e($placeholder); ?></p> <?php } ?><?php if (ExtendBlade::isRenderingLivewireComponent()) { ?><!--[if ENDBLOCK]><![endif]--><?php } ?>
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
<?php $component->withAttributes(['value' => $placeholder, 'hint' => $hint, 'x-on:click' => 'show = !show', 'x-ref' => 'input', 'class' => 'cursor-pointer caret-transparent', 'x-on:keydown' => '$event.preventDefault()', 'spellcheck' => 'false', 'dusk' => 'tallstackui_upload_input', 'invalidate' => true, 'floatable' => true]); ?>
<?php SupportCompiledWireKeys::processComponentKey($component); ?>

                              <?php $__env->slot('suffix', null, ['class' => 'ml-1 mr-2']); ?> 
                                <button type="button" class="cursor-pointer" x-on:click="show = !show">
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
<?php $component->withAttributes(['icon' => TallStackUi::icon('arrow-up-tray'), 'internal' => true, 'class' => ''.e($personalize['icon']).'']); ?>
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
                              <?php $__env->endSlot(); ?>
             <?php $__env->slot('label', null, []); ?> 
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
<?php $component->withAttributes(['id' => $id, 'label' => $label, 'x-on:click' => '$event.preventDefault()', 'error' => $errors->has($property)]); ?>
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
             <?php $__env->endSlot(); ?>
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
         <?php if (ExtendBlade::isRenderingLivewireComponent()) { ?><!--[if BLOCK]><![endif]--><?php } ?><?php if ($invalid['status']) { ?>
            <span class="<?php echo e($personalize['invalid']); ?>">
                <?php echo e(trans('tallstack-ui::messages.upload.invalid')); ?>

            </span>
         <?php } ?><?php if (ExtendBlade::isRenderingLivewireComponent()) { ?><!--[if ENDBLOCK]><![endif]--><?php } ?>
    <?php if (ExtendBlade::isRenderingLivewireComponent()) { ?><!--[if BLOCK]><![endif]--><?php } ?><?php if ($preview) { ?>
        <template x-teleport="body">
            <div x-show="preview"
                 x-on:click="preview = false; $nextTick(() => show = true)"
                 x-transition:enter="ease-out duration-300"
                 x-transition:enter-start="opacity-0"
                 x-transition:enter-end="opacity-100"
                 x-transition:leave="ease-in duration-200"
                 x-transition:leave-start="opacity-100"
                 x-transition:leave-end="opacity-0"
                 class="<?php echo e($personalize['preview.backdrop']); ?>"
                 dusk="tallstackui_file_preview_backdrop">
                    <div class="<?php echo e($personalize['preview.wrapper']); ?>">
                        <button class="<?php echo e($personalize['preview.button.base']); ?>" x-on:click="preview = false; $nextTick(() => show = true)">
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
<?php $component->withAttributes(['icon' => TallStackUi::icon('x-mark'), 'class' => ''.e($personalize['preview.button.icon']).'', 'internal' => true]); ?>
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
                        <img x-bind:src="image" class="<?php echo e($personalize['preview.image']); ?>">
                    </div>
            </div>
        </template>
    <?php } ?><?php if (ExtendBlade::isRenderingLivewireComponent()) { ?><!--[if ENDBLOCK]><![endif]--><?php } ?>
     <?php if (isset($component)) {
         $__componentOriginal511d4862ff04963c3c16115c05a86a9d = $component;
     } ?>
<?php if (isset($attributes)) {
         $__attributesOriginal511d4862ff04963c3c16115c05a86a9d = $attributes;
     } ?>
<?php $component = DynamicComponent::resolve(['component' => TallStackUi::prefix('floating')] + (isset($attributes) && $attributes instanceof ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('dynamic-component'); ?>
<?php if ($component->shouldRender()) { ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof ComponentAttributeBag) { ?>
<?php $attributes = $attributes->except(DynamicComponent::ignoredParameterNames()); ?>
<?php } ?>
<?php $component->withAttributes(['floating' => $personalize['floating.default'], 'class' => $personalize['floating.class'], 'dusk' => 'tallstackui_upload_floating']); ?>
<?php SupportCompiledWireKeys::processComponentKey($component); ?>

         <?php if (ExtendBlade::isRenderingLivewireComponent()) { ?><!--[if BLOCK]><![endif]--><?php } ?><?php if (! $static) { ?>
         <div class="<?php echo Arr::toCssClasses(['flex flex-col w-full items-center justify-center', 'mb-2' => $footer?->isNotEmpty()]); ?>">
             <div class="<?php echo e($personalize['placeholder.wrapper']); ?>" :class="{ 'bg-primary-100': dragging }">
                 <div class="<?php echo e($personalize['placeholder.icon.wrapper']); ?>">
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
<?php $component->withAttributes(['icon' => TallStackUi::icon('cloud-arrow-up'), 'internal' => true, 'class' => ''.e($personalize['placeholder.icon.class']).'']); ?>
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
                     <p class="<?php echo e($personalize['placeholder.title']); ?>">
                         <?php echo e(trans('tallstack-ui::messages.upload.upload')); ?>

                     </p>
                 </div>
                 <?php if (ExtendBlade::isRenderingLivewireComponent()) { ?><!--[if BLOCK]><![endif]--><?php } ?><?php if (is_string($tip)) { ?>
                     <p class="<?php echo e($personalize['placeholder.tip']); ?>"><?php echo e($tip); ?></p>
                 <?php } else { ?>
                     <?php echo e($tip); ?>

                 <?php } ?><?php if (ExtendBlade::isRenderingLivewireComponent()) { ?><!--[if ENDBLOCK]><![endif]--><?php } ?>
                 <input id="<?php echo e($property); ?>"
                        type="file"
                        dusk="tallstackui_file_select"
                        <?php if (! app()->runningUnitTests()) { ?> class="<?php echo e($personalize['placeholder.input']); ?>" <?php } ?>
                        x-ref="files"
                        <?php echo e($attributes->only(['accept', 'x-on:upload'])); ?>

                        x-on:change="upload()"
                        x-on:dragover="dragging = true"
                        x-on:dragleave="dragging = false"
                        x-on:drop="dragging = false;"
                        <?php if ($multiple) { ?> multiple <?php } ?> />
             </div>
         </div>
         <?php } ?><?php if (ExtendBlade::isRenderingLivewireComponent()) { ?><!--[if ENDBLOCK]><![endif]--><?php } ?>
         <div class="<?php echo Arr::toCssClasses([$personalize['error.wrapper'], 'mb-2' => $footer?->isNotEmpty()]); ?>" x-show="<?php echo Js::from($error)->toHtml() ?> && error">
             <p class="<?php echo e($personalize['error.message']); ?>" x-text="warning"></p>
         </div>
         <div x-show="uploading"
              role="progressbar"
              class="<?php echo Arr::toCssClasses([$personalize['upload.wrapper'], 'mb-2' => $footer?->isNotEmpty()]); ?>">
             <div class="<?php echo e($personalize['upload.progress']); ?>" x-bind:style="'width: ' + progress + '%'"></div>
         </div>
         <?php if (ExtendBlade::isRenderingLivewireComponent()) { ?><!--[if BLOCK]><![endif]--><?php } ?><?php if ($value) { ?>
             <div class="<?php echo e($personalize['item.wrapper']); ?>" x-ref="items">
                 <ul role="list" class="<?php echo e($personalize['item.ul']); ?>">
                     <?php if (ExtendBlade::isRenderingLivewireComponent()) { ?><!--[if BLOCK]><![endif]--><?php SupportCompiledWireKeys::openLoop(); ?><?php } ?><?php $__currentLoopData = $adapter($value);
             $__env->addLoop($__currentLoopData);
             foreach ($__currentLoopData as $key => $file) {
                 $__env->incrementLoopIndices();
                 $loop = $__env->getLastLoop(); ?><?php if (ExtendBlade::isRenderingLivewireComponent()) { ?><?php SupportCompiledWireKeys::startLoopIteration(); ?><?php } ?>
                         <li class="<?php echo Arr::toCssClasses([$personalize['item.li'], 'py-2' => is_array($value) && count($value) > 1]); ?>">
                             <div class="flex min-w-0 gap-x-4">
                                 <?php if (ExtendBlade::isRenderingLivewireComponent()) { ?><!--[if BLOCK]><![endif]--><?php } ?><?php if ($file['is_image']) { ?>
                                 <img src="<?php echo e($file['url']); ?>"
                                      dusk="tallstackui_file_preview"
                                      <?php if ($preview) { ?> x-on:click="image = <?php echo Js::from($file['url'])->toHtml() ?>; preview = true; show = false" <?php } ?>
                                      class="<?php echo Arr::toCssClasses([$personalize['item.image'], 'cursor-pointer' => $preview]); ?>">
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
<?php $component->withAttributes(['icon' => TallStackUi::icon('document-text'), 'internal' => true, 'class' => $personalize['item.document']]); ?>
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
                                 <div class="flex-auto min-w-0">
                                     <p class="<?php echo e($personalize['item.title']); ?>"><?php echo e($file['real_name']); ?></p>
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
<?php $component->withAttributes(['property' => is_array($value) ? $property.'.'.$key : $property]); ?>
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
                                     <?php if (ExtendBlade::isRenderingLivewireComponent()) { ?><!--[if BLOCK]><![endif]--><?php } ?><?php if ($file['size'] !== null) { ?>
                                         <p class="<?php echo e($personalize['item.size']); ?>">
                                             <span><?php echo e(trans('tallstack-ui::messages.upload.size')); ?>: </span>
                                             <span><?php echo e($file['size']); ?></span>
                                         </p>
                                     <?php } ?><?php if (ExtendBlade::isRenderingLivewireComponent()) { ?><!--[if ENDBLOCK]><![endif]--><?php } ?>
                                 </div>
                             </div>
                             <div class="flex flex-col items-end shrink-0">
                                 <?php if (ExtendBlade::isRenderingLivewireComponent()) { ?><!--[if BLOCK]><![endif]--><?php } ?><?php if ($delete) { ?>
                                     <button type="button"
                                             class="cursor-pointer"
                                             <?php echo e($attributes->only('x-on:remove')); ?>

                                             x-on:click="remove(<?php echo Js::from($deleteMethod)->toHtml() ?>, <?php echo Js::from($file)->toHtml() ?>)">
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
<?php $component->withAttributes(['icon' => TallStackUi::icon('trash'), 'class' => ''.e($personalize['item.delete']).'', 'internal' => true]); ?>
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
                                 <?php } ?><?php if (ExtendBlade::isRenderingLivewireComponent()) { ?><!--[if ENDBLOCK]><![endif]--><?php } ?>
                             </div>
                         </li>
                     <?php if (ExtendBlade::isRenderingLivewireComponent()) { ?><?php SupportCompiledWireKeys::endLoop(); ?><?php } ?><?php } $__env->popLoop();
             $loop = $__env->getLastLoop(); ?><?php if (ExtendBlade::isRenderingLivewireComponent()) { ?><!--[if ENDBLOCK]><![endif]--><?php SupportCompiledWireKeys::closeLoop(); ?><?php } ?>
                 </ul>
             </div>
         <?php } elseif ($static === true) { ?>
             <div class="<?php echo e($personalize['static.empty.wrapper']); ?>">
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
<?php $component->withAttributes(['icon' => TallStackUi::icon('photo'), 'internal' => true, 'class' => ''.e($personalize['static.empty.icon']).'']); ?>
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
                 <h3 class="<?php echo e($personalize['static.empty.title']); ?>">
                     <?php echo e(trans('tallstack-ui::messages.upload.static.empty.title')); ?>

                 </h3>
                 <p class="<?php echo e($personalize['static.empty.description']); ?>">
                     <?php echo e(trans('tallstack-ui::messages.upload.static.empty.description')); ?>

                 </p>
             </div>
         <?php } ?><?php if (ExtendBlade::isRenderingLivewireComponent()) { ?><!--[if ENDBLOCK]><![endif]--><?php } ?>
         <?php if (ExtendBlade::isRenderingLivewireComponent()) { ?><!--[if BLOCK]><![endif]--><?php } ?><?php if ($footer?->isNotEmpty()) { ?>
             <?php if (ExtendBlade::isRenderingLivewireComponent()) { ?><!--[if BLOCK]><![endif]--><?php } ?><?php if (! ($footer->attributes->has('when-uploaded') && ! $value)) { ?>
                  <?php $__env->slot('footer', null, []); ?> 
                     <?php echo e($footer); ?>

                  <?php $__env->endSlot(); ?>
             <?php } ?><?php if (ExtendBlade::isRenderingLivewireComponent()) { ?><!--[if ENDBLOCK]><![endif]--><?php } ?>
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
<?php /**PATH /var/www/html/mediction/ravedental.mediction.id/vendor/tallstackui/tallstackui/src/resources/views/components/form/upload.blade.php ENDPATH**/ ?>