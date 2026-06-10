<?php

use Illuminate\View\ComponentAttributeBag;
use Illuminate\View\ComponentSlot;
use Livewire\Blaze\Runtime\BlazeAttributeBag;

if (! function_exists('_d203fad86a0d9021d6bf0403981b558b')) {
    function _d203fad86a0d9021d6bf0403981b558b($__blaze, $__data = [], $__slots = [], $__bound = [], $__keys = [], $__this = null)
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

<?php if (isset($label) || isset($description)) { ?>
    <?php

                $fieldAttributes = Flux::attributesAfter('field:', $attributes, []);
    $labelAttributes = Flux::attributesAfter('label:', $attributes, ['badge' => $badge]);
    $descriptionAttributes = Flux::attributesAfter('description:', $attributes, []);
    $errorAttributes = Flux::attributesAfter('error:', $attributes, ['name' => $name]);
    ?>
    <?php $__blaze->ensureRequired('/var/www/html/mediction/otto.mediction.id/vendor/livewire/flux/src/../stubs/resources/views/flux/field.blade.php', $__blaze->compiledPath.'/5ead361e273121a562847a2f96cbc3de.php'); ?>
<?php if (isset($__slots5ead361e273121a562847a2f96cbc3de)) {
        $__slotsStack5ead361e273121a562847a2f96cbc3de[] = $__slots5ead361e273121a562847a2f96cbc3de;
    } ?>
<?php if (isset($__attrs5ead361e273121a562847a2f96cbc3de)) {
        $__attrsStack5ead361e273121a562847a2f96cbc3de[] = $__attrs5ead361e273121a562847a2f96cbc3de;
    } ?>
<?php $__attrs5ead361e273121a562847a2f96cbc3de = ['attributes' => $fieldAttributes]; ?>
<?php $__slots5ead361e273121a562847a2f96cbc3de = []; ?>
<?php $__blaze->pushData($__attrs5ead361e273121a562847a2f96cbc3de); ?>
<?php ob_start(); ?>
        <?php if (isset($label)) { ?>
            <?php $__blaze->ensureRequired('/var/www/html/mediction/otto.mediction.id/vendor/livewire/flux/src/../stubs/resources/views/flux/label.blade.php', $__blaze->compiledPath.'/c912fd95b81007720290f07c919c7e46.php'); ?>
<?php if (isset($__slotsc912fd95b81007720290f07c919c7e46)) {
                $__slotsStackc912fd95b81007720290f07c919c7e46[] = $__slotsc912fd95b81007720290f07c919c7e46;
            } ?>
<?php if (isset($__attrsc912fd95b81007720290f07c919c7e46)) {
                $__attrsStackc912fd95b81007720290f07c919c7e46[] = $__attrsc912fd95b81007720290f07c919c7e46;
            } ?>
<?php $__attrsc912fd95b81007720290f07c919c7e46 = ['attributes' => $labelAttributes]; ?>
<?php $__slotsc912fd95b81007720290f07c919c7e46 = []; ?>
<?php $__blaze->pushData($__attrsc912fd95b81007720290f07c919c7e46); ?>
<?php ob_start(); ?><?php echo e($label); ?><?php $__slotsc912fd95b81007720290f07c919c7e46['slot'] = new ComponentSlot(trim(ob_get_clean()), []); ?>
<?php $__blaze->pushSlots($__slotsc912fd95b81007720290f07c919c7e46); ?>
<?php _c912fd95b81007720290f07c919c7e46($__blaze, $__attrsc912fd95b81007720290f07c919c7e46, $__slotsc912fd95b81007720290f07c919c7e46, ['attributes'], [], $__this ?? (isset($this) ? $this : null)); ?>
<?php if (! empty($__slotsStackc912fd95b81007720290f07c919c7e46)) {
                $__slotsc912fd95b81007720290f07c919c7e46 = array_pop($__slotsStackc912fd95b81007720290f07c919c7e46);
            } ?>
<?php if (! empty($__attrsStackc912fd95b81007720290f07c919c7e46)) {
                $__attrsc912fd95b81007720290f07c919c7e46 = array_pop($__attrsStackc912fd95b81007720290f07c919c7e46);
            } ?>
<?php $__blaze->popData(); ?>
        <?php } ?>

        <?php if (isset($description)) { ?>
            <?php $__blaze->ensureRequired('/var/www/html/mediction/otto.mediction.id/vendor/livewire/flux/src/../stubs/resources/views/flux/description.blade.php', $__blaze->compiledPath.'/f6d9267c5470ad3aeb965ad2ad672d25.php'); ?>
<?php if (isset($__slotsf6d9267c5470ad3aeb965ad2ad672d25)) {
                $__slotsStackf6d9267c5470ad3aeb965ad2ad672d25[] = $__slotsf6d9267c5470ad3aeb965ad2ad672d25;
            } ?>
<?php if (isset($__attrsf6d9267c5470ad3aeb965ad2ad672d25)) {
                $__attrsStackf6d9267c5470ad3aeb965ad2ad672d25[] = $__attrsf6d9267c5470ad3aeb965ad2ad672d25;
            } ?>
<?php $__attrsf6d9267c5470ad3aeb965ad2ad672d25 = ['attributes' => $descriptionAttributes]; ?>
<?php $__slotsf6d9267c5470ad3aeb965ad2ad672d25 = []; ?>
<?php $__blaze->pushData($__attrsf6d9267c5470ad3aeb965ad2ad672d25); ?>
<?php ob_start(); ?><?php echo e($description); ?><?php $__slotsf6d9267c5470ad3aeb965ad2ad672d25['slot'] = new ComponentSlot(trim(ob_get_clean()), []); ?>
<?php $__blaze->pushSlots($__slotsf6d9267c5470ad3aeb965ad2ad672d25); ?>
<?php _f6d9267c5470ad3aeb965ad2ad672d25($__blaze, $__attrsf6d9267c5470ad3aeb965ad2ad672d25, $__slotsf6d9267c5470ad3aeb965ad2ad672d25, ['attributes'], [], $__this ?? (isset($this) ? $this : null)); ?>
<?php if (! empty($__slotsStackf6d9267c5470ad3aeb965ad2ad672d25)) {
                $__slotsf6d9267c5470ad3aeb965ad2ad672d25 = array_pop($__slotsStackf6d9267c5470ad3aeb965ad2ad672d25);
            } ?>
<?php if (! empty($__attrsStackf6d9267c5470ad3aeb965ad2ad672d25)) {
                $__attrsf6d9267c5470ad3aeb965ad2ad672d25 = array_pop($__attrsStackf6d9267c5470ad3aeb965ad2ad672d25);
            } ?>
<?php $__blaze->popData(); ?>
        <?php } ?>

        <?php echo e($slot); ?>


        
        <?php $__getScope = fn ($scope = []) => $scope; ?><?php if (isset($scope)) {
            $__scope = $scope;
        } ?><?php $scope = $__getScope(scope: ['attributes' => $errorAttributes->getAttributes()]); ?>
        <?php $__blaze->ensureRequired('/var/www/html/mediction/otto.mediction.id/vendor/livewire/flux/src/../stubs/resources/views/flux/error.blade.php', $__blaze->compiledPath.'/a111306aa08e63201892eeafe3f3a083.php'); ?>
<?php $__blaze->pushData(['attributes' => new ComponentAttributeBag($scope['attributes'])]); ?>
<?php _a111306aa08e63201892eeafe3f3a083($__blaze, ['attributes' => new ComponentAttributeBag($scope['attributes'])], [], ['attributes'], [], $__this ?? (isset($this) ? $this : null)); ?>
<?php $__blaze->popData(); ?>
        <?php if (isset($__scope)) {
            $scope = $__scope;
            unset($__scope);
        } ?>

        <?php if (isset($descriptionTrailing)) { ?>
            <?php $__blaze->ensureRequired('/var/www/html/mediction/otto.mediction.id/vendor/livewire/flux/src/../stubs/resources/views/flux/description.blade.php', $__blaze->compiledPath.'/f6d9267c5470ad3aeb965ad2ad672d25.php'); ?>
<?php if (isset($__slotsf6d9267c5470ad3aeb965ad2ad672d25)) {
                $__slotsStackf6d9267c5470ad3aeb965ad2ad672d25[] = $__slotsf6d9267c5470ad3aeb965ad2ad672d25;
            } ?>
<?php if (isset($__attrsf6d9267c5470ad3aeb965ad2ad672d25)) {
                $__attrsStackf6d9267c5470ad3aeb965ad2ad672d25[] = $__attrsf6d9267c5470ad3aeb965ad2ad672d25;
            } ?>
<?php $__attrsf6d9267c5470ad3aeb965ad2ad672d25 = ['attributes' => $descriptionAttributes]; ?>
<?php $__slotsf6d9267c5470ad3aeb965ad2ad672d25 = []; ?>
<?php $__blaze->pushData($__attrsf6d9267c5470ad3aeb965ad2ad672d25); ?>
<?php ob_start(); ?><?php echo e($descriptionTrailing); ?><?php $__slotsf6d9267c5470ad3aeb965ad2ad672d25['slot'] = new ComponentSlot(trim(ob_get_clean()), []); ?>
<?php $__blaze->pushSlots($__slotsf6d9267c5470ad3aeb965ad2ad672d25); ?>
<?php _f6d9267c5470ad3aeb965ad2ad672d25($__blaze, $__attrsf6d9267c5470ad3aeb965ad2ad672d25, $__slotsf6d9267c5470ad3aeb965ad2ad672d25, ['attributes'], [], $__this ?? (isset($this) ? $this : null)); ?>
<?php if (! empty($__slotsStackf6d9267c5470ad3aeb965ad2ad672d25)) {
                $__slotsf6d9267c5470ad3aeb965ad2ad672d25 = array_pop($__slotsStackf6d9267c5470ad3aeb965ad2ad672d25);
            } ?>
<?php if (! empty($__attrsStackf6d9267c5470ad3aeb965ad2ad672d25)) {
                $__attrsf6d9267c5470ad3aeb965ad2ad672d25 = array_pop($__attrsStackf6d9267c5470ad3aeb965ad2ad672d25);
            } ?>
<?php $__blaze->popData(); ?>
        <?php } ?>
    <?php $__slots5ead361e273121a562847a2f96cbc3de['slot'] = new ComponentSlot(trim(ob_get_clean()), []); ?>
<?php $__blaze->pushSlots($__slots5ead361e273121a562847a2f96cbc3de); ?>
<?php _5ead361e273121a562847a2f96cbc3de($__blaze, $__attrs5ead361e273121a562847a2f96cbc3de, $__slots5ead361e273121a562847a2f96cbc3de, ['attributes'], [], $__this ?? (isset($this) ? $this : null)); ?>
<?php if (! empty($__slotsStack5ead361e273121a562847a2f96cbc3de)) {
        $__slots5ead361e273121a562847a2f96cbc3de = array_pop($__slotsStack5ead361e273121a562847a2f96cbc3de);
    } ?>
<?php if (! empty($__attrsStack5ead361e273121a562847a2f96cbc3de)) {
        $__attrs5ead361e273121a562847a2f96cbc3de = array_pop($__attrsStack5ead361e273121a562847a2f96cbc3de);
    } ?>
<?php $__blaze->popData(); ?>
<?php } else { ?>
    <?php echo e($slot); ?>

<?php } ?>
<?php
        echo ltrim(ob_get_clean());
}
} ?><?php /**PATH /var/www/html/mediction/otto.mediction.id/vendor/livewire/flux/src/../stubs/resources/views/flux/with-field.blade.php ENDPATH**/ ?>