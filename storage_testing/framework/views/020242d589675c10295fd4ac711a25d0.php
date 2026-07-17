<?php

use Illuminate\View\ComponentAttributeBag;
use Illuminate\View\ComponentSlot;
use Livewire\Blaze\Runtime\BlazeAttributeBag;
use Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys;

if (! function_exists('_020242d589675c10295fd4ac711a25d0')) {
    function _020242d589675c10295fd4ac711a25d0($__blaze, $__data = [], $__slots = [], $__bound = [], $__keys = [], $__this = null)
    {
        $__env = $__blaze->env;
        $__slots['slot'] ??= new ComponentSlot('');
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


<?php
        $__defaults = [
            'value' => null,
        ];
        $value ??= $attributes['value'] ?? $__defaults['value'];
        unset($attributes['value']);
        unset($__defaults);
        ?>

<option
    <?php echo e($attributes); ?>

    <?php if (isset($value)) { ?> value="<?php echo e($value); ?>" <?php } ?>
    <?php if (isset($value)) { ?> <?php SupportCompiledWireKeys::$currentLoop['key'] = ''.e($value).''; ?>wire:key="<?php echo e($value); ?>" <?php } ?>
><?php echo e($slot); ?></option><?php
        echo ltrim(ob_get_clean());
    }
} ?><?php /**PATH /var/www/html/mediction/ravedental.mediction.id/vendor/livewire/flux/stubs/resources/views/flux/select/option/variants/default.blade.php ENDPATH**/ ?>