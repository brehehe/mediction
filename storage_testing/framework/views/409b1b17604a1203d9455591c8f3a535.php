<?php // [BlazeFolded]:{flux::link}:{/var/www/html/mediction/ravedental.mediction.id/vendor/livewire/flux/src/../stubs/resources/views/flux/link.blade.php}:{1781835918}?>
<?php // [BlazeFolded]:{flux::button}:{/var/www/html/mediction/ravedental.mediction.id/vendor/livewire/flux/src/../stubs/resources/views/flux/button/index.blade.php}:{1781835918}?>
<?php // [BlazeFolded]:{flux::link}:{/var/www/html/mediction/ravedental.mediction.id/vendor/livewire/flux/src/../stubs/resources/views/flux/link.blade.php}:{1781835918}?>
<?php

use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;
use Illuminate\View\AnonymousComponent;
use Illuminate\View\Compilers\BladeCompiler;
use Illuminate\View\ComponentAttributeBag;
use Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys;
use Livewire\Mechanisms\ExtendBlade\ExtendBlade;

?>

<div class="flex flex-col gap-6">
    <?php if (isset($component)) {
        $__componentOriginale5d2f2831f58fdbe96ad6d7cbd41a7dd = $component;
    } ?>
<?php if (isset($attributes)) {
        $__attributesOriginale5d2f2831f58fdbe96ad6d7cbd41a7dd = $attributes;
    } ?>
