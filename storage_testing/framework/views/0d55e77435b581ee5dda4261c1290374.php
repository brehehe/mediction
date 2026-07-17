<div class="flex aspect-square size-8 items-center justify-center rounded-md bg-accent-content text-accent-foreground">
    <?php
use Illuminate\View\AnonymousComponent;
    use Illuminate\View\ComponentAttributeBag;
    use Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys;

    if (isset($component)) {
        $__componentOriginal159d6670770cb479b1921cea6416c26c = $component;
    } ?>
<?php if (isset($attributes)) {
        $__attributesOriginal159d6670770cb479b1921cea6416c26c = $attributes;
    } ?>
<?php $component = AnonymousComponent::resolve(['view' => 'components.app-logo-icon', 'data' => ['class' => 'size-5 fill-current text-white dark:text-black']] + (isset($attributes) && $attributes instanceof ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('app-logo-icon'); ?>
<?php if ($component->shouldRender()) { ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof ComponentAttributeBag) { ?>
<?php $attributes = $attributes->except(AnonymousComponent::ignoredParameterNames()); ?>
<?php } ?>
<?php $component->withAttributes(['class' => 'size-5 fill-current text-white dark:text-black']); ?>
<?php SupportCompiledWireKeys::processComponentKey($component); ?>

<?php echo $__env->renderComponent(); ?>
<?php } ?>
<?php if (isset($__attributesOriginal159d6670770cb479b1921cea6416c26c)) { ?>
<?php $attributes = $__attributesOriginal159d6670770cb479b1921cea6416c26c; ?>
<?php unset($__attributesOriginal159d6670770cb479b1921cea6416c26c); ?>
<?php } ?>
<?php if (isset($__componentOriginal159d6670770cb479b1921cea6416c26c)) { ?>
<?php $component = $__componentOriginal159d6670770cb479b1921cea6416c26c; ?>
<?php unset($__componentOriginal159d6670770cb479b1921cea6416c26c); ?>
<?php } ?>
</div>
<div class="ms-1 grid flex-1 text-start text-sm">
    <span class="mb-0.5 truncate leading-none font-semibold">Laravel Starter Kit</span>
</div>
<?php /**PATH /var/www/html/mediction/ravedental.mediction.id/resources/views/components/app-logo.blade.php ENDPATH**/ ?>