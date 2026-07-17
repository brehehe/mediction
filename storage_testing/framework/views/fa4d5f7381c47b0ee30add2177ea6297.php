<?php

use Illuminate\View\ComponentAttributeBag;
use Illuminate\View\ComponentSlot;
use Livewire\Blaze\Memoizer\Memo;
use Livewire\Blaze\Runtime\BlazeAttributeBag;

if (! function_exists('_fa4d5f7381c47b0ee30add2177ea6297')) {
    function _fa4d5f7381c47b0ee30add2177ea6297($__blaze, $__data = [], $__slots = [], $__bound = [], $__keys = [], $__this = null)
    {
        $__env = $__blaze->env;

        if (($__data['attributes'] ?? null) instanceof ComponentAttributeBag) {
            $__data = $__data + $__data['attributes']->all();
            unset($__data['attributes']);
        }
        extract($__slots, EXTR_SKIP);
        unset($__slots);
        extract($__data, EXTR_SKIP);
        $attributes = BlazeAttributeBag::make($__data, $__bound, $__keys);
        unset($__data, $__bound, $__keys);
        ob_start();
        ?>


<?php $iconVariant ??= $attributes->pluck('icon:variant'); ?>
<?php $iconTrailing ??= $attributes->pluck('icon:trailing'); ?>

<?php
        $__defaults = [
            'iconVariant' => 'micro',
            'iconTrailing' => null,
            'initials' => null,
            'chevron' => true,
            'circle' => null,
            'avatar' => null,
            'name' => null,
        ];
        $iconVariant ??= $attributes['icon-variant'] ?? $attributes['iconVariant'] ?? $__defaults['iconVariant'];
        unset($attributes['iconVariant'], $attributes['icon-variant']);
        $iconTrailing ??= $attributes['icon-trailing'] ?? $attributes['iconTrailing'] ?? $__defaults['iconTrailing'];
        unset($attributes['iconTrailing'], $attributes['icon-trailing']);
        $initials ??= $attributes['initials'] ?? $__defaults['initials'];
        unset($attributes['initials']);
        $chevron ??= $attributes['chevron'] ?? $__defaults['chevron'];
        unset($attributes['chevron']);
        $circle ??= $attributes['circle'] ?? $__defaults['circle'];
        unset($attributes['circle']);
        $avatar ??= $attributes['avatar'] ?? $__defaults['avatar'];
        unset($attributes['avatar']);
        $name ??= $attributes['name'] ?? $__defaults['name'];
        unset($attributes['name']);
        unset($__defaults);
        ?>

<?php
        $iconTrailing = $iconTrailing ?? ($chevron ? 'chevron-down' : null);

        // When using the outline icon variant, we need to size it down to match the default icon sizes...
        $iconClasses = Flux::classes('text-zinc-400 dark:text-white/80 group-hover:text-zinc-800 dark:group-hover:text-white')
            ->add($iconVariant === 'outline' ? 'size-4' : '');

        $classes = Flux::classes()
            ->add('group flex items-center')
            ->add('rounded-lg has-data-[circle=true]:rounded-full')
            ->add('[ui-dropdown>&]:w-full') // Without this, the "name" won't get truncated in a sidebar dropdown...
            ->add('p-1 hover:bg-zinc-800/5 dark:hover:bg-white/10');
        ?>

<button type="button" <?php echo e($attributes->class($classes)); ?> data-flux-sidebar-profile>
    <div class="shrink-0">
        <?php if ($avatar instanceof ComponentSlot) { ?>
            <?php echo e($avatar); ?>

        <?php } else { ?>
            <?php $avatarAttributes = Flux::attributesAfter('avatar:', $attributes, ['src' => $avatar, 'size' => 'sm', 'circle' => $circle, 'name' => $name, 'initials' => $initials]); ?>
            <?php $blaze_memoized_key = Memo::key('flux::avatar', ['attributes' => $avatarAttributes]); ?><?php if ($blaze_memoized_key !== null && Memo::has($blaze_memoized_key)) { ?><?php echo Memo::get($blaze_memoized_key); ?><?php } else { ?><?php ob_start(); ?><?php $__blaze->ensureRequired('/var/www/html/mediction/ravedental.mediction.id/vendor/livewire/flux/src/../stubs/resources/views/flux/avatar/index.blade.php', $__blaze->compiledPath.'/c6ca1f25a196da3285f95c4c95488808.php'); ?>
<?php $__blaze->pushData(['attributes' => $avatarAttributes]); ?>
<?php _c6ca1f25a196da3285f95c4c95488808($__blaze, ['attributes' => $avatarAttributes], [], ['attributes'], [], $__this ?? (isset($this) ? $this : null)); ?>
<?php $__blaze->popData(); ?><?php $blaze_memoized_html = ob_get_clean(); ?><?php if ($blaze_memoized_key !== null) {
                Memo::put($blaze_memoized_key, $blaze_memoized_html);
            } ?><?php echo $blaze_memoized_html; ?><?php } ?>
        <?php } ?>
    </div>

    <?php if ($name) { ?>
        <span class="in-data-flux-sidebar-collapsed-desktop:hidden mx-2 text-sm text-zinc-500 dark:text-white/80 group-hover:text-zinc-800 dark:group-hover:text-white font-medium truncate">
            <?php echo e($name); ?>

        </span>
    <?php } ?>

    <?php if (is_string($iconTrailing) && $iconTrailing !== '') { ?>
        <div class="in-data-flux-sidebar-collapsed-desktop:hidden shrink-0 ms-auto size-8 flex justify-center items-center">
            <?php $blaze_memoized_key = Memo::key('flux::icon', ['icon' => $iconTrailing, 'variant' => $iconVariant, 'class' => $iconClasses]); ?><?php if ($blaze_memoized_key !== null && Memo::has($blaze_memoized_key)) { ?><?php echo Memo::get($blaze_memoized_key); ?><?php } else { ?><?php ob_start(); ?><?php $__blaze->ensureRequired('/var/www/html/mediction/ravedental.mediction.id/vendor/livewire/flux/src/../stubs/resources/views/flux/icon/index.blade.php', $__blaze->compiledPath.'/e2082cfbfe2a1acc92e9b6dfd7865b0a.php'); ?>
<?php $__blaze->pushData(['icon' => $iconTrailing, 'variant' => $iconVariant, 'class' => $iconClasses]); ?>
<?php _e2082cfbfe2a1acc92e9b6dfd7865b0a($__blaze, ['icon' => $iconTrailing, 'variant' => $iconVariant, 'class' => $iconClasses], [], ['icon', 'variant', 'class'], [], $__this ?? (isset($this) ? $this : null)); ?>
<?php $__blaze->popData(); ?><?php $blaze_memoized_html = ob_get_clean(); ?><?php if ($blaze_memoized_key !== null) {
                Memo::put($blaze_memoized_key, $blaze_memoized_html);
            } ?><?php echo $blaze_memoized_html; ?><?php } ?>
        </div>
    <?php } elseif ($iconTrailing) { ?>
        <?php echo e($iconTrailing); ?>

    <?php } ?>
</button>
<?php
echo ltrim(ob_get_clean());
}
} ?><?php /**PATH /var/www/html/mediction/ravedental.mediction.id/vendor/livewire/flux/stubs/resources/views/flux/sidebar/profile.blade.php ENDPATH**/ ?>