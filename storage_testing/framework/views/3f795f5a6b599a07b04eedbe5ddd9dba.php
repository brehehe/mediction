<?php // [BlazeFolded]:{flux::link}:{/var/www/html/mediction/ravedental.mediction.id/vendor/livewire/flux/src/../stubs/resources/views/flux/link.blade.php}:{1781835918}?>
<?php // [BlazeFolded]:{flux::text}:{/var/www/html/mediction/ravedental.mediction.id/vendor/livewire/flux/src/../stubs/resources/views/flux/text.blade.php}:{1781835918}?>
<?php // [BlazeFolded]:{flux::text}:{/var/www/html/mediction/ravedental.mediction.id/vendor/livewire/flux/src/../stubs/resources/views/flux/text.blade.php}:{1781835918}?>
<?php // [BlazeFolded]:{flux::button}:{/var/www/html/mediction/ravedental.mediction.id/vendor/livewire/flux/src/../stubs/resources/views/flux/button/index.blade.php}:{1781835918}?>
<?php

use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\View\AnonymousComponent;
use Illuminate\View\Compilers\BladeCompiler;
use Illuminate\View\ComponentAttributeBag;
use Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys;
use Livewire\Mechanisms\ExtendBlade\ExtendBlade;

?>

<section class="w-full">
    <?php echo $__env->make('partials.settings-heading', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>

    <?php if (isset($component)) {
        $__componentOriginal951a5936e8413b65cd052beecc1fba57 = $component;
    } ?>
<?php if (isset($attributes)) {
        $__attributesOriginal951a5936e8413b65cd052beecc1fba57 = $attributes;
    } ?>
<?php $component = AnonymousComponent::resolve(['view' => 'components.settings.layout', 'data' => ['heading' => __('Profile'), 'subheading' => __('Update your name and email address')]] + (isset($attributes) && $attributes instanceof ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('settings.layout'); ?>
<?php if ($component->shouldRender()) { ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof ComponentAttributeBag) { ?>
<?php $attributes = $attributes->except(AnonymousComponent::ignoredParameterNames()); ?>
<?php } ?>
<?php $component->withAttributes(['heading' => BladeCompiler::sanitizeComponentAttribute(__('Profile')), 'subheading' => BladeCompiler::sanitizeComponentAttribute(__('Update your name and email address'))]); ?>
<?php SupportCompiledWireKeys::processComponentKey($component); ?>

        <form wire:submit="updateProfileInformation" class="my-6 w-full space-y-6">
            <?php $__blaze->ensureRequired('/var/www/html/mediction/ravedental.mediction.id/vendor/livewire/flux/src/../stubs/resources/views/flux/input/index.blade.php', $__blaze->compiledPath.'/e53e87f5f44eee5bdeb8b98ba8af5d78.php'); ?>
<?php $__blaze->pushData(['wire:model' => 'name', 'label' => __('Name'), 'type' => 'text', 'required' => true, 'autofocus' => true, 'autocomplete' => 'name']); ?>
<?php _e53e87f5f44eee5bdeb8b98ba8af5d78($__blaze, ['wire:model' => 'name', 'label' => __('Name'), 'type' => 'text', 'required' => true, 'autofocus' => true, 'autocomplete' => 'name'], [], ['label', 'required', 'autofocus'], [], $__this ?? (isset($this) ? $this : null)); ?>
<?php $__blaze->popData(); ?>

            <div>
                <?php $__blaze->ensureRequired('/var/www/html/mediction/ravedental.mediction.id/vendor/livewire/flux/src/../stubs/resources/views/flux/input/index.blade.php', $__blaze->compiledPath.'/e53e87f5f44eee5bdeb8b98ba8af5d78.php'); ?>
<?php $__blaze->pushData(['wire:model' => 'email', 'label' => __('Email'), 'type' => 'email', 'required' => true, 'autocomplete' => 'email']); ?>
<?php _e53e87f5f44eee5bdeb8b98ba8af5d78($__blaze, ['wire:model' => 'email', 'label' => __('Email'), 'type' => 'email', 'required' => true, 'autocomplete' => 'email'], [], ['label', 'required'], [], $__this ?? (isset($this) ? $this : null)); ?>
<?php $__blaze->popData(); ?>

                <?php if (ExtendBlade::isRenderingLivewireComponent()) { ?><!--[if BLOCK]><![endif]--><?php } ?><?php if (auth()->user() instanceof MustVerifyEmail && ! auth()->user()->hasVerifiedEmail()) { ?>
                    <div>
                        <?php ob_start(); ?><p class="[:where(&amp;)]:font-normal [:where(&amp;)]:text-sm [:where(&amp;)]:text-zinc-500 [:where(&amp;)]:dark:text-white/70 mt-4" data-flux-text ><?php ob_start(); ?>
                            <?php echo e(__('Your email address is unverified.')); ?>


                            <?php ob_start(); ?><a class="inline font-medium underline-offset-[6px] hover:decoration-current underline [[data-color]&gt;&amp;]:text-inherit [[data-color]&gt;&amp;]:decoration-current/20 dark:[[data-color]&gt;&amp;]:decoration-current/50 [[data-color]&gt;&amp;]:hover:decoration-current text-[var(--color-accent-content)] decoration-[color-mix(in_oklab,var(--color-accent-content),transparent_80%)] text-sm cursor-pointer" wire:click.prevent="resendVerificationNotification" data-flux-link ><?php ob_start(); ?>
                                <?php echo e(__('Click here to re-send the verification email.')); ?>

                            <?php echo trim(ob_get_clean()); ?></a><?php echo ltrim(ob_get_clean()); ?>
                        <?php echo trim(ob_get_clean()); ?></p><?php echo ltrim(ob_get_clean()); ?>

                        <?php if (ExtendBlade::isRenderingLivewireComponent()) { ?><!--[if BLOCK]><![endif]--><?php } ?><?php if (session('status') === 'verification-link-sent') { ?>
                            <?php ob_start(); ?><p class="[:where(&amp;)]:font-normal [:where(&amp;)]:text-sm [:where(&amp;)]:text-zinc-500 [:where(&amp;)]:dark:text-white/70 mt-2 font-medium !dark:text-green-400 !text-green-600" data-flux-text ><?php ob_start(); ?>
                                <?php echo e(__('A new verification link has been sent to your email address.')); ?>

                            <?php echo trim(ob_get_clean()); ?></p><?php echo ltrim(ob_get_clean()); ?>
                        <?php } ?><?php if (ExtendBlade::isRenderingLivewireComponent()) { ?><!--[if ENDBLOCK]><![endif]--><?php } ?>
                    </div>
                <?php } ?><?php if (ExtendBlade::isRenderingLivewireComponent()) { ?><!--[if ENDBLOCK]><![endif]--><?php } ?>
            </div>

            <div class="flex items-center gap-4">
                <div class="flex items-center justify-end">
                    <?php ob_start(); ?><button type="submit" class="relative items-center font-medium justify-center gap-2 whitespace-nowrap disabled:opacity-75 dark:disabled:opacity-75 disabled:cursor-default disabled:pointer-events-none justify-center h-10 text-sm rounded-lg ps-4 pe-4 inline-flex  bg-[var(--color-accent)] hover:bg-[color-mix(in_oklab,_var(--color-accent),_transparent_10%)] text-[var(--color-accent-foreground)] border border-black/10 dark:border-0 shadow-[inset_0px_1px_--theme(--color-white/.2)] [[data-flux-button-group]_&amp;]:border-e-0 [:is([data-flux-button-group]&gt;&amp;:last-child,_[data-flux-button-group]_:last-child&gt;&amp;)]:border-e-[1px] dark:[:is([data-flux-button-group]&gt;&amp;:last-child,_[data-flux-button-group]_:last-child&gt;&amp;)]:border-e-0 dark:[:is([data-flux-button-group]&gt;&amp;:last-child,_[data-flux-button-group]_:last-child&gt;&amp;)]:border-s-[1px] [:is([data-flux-button-group]&gt;&amp;:not(:first-child),_[data-flux-button-group]_:not(:first-child)&gt;&amp;)]:border-s-[color-mix(in_srgb,var(--color-accent-foreground),transparent_85%)] *:transition-opacity [&amp;[disabled]&gt;:not([data-flux-loading-indicator])]:opacity-0 [&amp;[disabled]&gt;[data-flux-loading-indicator]]:opacity-100 [&amp;[disabled]]:pointer-events-none  w-full" data-flux-button="data-flux-button" data-flux-group-target="data-flux-group-target">
        <div class="absolute inset-0 flex items-center justify-center opacity-0" data-flux-loading-indicator>
                <svg class="shrink-0 [:where(&amp;)]:size-4 animate-spin" data-flux-icon xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" aria-hidden="true" data-slot="icon">
    <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
    <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
</svg>
                    </div>
        
        
                    
            
            <span><?php ob_start(); ?><?php echo e(__('Save')); ?><?php echo trim(ob_get_clean()); ?></span>
    </button>
<?php echo ltrim(ob_get_clean()); ?>
                </div>

                <?php if (isset($component)) {
                    $__componentOriginala665a74688c74e9ee80d4fedd2b98434 = $component;
                } ?>
<?php if (isset($attributes)) {
                    $__attributesOriginala665a74688c74e9ee80d4fedd2b98434 = $attributes;
                } ?>
<?php $component = AnonymousComponent::resolve(['view' => 'components.action-message', 'data' => ['class' => 'me-3', 'on' => 'profile-updated']] + (isset($attributes) && $attributes instanceof ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('action-message'); ?>
<?php if ($component->shouldRender()) { ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof ComponentAttributeBag) { ?>
<?php $attributes = $attributes->except(AnonymousComponent::ignoredParameterNames()); ?>
<?php } ?>
<?php $component->withAttributes(['class' => 'me-3', 'on' => 'profile-updated']); ?>
<?php SupportCompiledWireKeys::processComponentKey($component); ?>

                    <?php echo e(__('Saved.')); ?>

                 <?php echo $__env->renderComponent(); ?>
<?php } ?>
<?php if (isset($__attributesOriginala665a74688c74e9ee80d4fedd2b98434)) { ?>
<?php $attributes = $__attributesOriginala665a74688c74e9ee80d4fedd2b98434; ?>
<?php unset($__attributesOriginala665a74688c74e9ee80d4fedd2b98434); ?>
<?php } ?>
<?php if (isset($__componentOriginala665a74688c74e9ee80d4fedd2b98434)) { ?>
<?php $component = $__componentOriginala665a74688c74e9ee80d4fedd2b98434; ?>
<?php unset($__componentOriginala665a74688c74e9ee80d4fedd2b98434); ?>
<?php } ?>
            </div>
        </form>

        <?php
$__split = function ($name, $params = []) {
    return [$name, $params];
};
        [$__name, $__params] = $__split('settings.delete-user-form', []);

        $__keyOuter = $__key ?? null;

        $__key = null;
        $__componentSlots = [];

        $__key ??= SupportCompiledWireKeys::generateKey('lw-1035520926-0', $__key);

        $__html = app('livewire')->mount($__name, $__params, $__key, $__componentSlots);

        echo $__html;

        unset($__html);
        unset($__key);
        $__key = $__keyOuter;
        unset($__keyOuter);
        unset($__name);
        unset($__params);
        unset($__componentSlots);
        unset($__split);
        ?>
     <?php echo $__env->renderComponent(); ?>
<?php } ?>
<?php if (isset($__attributesOriginal951a5936e8413b65cd052beecc1fba57)) { ?>
<?php $attributes = $__attributesOriginal951a5936e8413b65cd052beecc1fba57; ?>
<?php unset($__attributesOriginal951a5936e8413b65cd052beecc1fba57); ?>
<?php } ?>
<?php if (isset($__componentOriginal951a5936e8413b65cd052beecc1fba57)) { ?>
<?php $component = $__componentOriginal951a5936e8413b65cd052beecc1fba57; ?>
<?php unset($__componentOriginal951a5936e8413b65cd052beecc1fba57); ?>
<?php } ?>
</section><?php /**PATH /var/www/html/mediction/ravedental.mediction.id/resources/views/livewire/settings/profile.blade.php ENDPATH**/ ?>