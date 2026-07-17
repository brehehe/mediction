<?php
use Illuminate\View\AnonymousComponent;
use Illuminate\View\Compilers\BladeCompiler;
use Illuminate\View\ComponentAttributeBag;
use Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys;

if (isset($component)) {
    $__componentOriginal5863877a5171c196453bfa0bd807e410 = $component;
} ?>
<?php if (isset($attributes)) {
    $__attributesOriginal5863877a5171c196453bfa0bd807e410 = $attributes;
} ?>
<?php $component = AnonymousComponent::resolve(['view' => 'components.layouts.app', 'data' => ['title' => __('Dashboard')]] + (isset($attributes) && $attributes instanceof ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('layouts.app'); ?>
<?php if ($component->shouldRender()) { ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof ComponentAttributeBag) { ?>
<?php $attributes = $attributes->except(AnonymousComponent::ignoredParameterNames()); ?>
<?php } ?>
<?php $component->withAttributes(['title' => BladeCompiler::sanitizeComponentAttribute(__('Dashboard'))]); ?>
<?php SupportCompiledWireKeys::processComponentKey($component); ?>

    <div class="flex h-full w-full flex-1 flex-col gap-4 rounded-xl">
        <div class="grid auto-rows-min gap-4 md:grid-cols-3">
            <div class="relative aspect-video overflow-hidden rounded-xl border border-neutral-200 dark:border-neutral-700">
                <?php if (isset($component)) {
                    $__componentOriginal1e4630c5daeca7ac226f30794c203a2d = $component;
                } ?>
<?php if (isset($attributes)) {
                    $__attributesOriginal1e4630c5daeca7ac226f30794c203a2d = $attributes;
                } ?>
<?php $component = AnonymousComponent::resolve(['view' => 'components.placeholder-pattern', 'data' => ['class' => 'absolute inset-0 size-full stroke-gray-900/20 dark:stroke-neutral-100/20']] + (isset($attributes) && $attributes instanceof ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('placeholder-pattern'); ?>
<?php if ($component->shouldRender()) { ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof ComponentAttributeBag) { ?>
<?php $attributes = $attributes->except(AnonymousComponent::ignoredParameterNames()); ?>
<?php } ?>
<?php $component->withAttributes(['class' => 'absolute inset-0 size-full stroke-gray-900/20 dark:stroke-neutral-100/20']); ?>
<?php SupportCompiledWireKeys::processComponentKey($component); ?>

<?php echo $__env->renderComponent(); ?>
<?php } ?>
<?php if (isset($__attributesOriginal1e4630c5daeca7ac226f30794c203a2d)) { ?>
<?php $attributes = $__attributesOriginal1e4630c5daeca7ac226f30794c203a2d; ?>
<?php unset($__attributesOriginal1e4630c5daeca7ac226f30794c203a2d); ?>
<?php } ?>
<?php if (isset($__componentOriginal1e4630c5daeca7ac226f30794c203a2d)) { ?>
<?php $component = $__componentOriginal1e4630c5daeca7ac226f30794c203a2d; ?>
<?php unset($__componentOriginal1e4630c5daeca7ac226f30794c203a2d); ?>
<?php } ?>
            </div>
            <div class="relative aspect-video overflow-hidden rounded-xl border border-neutral-200 dark:border-neutral-700">
                <?php if (isset($component)) {
                    $__componentOriginal1e4630c5daeca7ac226f30794c203a2d = $component;
                } ?>
<?php if (isset($attributes)) {
                    $__attributesOriginal1e4630c5daeca7ac226f30794c203a2d = $attributes;
                } ?>
<?php $component = AnonymousComponent::resolve(['view' => 'components.placeholder-pattern', 'data' => ['class' => 'absolute inset-0 size-full stroke-gray-900/20 dark:stroke-neutral-100/20']] + (isset($attributes) && $attributes instanceof ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('placeholder-pattern'); ?>
<?php if ($component->shouldRender()) { ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof ComponentAttributeBag) { ?>
<?php $attributes = $attributes->except(AnonymousComponent::ignoredParameterNames()); ?>
<?php } ?>
<?php $component->withAttributes(['class' => 'absolute inset-0 size-full stroke-gray-900/20 dark:stroke-neutral-100/20']); ?>
<?php SupportCompiledWireKeys::processComponentKey($component); ?>

<?php echo $__env->renderComponent(); ?>
<?php } ?>
<?php if (isset($__attributesOriginal1e4630c5daeca7ac226f30794c203a2d)) { ?>
<?php $attributes = $__attributesOriginal1e4630c5daeca7ac226f30794c203a2d; ?>
<?php unset($__attributesOriginal1e4630c5daeca7ac226f30794c203a2d); ?>
<?php } ?>
<?php if (isset($__componentOriginal1e4630c5daeca7ac226f30794c203a2d)) { ?>
<?php $component = $__componentOriginal1e4630c5daeca7ac226f30794c203a2d; ?>
<?php unset($__componentOriginal1e4630c5daeca7ac226f30794c203a2d); ?>
<?php } ?>
            </div>
            <div class="relative aspect-video overflow-hidden rounded-xl border border-neutral-200 dark:border-neutral-700">
                <?php if (isset($component)) {
                    $__componentOriginal1e4630c5daeca7ac226f30794c203a2d = $component;
                } ?>
<?php if (isset($attributes)) {
                    $__attributesOriginal1e4630c5daeca7ac226f30794c203a2d = $attributes;
                } ?>
<?php $component = AnonymousComponent::resolve(['view' => 'components.placeholder-pattern', 'data' => ['class' => 'absolute inset-0 size-full stroke-gray-900/20 dark:stroke-neutral-100/20']] + (isset($attributes) && $attributes instanceof ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('placeholder-pattern'); ?>
<?php if ($component->shouldRender()) { ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof ComponentAttributeBag) { ?>
<?php $attributes = $attributes->except(AnonymousComponent::ignoredParameterNames()); ?>
<?php } ?>
<?php $component->withAttributes(['class' => 'absolute inset-0 size-full stroke-gray-900/20 dark:stroke-neutral-100/20']); ?>
<?php SupportCompiledWireKeys::processComponentKey($component); ?>

<?php echo $__env->renderComponent(); ?>
<?php } ?>
<?php if (isset($__attributesOriginal1e4630c5daeca7ac226f30794c203a2d)) { ?>
<?php $attributes = $__attributesOriginal1e4630c5daeca7ac226f30794c203a2d; ?>
<?php unset($__attributesOriginal1e4630c5daeca7ac226f30794c203a2d); ?>
<?php } ?>
<?php if (isset($__componentOriginal1e4630c5daeca7ac226f30794c203a2d)) { ?>
<?php $component = $__componentOriginal1e4630c5daeca7ac226f30794c203a2d; ?>
<?php unset($__componentOriginal1e4630c5daeca7ac226f30794c203a2d); ?>
<?php } ?>
            </div>
        </div>
        <div class="relative h-full flex-1 overflow-hidden rounded-xl border border-neutral-200 dark:border-neutral-700">
            <?php if (isset($component)) {
                $__componentOriginal1e4630c5daeca7ac226f30794c203a2d = $component;
            } ?>
<?php if (isset($attributes)) {
                $__attributesOriginal1e4630c5daeca7ac226f30794c203a2d = $attributes;
            } ?>
<?php $component = AnonymousComponent::resolve(['view' => 'components.placeholder-pattern', 'data' => ['class' => 'absolute inset-0 size-full stroke-gray-900/20 dark:stroke-neutral-100/20']] + (isset($attributes) && $attributes instanceof ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('placeholder-pattern'); ?>
<?php if ($component->shouldRender()) { ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof ComponentAttributeBag) { ?>
<?php $attributes = $attributes->except(AnonymousComponent::ignoredParameterNames()); ?>
<?php } ?>
<?php $component->withAttributes(['class' => 'absolute inset-0 size-full stroke-gray-900/20 dark:stroke-neutral-100/20']); ?>
<?php SupportCompiledWireKeys::processComponentKey($component); ?>

<?php echo $__env->renderComponent(); ?>
<?php } ?>
<?php if (isset($__attributesOriginal1e4630c5daeca7ac226f30794c203a2d)) { ?>
<?php $attributes = $__attributesOriginal1e4630c5daeca7ac226f30794c203a2d; ?>
<?php unset($__attributesOriginal1e4630c5daeca7ac226f30794c203a2d); ?>
<?php } ?>
<?php if (isset($__componentOriginal1e4630c5daeca7ac226f30794c203a2d)) { ?>
<?php $component = $__componentOriginal1e4630c5daeca7ac226f30794c203a2d; ?>
<?php unset($__componentOriginal1e4630c5daeca7ac226f30794c203a2d); ?>
<?php } ?>
        </div>
    </div>
 <?php echo $__env->renderComponent(); ?>
<?php } ?>
<?php if (isset($__attributesOriginal5863877a5171c196453bfa0bd807e410)) { ?>
<?php $attributes = $__attributesOriginal5863877a5171c196453bfa0bd807e410; ?>
<?php unset($__attributesOriginal5863877a5171c196453bfa0bd807e410); ?>
<?php } ?>
<?php if (isset($__componentOriginal5863877a5171c196453bfa0bd807e410)) { ?>
<?php $component = $__componentOriginal5863877a5171c196453bfa0bd807e410; ?>
<?php unset($__componentOriginal5863877a5171c196453bfa0bd807e410); ?>
<?php } ?>
<?php /**PATH /var/www/html/mediction/ravedental.mediction.id/resources/views/dashboard.blade.php ENDPATH**/ ?>