<?php $component = AnonymousComponent::resolve(['view' => 'components.auth-header', 'data' => ['title' => __('Log in to your account'), 'description' => __('Enter your email and password below to log in')]] + (isset($attributes) && $attributes instanceof ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('auth-header'); ?>
<?php if ($component->shouldRender()) { ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof ComponentAttributeBag) { ?>
<?php $attributes = $attributes->except(AnonymousComponent::ignoredParameterNames()); ?>
<?php } ?>
<?php $component->withAttributes(['title' => BladeCompiler::sanitizeComponentAttribute(__('Log in to your account')), 'description' => BladeCompiler::sanitizeComponentAttribute(__('Enter your email and password below to log in'))]); ?>
<?php SupportCompiledWireKeys::processComponentKey($component); ?>

<?php echo $__env->renderComponent(); ?>
<?php } ?>
<?php if (isset($__attributesOriginale5d2f2831f58fdbe96ad6d7cbd41a7dd)) { ?>
<?php $attributes = $__attributesOriginale5d2f2831f58fdbe96ad6d7cbd41a7dd; ?>
<?php unset($__attributesOriginale5d2f2831f58fdbe96ad6d7cbd41a7dd); ?>
<?php } ?>
<?php if (isset($__componentOriginale5d2f2831f58fdbe96ad6d7cbd41a7dd)) { ?>
<?php $component = $__componentOriginale5d2f2831f58fdbe96ad6d7cbd41a7dd; ?>
<?php unset($__componentOriginale5d2f2831f58fdbe96ad6d7cbd41a7dd); ?>
<?php } ?>

    <!-- Session Status -->
    <?php if (isset($component)) {
        $__componentOriginal7c1bf3a9346f208f66ee83b06b607fb5 = $component;
    } ?>
<?php if (isset($attributes)) {
        $__attributesOriginal7c1bf3a9346f208f66ee83b06b607fb5 = $attributes;
    } ?>
<?php $component = AnonymousComponent::resolve(['view' => 'components.auth-session-status', 'data' => ['class' => 'text-center', 'status' => session('status')]] + (isset($attributes) && $attributes instanceof ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('auth-session-status'); ?>
<?php if ($component->shouldRender()) { ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof ComponentAttributeBag) { ?>
<?php $attributes = $attributes->except(AnonymousComponent::ignoredParameterNames()); ?>
<?php } ?>
<?php $component->withAttributes(['class' => 'text-center', 'status' => BladeCompiler::sanitizeComponentAttribute(session('status'))]); ?>
<?php SupportCompiledWireKeys::processComponentKey($component); ?>

<?php echo $__env->renderComponent(); ?>
<?php } ?>
<?php if (isset($__attributesOriginal7c1bf3a9346f208f66ee83b06b607fb5)) { ?>
<?php $attributes = $__attributesOriginal7c1bf3a9346f208f66ee83b06b607fb5; ?>
<?php unset($__attributesOriginal7c1bf3a9346f208f66ee83b06b607fb5); ?>
<?php } ?>
<?php if (isset($__componentOriginal7c1bf3a9346f208f66ee83b06b607fb5)) { ?>
<?php $component = $__componentOriginal7c1bf3a9346f208f66ee83b06b607fb5; ?>
<?php unset($__componentOriginal7c1bf3a9346f208f66ee83b06b607fb5); ?>
<?php } ?>

    <form wire:submit="login" class="flex flex-col gap-6">
        <!-- Email Address -->
        <?php $__blaze->ensureRequired('/var/www/html/mediction/ravedental.mediction.id/vendor/livewire/flux/src/../stubs/resources/views/flux/input/index.blade.php', $__blaze->compiledPath.'/e53e87f5f44eee5bdeb8b98ba8af5d78.php'); ?>
<?php $__blaze->pushData(['wire:model' => 'email', 'label' => __('Email address'), 'type' => 'email', 'required' => true, 'autofocus' => true, 'autocomplete' => 'email', 'placeholder' => 'email@example.com']); ?>
<?php _e53e87f5f44eee5bdeb8b98ba8af5d78($__blaze, ['wire:model' => 'email', 'label' => __('Email address'), 'type' => 'email', 'required' => true, 'autofocus' => true, 'autocomplete' => 'email', 'placeholder' => 'email@example.com'], [], ['label', 'required', 'autofocus'], [], $__this ?? (isset($this) ? $this : null)); ?>
<?php $__blaze->popData(); ?>

        <!-- Password -->
        <div class="relative">
            <?php $__blaze->ensureRequired('/var/www/html/mediction/ravedental.mediction.id/vendor/livewire/flux/src/../stubs/resources/views/flux/input/index.blade.php', $__blaze->compiledPath.'/e53e87f5f44eee5bdeb8b98ba8af5d78.php'); ?>
<?php $__blaze->pushData(['wire:model' => 'password', 'label' => __('Password'), 'type' => 'password', 'required' => true, 'autocomplete' => 'current-password', 'placeholder' => __('Password')]); ?>
<?php _e53e87f5f44eee5bdeb8b98ba8af5d78($__blaze, ['wire:model' => 'password', 'label' => __('Password'), 'type' => 'password', 'required' => true, 'autocomplete' => 'current-password', 'placeholder' => __('Password')], [], ['label', 'required', 'placeholder'], [], $__this ?? (isset($this) ? $this : null)); ?>
<?php $__blaze->popData(); ?>

            <?php if (ExtendBlade::isRenderingLivewireComponent()) { ?><!--[if BLOCK]><![endif]--><?php } ?><?php if (Route::has('password.request')) { ?>
                <?php ob_start(); ?><a class="inline font-medium underline-offset-[6px] hover:decoration-current underline [[data-color]&gt;&amp;]:text-inherit [[data-color]&gt;&amp;]:decoration-current/20 dark:[[data-color]&gt;&amp;]:decoration-current/50 [[data-color]&gt;&amp;]:hover:decoration-current text-[var(--color-accent-content)] decoration-[color-mix(in_oklab,var(--color-accent-content),transparent_80%)] absolute end-0 top-0 text-sm" <?php if (($__blazeAttr = route('password.request')) !== false && ! is_null($__blazeAttr)) { ?>href="<?php echo e($__blazeAttr === true ? 'href' : $__blazeAttr); ?>"<?php } unset($__blazeAttr); ?> wire:navigate="" data-flux-link ><?php ob_start(); ?>
                    <?php echo e(__('Forgot your password?')); ?>

                <?php echo trim(ob_get_clean()); ?></a><?php echo ltrim(ob_get_clean()); ?>
            <?php } ?><?php if (ExtendBlade::isRenderingLivewireComponent()) { ?><!--[if ENDBLOCK]><![endif]--><?php } ?>
        </div>

        <!-- Remember Me -->
        <?php $__blaze->ensureRequired('/var/www/html/mediction/ravedental.mediction.id/vendor/livewire/flux/src/../stubs/resources/views/flux/checkbox/index.blade.php', $__blaze->compiledPath.'/67a3e9449a0e00f725b804d4bbf5209f.php'); ?>
<?php $__blaze->pushData(['wire:model' => 'remember', 'label' => __('Remember me')]); ?>
<?php _67a3e9449a0e00f725b804d4bbf5209f($__blaze, ['wire:model' => 'remember', 'label' => __('Remember me')], [], ['label'], [], $__this ?? (isset($this) ? $this : null)); ?>
<?php $__blaze->popData(); ?>

        <div class="flex items-center justify-end">
            <?php ob_start(); ?><button type="submit" class="relative items-center font-medium justify-center gap-2 whitespace-nowrap disabled:opacity-75 dark:disabled:opacity-75 disabled:cursor-default disabled:pointer-events-none justify-center h-10 text-sm rounded-lg ps-4 pe-4 inline-flex  bg-[var(--color-accent)] hover:bg-[color-mix(in_oklab,_var(--color-accent),_transparent_10%)] text-[var(--color-accent-foreground)] border border-black/10 dark:border-0 shadow-[inset_0px_1px_--theme(--color-white/.2)] [[data-flux-button-group]_&amp;]:border-e-0 [:is([data-flux-button-group]&gt;&amp;:last-child,_[data-flux-button-group]_:last-child&gt;&amp;)]:border-e-[1px] dark:[:is([data-flux-button-group]&gt;&amp;:last-child,_[data-flux-button-group]_:last-child&gt;&amp;)]:border-e-0 dark:[:is([data-flux-button-group]&gt;&amp;:last-child,_[data-flux-button-group]_:last-child&gt;&amp;)]:border-s-[1px] [:is([data-flux-button-group]&gt;&amp;:not(:first-child),_[data-flux-button-group]_:not(:first-child)&gt;&amp;)]:border-s-[color-mix(in_srgb,var(--color-accent-foreground),transparent_85%)] *:transition-opacity [&amp;[disabled]&gt;:not([data-flux-loading-indicator])]:opacity-0 [&amp;[disabled]&gt;[data-flux-loading-indicator]]:opacity-100 [&amp;[disabled]]:pointer-events-none  w-full" data-flux-button="data-flux-button" data-flux-group-target="data-flux-group-target">
        <div class="absolute inset-0 flex items-center justify-center opacity-0" data-flux-loading-indicator>
                <svg class="shrink-0 [:where(&amp;)]:size-4 animate-spin" data-flux-icon xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" aria-hidden="true" data-slot="icon">
    <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
    <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
</svg>
                    </div>
        
        
                    
            
            <span><?php ob_start(); ?><?php echo e(__('Log in')); ?><?php echo trim(ob_get_clean()); ?></span>
    </button>
<?php echo ltrim(ob_get_clean()); ?>
        </div>
    </form>

    <?php if (ExtendBlade::isRenderingLivewireComponent()) { ?><!--[if BLOCK]><![endif]--><?php } ?><?php if (Route::has('register')) { ?>
        <div class="space-x-1 rtl:space-x-reverse text-center text-sm text-zinc-600 dark:text-zinc-400">
            <?php echo e(__('Don\'t have an account?')); ?>

            <?php ob_start(); ?><a class="inline font-medium underline-offset-[6px] hover:decoration-current underline [[data-color]&gt;&amp;]:text-inherit [[data-color]&gt;&amp;]:decoration-current/20 dark:[[data-color]&gt;&amp;]:decoration-current/50 [[data-color]&gt;&amp;]:hover:decoration-current text-[var(--color-accent-content)] decoration-[color-mix(in_oklab,var(--color-accent-content),transparent_80%)]" <?php if (($__blazeAttr = route('register')) !== false && ! is_null($__blazeAttr)) { ?>href="<?php echo e($__blazeAttr === true ? 'href' : $__blazeAttr); ?>"<?php } unset($__blazeAttr); ?> wire:navigate="" data-flux-link ><?php ob_start(); ?><?php echo e(__('Sign up')); ?><?php echo trim(ob_get_clean()); ?></a><?php echo ltrim(ob_get_clean()); ?>
        </div>
    <?php } ?><?php if (ExtendBlade::isRenderingLivewireComponent()) { ?><!--[if ENDBLOCK]><![endif]--><?php } ?>
</div><?php /**PATH /var/www/html/mediction/ravedental.mediction.id/resources/views/livewire/auth/login.blade.php ENDPATH**/ ?>