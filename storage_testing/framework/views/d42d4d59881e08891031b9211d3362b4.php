<?php

use Illuminate\View\ComponentAttributeBag;
use Illuminate\View\ComponentSlot;
use Livewire\Blaze\Runtime\BlazeAttributeBag;

if (! function_exists('_d42d4d59881e08891031b9211d3362b4')) {
    function _d42d4d59881e08891031b9211d3362b4($__blaze, $__data = [], $__slots = [], $__bound = [], $__keys = [], $__this = null)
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
        extract(Flux::forwardedAttributes($attributes, [
            'name',
            'descriptionTrailing',
            'description',
            'label',
            'badge',
        ]));
        ?>

<?php $descriptionTrailing = $descriptionTrailing ??= $attributes->pluck('description:trailing'); ?>

<?php
        $__defaults = [
            'name' => $attributes->whereStartsWith('wire:model')->first(),
            'descriptionTrailing' => null,
            'description' => null,
            'label' => null,
            'badge' => null,
        ];
        $name ??= $attributes['name'] ?? $__defaults['name'];
        unset($attributes['name']);
        $descriptionTrailing ??= $attributes['description-trailing'] ?? $attributes['descriptionTrailing'] ?? $__defaults['descriptionTrailing'];
        unset($attributes['descriptionTrailing'], $attributes['description-trailing']);
        $description ??= $attributes['description'] ?? $__defaults['description'];
        unset($attributes['description']);
        $label ??= $attributes['label'] ?? $__defaults['label'];
        unset($attributes['label']);
        $badge ??= $attributes['badge'] ?? $__defaults['badge'];
        unset($attributes['badge']);
        unset($__defaults);
        ?>

<?php if (isset($label) || isset($description) || isset($descriptionTrailing)) { ?>
    <?php

                $fieldAttributes = Flux::attributesAfter('field:', $attributes, []);
    $labelAttributes = Flux::attributesAfter('label:', $attributes, ['badge' => $badge]);
    $descriptionAttributes = Flux::attributesAfter('description:', $attributes, []);
    $errorAttributes = Flux::attributesAfter('error:', $attributes, ['name' => $name]);
    ?>
    <?php $__blaze->ensureRequired('/var/www/html/mediction/ravedental.mediction.id/vendor/livewire/flux/src/../stubs/resources/views/flux/field.blade.php', $__blaze->compiledPath.'/8d28e33eb83e8de95c3155bbe548e479.php'); ?>
<?php if (isset($__slots8d28e33eb83e8de95c3155bbe548e479)) {
        $__slotsStack8d28e33eb83e8de95c3155bbe548e479[] = $__slots8d28e33eb83e8de95c3155bbe548e479;
    } ?>
<?php if (isset($__attrs8d28e33eb83e8de95c3155bbe548e479)) {
        $__attrsStack8d28e33eb83e8de95c3155bbe548e479[] = $__attrs8d28e33eb83e8de95c3155bbe548e479;
    } ?>
<?php $__attrs8d28e33eb83e8de95c3155bbe548e479 = ['attributes' => $fieldAttributes]; ?>
<?php $__slots8d28e33eb83e8de95c3155bbe548e479 = []; ?>
<?php $__blaze->pushData($__attrs8d28e33eb83e8de95c3155bbe548e479); ?>
<?php ob_start(); ?>
        <?php if (isset($label)) { ?>
            <?php $__blaze->ensureRequired('/var/www/html/mediction/ravedental.mediction.id/vendor/livewire/flux/src/../stubs/resources/views/flux/label.blade.php', $__blaze->compiledPath.'/083fc2d9d90d9ddf986efd339ecffd36.php'); ?>
<?php if (isset($__slots083fc2d9d90d9ddf986efd339ecffd36)) {
                $__slotsStack083fc2d9d90d9ddf986efd339ecffd36[] = $__slots083fc2d9d90d9ddf986efd339ecffd36;
            } ?>
<?php if (isset($__attrs083fc2d9d90d9ddf986efd339ecffd36)) {
                $__attrsStack083fc2d9d90d9ddf986efd339ecffd36[] = $__attrs083fc2d9d90d9ddf986efd339ecffd36;
            } ?>
<?php $__attrs083fc2d9d90d9ddf986efd339ecffd36 = ['attributes' => $labelAttributes]; ?>
<?php $__slots083fc2d9d90d9ddf986efd339ecffd36 = []; ?>
<?php $__blaze->pushData($__attrs083fc2d9d90d9ddf986efd339ecffd36); ?>
<?php ob_start(); ?><?php echo e($label); ?><?php $__slots083fc2d9d90d9ddf986efd339ecffd36['slot'] = new ComponentSlot(trim(ob_get_clean()), []); ?>
<?php $__blaze->pushSlots($__slots083fc2d9d90d9ddf986efd339ecffd36); ?>
<?php _083fc2d9d90d9ddf986efd339ecffd36($__blaze, $__attrs083fc2d9d90d9ddf986efd339ecffd36, $__slots083fc2d9d90d9ddf986efd339ecffd36, ['attributes'], [], $__this ?? (isset($this) ? $this : null)); ?>
<?php if (! empty($__slotsStack083fc2d9d90d9ddf986efd339ecffd36)) {
                $__slots083fc2d9d90d9ddf986efd339ecffd36 = array_pop($__slotsStack083fc2d9d90d9ddf986efd339ecffd36);
            } ?>
<?php if (! empty($__attrsStack083fc2d9d90d9ddf986efd339ecffd36)) {
                $__attrs083fc2d9d90d9ddf986efd339ecffd36 = array_pop($__attrsStack083fc2d9d90d9ddf986efd339ecffd36);
            } ?>
<?php $__blaze->popData(); ?>
        <?php } ?>

        <?php if (isset($description)) { ?>
            <?php $__blaze->ensureRequired('/var/www/html/mediction/ravedental.mediction.id/vendor/livewire/flux/src/../stubs/resources/views/flux/description.blade.php', $__blaze->compiledPath.'/db8f0b570dae89d6ba6df6d180b47f20.php'); ?>
<?php if (isset($__slotsdb8f0b570dae89d6ba6df6d180b47f20)) {
                $__slotsStackdb8f0b570dae89d6ba6df6d180b47f20[] = $__slotsdb8f0b570dae89d6ba6df6d180b47f20;
            } ?>
<?php if (isset($__attrsdb8f0b570dae89d6ba6df6d180b47f20)) {
                $__attrsStackdb8f0b570dae89d6ba6df6d180b47f20[] = $__attrsdb8f0b570dae89d6ba6df6d180b47f20;
            } ?>
<?php $__attrsdb8f0b570dae89d6ba6df6d180b47f20 = ['attributes' => $descriptionAttributes]; ?>
<?php $__slotsdb8f0b570dae89d6ba6df6d180b47f20 = []; ?>
<?php $__blaze->pushData($__attrsdb8f0b570dae89d6ba6df6d180b47f20); ?>
<?php ob_start(); ?><?php echo e($description); ?><?php $__slotsdb8f0b570dae89d6ba6df6d180b47f20['slot'] = new ComponentSlot(trim(ob_get_clean()), []); ?>
<?php $__blaze->pushSlots($__slotsdb8f0b570dae89d6ba6df6d180b47f20); ?>
<?php _db8f0b570dae89d6ba6df6d180b47f20($__blaze, $__attrsdb8f0b570dae89d6ba6df6d180b47f20, $__slotsdb8f0b570dae89d6ba6df6d180b47f20, ['attributes'], [], $__this ?? (isset($this) ? $this : null)); ?>
<?php if (! empty($__slotsStackdb8f0b570dae89d6ba6df6d180b47f20)) {
                $__slotsdb8f0b570dae89d6ba6df6d180b47f20 = array_pop($__slotsStackdb8f0b570dae89d6ba6df6d180b47f20);
            } ?>
<?php if (! empty($__attrsStackdb8f0b570dae89d6ba6df6d180b47f20)) {
                $__attrsdb8f0b570dae89d6ba6df6d180b47f20 = array_pop($__attrsStackdb8f0b570dae89d6ba6df6d180b47f20);
            } ?>
<?php $__blaze->popData(); ?>
        <?php } ?>

        <?php echo e($slot); ?>


        
        <?php $__getScope = fn ($scope = []) => $scope; ?><?php if (isset($scope)) {
            $__scope = $scope;
        } ?><?php $scope = $__getScope(scope: ['attributes' => $errorAttributes->getAttributes()]); ?>
        <?php $__blaze->ensureRequired('/var/www/html/mediction/ravedental.mediction.id/vendor/livewire/flux/src/../stubs/resources/views/flux/error.blade.php', $__blaze->compiledPath.'/d8eff1b358dbd11488a8eb5bc599e265.php'); ?>
<?php $__blaze->pushData(['attributes' => new ComponentAttributeBag($scope['attributes'])]); ?>
<?php _d8eff1b358dbd11488a8eb5bc599e265($__blaze, ['attributes' => new ComponentAttributeBag($scope['attributes'])], [], ['attributes'], [], $__this ?? (isset($this) ? $this : null)); ?>
<?php $__blaze->popData(); ?>
        <?php if (isset($__scope)) {
            $scope = $__scope;
            unset($__scope);
        } ?>

        <?php if (isset($descriptionTrailing)) { ?>
            <?php $__blaze->ensureRequired('/var/www/html/mediction/ravedental.mediction.id/vendor/livewire/flux/src/../stubs/resources/views/flux/description.blade.php', $__blaze->compiledPath.'/db8f0b570dae89d6ba6df6d180b47f20.php'); ?>
<?php if (isset($__slotsdb8f0b570dae89d6ba6df6d180b47f20)) {
                $__slotsStackdb8f0b570dae89d6ba6df6d180b47f20[] = $__slotsdb8f0b570dae89d6ba6df6d180b47f20;
            } ?>
<?php if (isset($__attrsdb8f0b570dae89d6ba6df6d180b47f20)) {
                $__attrsStackdb8f0b570dae89d6ba6df6d180b47f20[] = $__attrsdb8f0b570dae89d6ba6df6d180b47f20;
            } ?>
<?php $__attrsdb8f0b570dae89d6ba6df6d180b47f20 = ['attributes' => $descriptionAttributes]; ?>
<?php $__slotsdb8f0b570dae89d6ba6df6d180b47f20 = []; ?>
<?php $__blaze->pushData($__attrsdb8f0b570dae89d6ba6df6d180b47f20); ?>
<?php ob_start(); ?><?php echo e($descriptionTrailing); ?><?php $__slotsdb8f0b570dae89d6ba6df6d180b47f20['slot'] = new ComponentSlot(trim(ob_get_clean()), []); ?>
<?php $__blaze->pushSlots($__slotsdb8f0b570dae89d6ba6df6d180b47f20); ?>
<?php _db8f0b570dae89d6ba6df6d180b47f20($__blaze, $__attrsdb8f0b570dae89d6ba6df6d180b47f20, $__slotsdb8f0b570dae89d6ba6df6d180b47f20, ['attributes'], [], $__this ?? (isset($this) ? $this : null)); ?>
<?php if (! empty($__slotsStackdb8f0b570dae89d6ba6df6d180b47f20)) {
                $__slotsdb8f0b570dae89d6ba6df6d180b47f20 = array_pop($__slotsStackdb8f0b570dae89d6ba6df6d180b47f20);
            } ?>
<?php if (! empty($__attrsStackdb8f0b570dae89d6ba6df6d180b47f20)) {
                $__attrsdb8f0b570dae89d6ba6df6d180b47f20 = array_pop($__attrsStackdb8f0b570dae89d6ba6df6d180b47f20);
            } ?>
<?php $__blaze->popData(); ?>
        <?php } ?>
    <?php $__slots8d28e33eb83e8de95c3155bbe548e479['slot'] = new ComponentSlot(trim(ob_get_clean()), []); ?>
<?php $__blaze->pushSlots($__slots8d28e33eb83e8de95c3155bbe548e479); ?>
<?php _8d28e33eb83e8de95c3155bbe548e479($__blaze, $__attrs8d28e33eb83e8de95c3155bbe548e479, $__slots8d28e33eb83e8de95c3155bbe548e479, ['attributes'], [], $__this ?? (isset($this) ? $this : null)); ?>
<?php if (! empty($__slotsStack8d28e33eb83e8de95c3155bbe548e479)) {
        $__slots8d28e33eb83e8de95c3155bbe548e479 = array_pop($__slotsStack8d28e33eb83e8de95c3155bbe548e479);
    } ?>
<?php if (! empty($__attrsStack8d28e33eb83e8de95c3155bbe548e479)) {
        $__attrs8d28e33eb83e8de95c3155bbe548e479 = array_pop($__attrsStack8d28e33eb83e8de95c3155bbe548e479);
    } ?>
<?php $__blaze->popData(); ?>
<?php } else { ?>
    <?php echo e($slot); ?>

<?php } ?>
<?php
        echo ltrim(ob_get_clean());
}
} ?><?php /**PATH /var/www/html/mediction/ravedental.mediction.id/vendor/livewire/flux/src/../stubs/resources/views/flux/with-field.blade.php ENDPATH**/ ?>