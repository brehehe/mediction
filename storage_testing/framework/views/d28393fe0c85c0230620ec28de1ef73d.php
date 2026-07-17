<?php
use Illuminate\View\AnonymousComponent;
use Illuminate\View\Compilers\BladeCompiler;
use Illuminate\View\ComponentAttributeBag;
use Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys;

if (isset($component)) {
    $__componentOriginalce5847ac41e2319cc94841d423efce16 = $component;
} ?>
<?php if (isset($attributes)) {
    $__attributesOriginalce5847ac41e2319cc94841d423efce16 = $attributes;
} ?>
<?php $component = AnonymousComponent::resolve(['view' => 'components.layouts.auth.simple', 'data' => ['title' => $title ?? null]] + (isset($attributes) && $attributes instanceof ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('layouts.auth.simple'); ?>
<?php if ($component->shouldRender()) { ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof ComponentAttributeBag) { ?>
<?php $attributes = $attributes->except(AnonymousComponent::ignoredParameterNames()); ?>
<?php } ?>
<?php $component->withAttributes(['title' => BladeCompiler::sanitizeComponentAttribute($title ?? null)]); ?>
<?php SupportCompiledWireKeys::processComponentKey($component); ?>

    <?php echo e($slot); ?>

 <?php echo $__env->renderComponent(); ?>
<?php } ?>
<?php if (isset($__attributesOriginalce5847ac41e2319cc94841d423efce16)) { ?>
<?php $attributes = $__attributesOriginalce5847ac41e2319cc94841d423efce16; ?>
<?php unset($__attributesOriginalce5847ac41e2319cc94841d423efce16); ?>
<?php } ?>
<?php if (isset($__componentOriginalce5847ac41e2319cc94841d423efce16)) { ?>
<?php $component = $__componentOriginalce5847ac41e2319cc94841d423efce16; ?>
<?php unset($__componentOriginalce5847ac41e2319cc94841d423efce16); ?>
<?php } ?>
<?php /**PATH /var/www/html/mediction/ravedental.mediction.id/resources/views/components/layouts/auth.blade.php ENDPATH**/ ?>