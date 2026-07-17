<?php

use Illuminate\Support\Arr;
use Illuminate\Support\Js;
use Illuminate\View\AnonymousComponent;
use Illuminate\View\ComponentAttributeBag;
use Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys;
use Livewire\Mechanisms\ExtendBlade\ExtendBlade;

$personalize = $classes();
?>

<div <?php if (! $delay) { ?>
         wire:loading
     <?php } else { ?>
         wire:loading.delay<?php echo e(is_string($delay) && $delay !== '1' ? ".{$delay}" : ''); ?>

     <?php } ?> <?php if ($loading) { ?> wire:target="<?php echo e($loading); ?>" <?php } ?> <?php echo e($attributes); ?> class="<?php echo Arr::toCssClasses([
         $configurations['zIndex'],
         $personalize['wrapper.first'],
         $personalize['blur'] => $configurations['blur'] === true,
         $personalize['opacity'] => $configurations['opacity'] === true,
     ]); ?>" x-ref="loading" x-data="tallstackui_loading(<?php echo Js::from($this->getName())->toHtml() ?>, <?php echo Js::from($configurations['overflow'] ?? false)->toHtml() ?>)">
    <div class="<?php echo e($personalize['wrapper.second']); ?>">
        <?php if (ExtendBlade::isRenderingLivewireComponent()) { ?><!--[if BLOCK]><![endif]--><?php } ?><?php if (! $text && empty($slot->toHtml())) { ?>
            <?php if (isset($component)) {
                $__componentOriginal100998c99e03c8e5bcab5165538db40c = $component;
            } ?>
<?php if (isset($attributes)) {
                $__attributesOriginal100998c99e03c8e5bcab5165538db40c = $attributes;
            } ?>
<?php $component = AnonymousComponent::resolve(['view' => 'tallstack-ui::components.icon.generic.loading', 'data' => ['class' => ''.e($personalize['spinner']).'']] + (isset($attributes) && $attributes instanceof ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('tallstack-ui::icon.generic.loading'); ?>
<?php if ($component->shouldRender()) { ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof ComponentAttributeBag) { ?>
<?php $attributes = $attributes->except(AnonymousComponent::ignoredParameterNames()); ?>
<?php } ?>
<?php $component->withAttributes(['class' => ''.e($personalize['spinner']).'']); ?>
<?php SupportCompiledWireKeys::processComponentKey($component); ?>

<?php echo $__env->renderComponent(); ?>
<?php } ?>
<?php if (isset($__attributesOriginal100998c99e03c8e5bcab5165538db40c)) { ?>
<?php $attributes = $__attributesOriginal100998c99e03c8e5bcab5165538db40c; ?>
<?php unset($__attributesOriginal100998c99e03c8e5bcab5165538db40c); ?>
<?php } ?>
<?php if (isset($__componentOriginal100998c99e03c8e5bcab5165538db40c)) { ?>
<?php $component = $__componentOriginal100998c99e03c8e5bcab5165538db40c; ?>
<?php unset($__componentOriginal100998c99e03c8e5bcab5165538db40c); ?>
<?php } ?>
        <?php } else { ?>
            <div class="<?php echo e($personalize['text']); ?>">
                <?php echo $text ?? $slot; ?>

            </div>
        <?php } ?><?php if (ExtendBlade::isRenderingLivewireComponent()) { ?><!--[if ENDBLOCK]><![endif]--><?php } ?>
    </div>
</div>
<?php /**PATH /var/www/html/mediction/ravedental.mediction.id/vendor/tallstackui/tallstackui/src/resources/views/components/loading.blade.php ENDPATH**/ ?>