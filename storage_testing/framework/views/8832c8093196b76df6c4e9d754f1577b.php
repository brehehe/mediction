<?php

use Illuminate\Support\Arr;
use Illuminate\Support\Js;
use Illuminate\View\AnonymousComponent;
use Illuminate\View\ComponentAttributeBag;
use Illuminate\View\DynamicComponent;
use Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys;
use Livewire\Mechanisms\ExtendBlade\ExtendBlade;

$personalize = $classes();
?>

<div x-data="tallstackui_table(<?php echo $entangle; ?>, <?php echo Js::from($ids())->toHtml() ?>, <?php echo Js::from($selectable)->toHtml() ?>)" <?php if ($persistent) { ?> x-ref="persist" <?php } ?>>
    <?php if (ExtendBlade::isRenderingLivewireComponent()) { ?><!--[if BLOCK]><![endif]--><?php } ?><?php if (is_string($header)) { ?>
        <p class="<?php echo e($personalize['slots.header']); ?>"><?php echo e($header); ?></p>
    <?php } else { ?>
        <?php echo e($header); ?>

    <?php } ?><?php if (ExtendBlade::isRenderingLivewireComponent()) { ?><!--[if ENDBLOCK]><![endif]--><?php } ?>
    <?php if (ExtendBlade::isRenderingLivewireComponent()) { ?><!--[if BLOCK]><![endif]--><?php } ?><?php if (count((array) $rows) > 0 && $livewire && ! is_null($filter)) { ?>
        <div class="<?php echo Arr::toCssClasses([
            $personalize['filter.wrapper'],
            'justify-between' => isset($filter['quantity']) && isset($filter['search']),
            'justify-start' => isset($filter['quantity']) && ! isset($filter['search']),
            'justify-end' => ! isset($filter['quantity']) && isset($filter['search']),
        ]); ?>">
            <?php if (ExtendBlade::isRenderingLivewireComponent()) { ?><!--[if BLOCK]><![endif]--><?php } ?><?php if (isset($filter['quantity'])) { ?>
                <div class="<?php echo e($personalize['filter.quantity']); ?>">
                    <?php if (isset($component)) {
                        $__componentOriginal511d4862ff04963c3c16115c05a86a9d = $component;
                    } ?>
<?php if (isset($attributes)) {
                        $__attributesOriginal511d4862ff04963c3c16115c05a86a9d = $attributes;
                    } ?>
<?php $component = DynamicComponent::resolve(['component' => TallStackUi::prefix('select.styled')] + (isset($attributes) && $attributes instanceof ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('dynamic-component'); ?>
<?php if ($component->shouldRender()) { ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof ComponentAttributeBag) { ?>
<?php $attributes = $attributes->except(DynamicComponent::ignoredParameterNames()); ?>
<?php } ?>
<?php $component->withAttributes(['label' => data_get($placeholders, 'quantity'), 'options' => $quantity, 'wire:model.live' => ''.e($filter['quantity']).'', 'required' => true, 'invalidate' => true]); ?>
<?php SupportCompiledWireKeys::processComponentKey($component); ?>

<?php echo $__env->renderComponent(); ?>
<?php } ?>
<?php if (isset($__attributesOriginal511d4862ff04963c3c16115c05a86a9d)) { ?>
<?php $attributes = $__attributesOriginal511d4862ff04963c3c16115c05a86a9d; ?>
<?php unset($__attributesOriginal511d4862ff04963c3c16115c05a86a9d); ?>
<?php } ?>
<?php if (isset($__componentOriginal511d4862ff04963c3c16115c05a86a9d)) { ?>
<?php $component = $__componentOriginal511d4862ff04963c3c16115c05a86a9d; ?>
<?php unset($__componentOriginal511d4862ff04963c3c16115c05a86a9d); ?>
<?php } ?>
                </div>
            <?php } ?><?php if (ExtendBlade::isRenderingLivewireComponent()) { ?><!--[if ENDBLOCK]><![endif]--><?php } ?>
            <?php if (ExtendBlade::isRenderingLivewireComponent()) { ?><!--[if BLOCK]><![endif]--><?php } ?><?php if (isset($filter['search'])) { ?>
                <div class="<?php echo e($personalize['filter.search']); ?>">
                    <?php if (isset($component)) {
                        $__componentOriginal511d4862ff04963c3c16115c05a86a9d = $component;
                    } ?>
<?php if (isset($attributes)) {
                        $__attributesOriginal511d4862ff04963c3c16115c05a86a9d = $attributes;
                    } ?>
<?php $component = DynamicComponent::resolve(['component' => TallStackUi::prefix('input')] + (isset($attributes) && $attributes instanceof ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('dynamic-component'); ?>
<?php if ($component->shouldRender()) { ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof ComponentAttributeBag) { ?>
<?php $attributes = $attributes->except(DynamicComponent::ignoredParameterNames()); ?>
<?php } ?>
<?php $component->withAttributes(['icon' => TallStackUi::icon('magnifying-glass'), 'wire:model.live.debounce.500ms' => ''.e($filter['search']).'', 'placeholder' => data_get($placeholders, 'search'), 'type' => 'search', 'invalidate' => true]); ?>
<?php SupportCompiledWireKeys::processComponentKey($component); ?>

<?php echo $__env->renderComponent(); ?>
<?php } ?>
<?php if (isset($__attributesOriginal511d4862ff04963c3c16115c05a86a9d)) { ?>
<?php $attributes = $__attributesOriginal511d4862ff04963c3c16115c05a86a9d; ?>
<?php unset($__attributesOriginal511d4862ff04963c3c16115c05a86a9d); ?>
<?php } ?>
<?php if (isset($__componentOriginal511d4862ff04963c3c16115c05a86a9d)) { ?>
<?php $component = $__componentOriginal511d4862ff04963c3c16115c05a86a9d; ?>
<?php unset($__componentOriginal511d4862ff04963c3c16115c05a86a9d); ?>
<?php } ?>
                </div>
            <?php } ?><?php if (ExtendBlade::isRenderingLivewireComponent()) { ?><!--[if ENDBLOCK]><![endif]--><?php } ?>
        </div>
    <?php } ?><?php if (ExtendBlade::isRenderingLivewireComponent()) { ?><!--[if ENDBLOCK]><![endif]--><?php } ?>
    <div class="<?php echo e($personalize['wrapper']); ?>">
        <div class="<?php echo e($personalize['table.wrapper']); ?>">
            <table class="<?php echo e($personalize['table.base']); ?>" <?php if ($livewire && $loading) { ?> wire:loading.class="<?php echo e($personalize['loading.table']); ?>" <?php } ?>>
                <?php if (ExtendBlade::isRenderingLivewireComponent()) { ?><!--[if BLOCK]><![endif]--><?php } ?><?php if ($livewire && $loading) { ?>
                    <?php if (isset($component)) {
                        $__componentOriginal100998c99e03c8e5bcab5165538db40c = $component;
                    } ?>
<?php if (isset($attributes)) {
                        $__attributesOriginal100998c99e03c8e5bcab5165538db40c = $attributes;
                    } ?>
<?php $component = AnonymousComponent::resolve(['view' => 'tallstack-ui::components.icon.generic.loading', 'data' => ['class' => ''.e($personalize['loading.icon']).'', 'wire:loading' => ''.e($target).'']] + (isset($attributes) && $attributes instanceof ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('tallstack-ui::icon.generic.loading'); ?>
<?php if ($component->shouldRender()) { ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof ComponentAttributeBag) { ?>
<?php $attributes = $attributes->except(AnonymousComponent::ignoredParameterNames()); ?>
<?php } ?>
<?php $component->withAttributes(['class' => ''.e($personalize['loading.icon']).'', 'wire:loading' => ''.e($target).'']); ?>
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
                <?php } ?><?php if (ExtendBlade::isRenderingLivewireComponent()) { ?><!--[if ENDBLOCK]><![endif]--><?php } ?>
                <?php if (ExtendBlade::isRenderingLivewireComponent()) { ?><!--[if BLOCK]><![endif]--><?php } ?><?php if (! $headerless) { ?>
                    <thead class="<?php echo Arr::toCssClasses(['uppercase', $personalize['table.thead.normal'] => ! $striped, $personalize['table.thead.striped'] => $striped]); ?>">
                        <tr>
                            <?php if (ExtendBlade::isRenderingLivewireComponent()) { ?><!--[if BLOCK]><![endif]--><?php } ?><?php if ($selectable) { ?>
                                <th class="<?php echo Arr::toCssClasses(['w-6', $personalize['table.th']]); ?>" <?php SupportCompiledWireKeys::$currentLoop['key'] = 'checkall-'.e(implode(',', $ids())).''; ?>wire:key="checkall-<?php echo e(implode(',', $ids())); ?>">
                                    <?php if (isset($component)) {
                                        $__componentOriginal511d4862ff04963c3c16115c05a86a9d = $component;
                                    } ?>
<?php if (isset($attributes)) {
                                        $__attributesOriginal511d4862ff04963c3c16115c05a86a9d = $attributes;
                                    } ?>
<?php $component = DynamicComponent::resolve(['component' => TallStackUi::prefix('checkbox')] + (isset($attributes) && $attributes instanceof ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('dynamic-component'); ?>
<?php if ($component->shouldRender()) { ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof ComponentAttributeBag) { ?>
<?php $attributes = $attributes->except(DynamicComponent::ignoredParameterNames()); ?>
<?php } ?>
<?php $component->withAttributes(['x-ref' => 'checkbox', 'x-on:click' => 'all($el.checked, '.e(Js::from($ids())).')', 'dusk' => 'tallstackui_table_select_all', 'sm' => true]); ?>
<?php SupportCompiledWireKeys::processComponentKey($component); ?>

<?php echo $__env->renderComponent(); ?>
<?php } ?>
<?php if (isset($__attributesOriginal511d4862ff04963c3c16115c05a86a9d)) { ?>
<?php $attributes = $__attributesOriginal511d4862ff04963c3c16115c05a86a9d; ?>
<?php unset($__attributesOriginal511d4862ff04963c3c16115c05a86a9d); ?>
<?php } ?>
<?php if (isset($__componentOriginal511d4862ff04963c3c16115c05a86a9d)) { ?>
<?php $component = $__componentOriginal511d4862ff04963c3c16115c05a86a9d; ?>
<?php unset($__componentOriginal511d4862ff04963c3c16115c05a86a9d); ?>
<?php } ?>
                                </th>
                            <?php } ?><?php if (ExtendBlade::isRenderingLivewireComponent()) { ?><!--[if ENDBLOCK]><![endif]--><?php } ?>
                            <?php if (ExtendBlade::isRenderingLivewireComponent()) { ?><!--[if BLOCK]><![endif]--><?php SupportCompiledWireKeys::openLoop(); ?><?php } ?><?php $__currentLoopData = $headers;
                    $__env->addLoop($__currentLoopData);
                    foreach ($__currentLoopData as $header) {
                        $__env->incrementLoopIndices();
                        $loop = $__env->getLastLoop(); ?><?php if (ExtendBlade::isRenderingLivewireComponent()) { ?><?php SupportCompiledWireKeys::startLoopIteration(); ?><?php } ?>
                                <th scope="col" class="<?php echo e($personalize['table.th']); ?>">
                                    <a <?php if ($livewire && $sortable($header)) { ?>
                                            class="inline-flex cursor-pointer truncate"
                                            wire:click="$set('sort', {column: '<?php echo e($head($header)['column']); ?>', direction: '<?php echo e($head($header)['direction']); ?>' })"
                                        <?php } ?>>
                                        <?php if (ExtendBlade::isRenderingLivewireComponent()) { ?><!--[if BLOCK]><![endif]--><?php } ?><?php if ($header['unescaped'] ?? false) { ?>
                                            <?php echo $header['label'] ?? ''; ?>

                                        <?php } else { ?>
                                            <?php echo e($header['label'] ?? ''); ?>

                                        <?php } ?><?php if (ExtendBlade::isRenderingLivewireComponent()) { ?><!--[if ENDBLOCK]><![endif]--><?php } ?>
                                        <?php if (ExtendBlade::isRenderingLivewireComponent()) { ?><!--[if BLOCK]><![endif]--><?php } ?><?php if ($livewire && $sortable($header)) { ?>
                                            <?php if (isset($component)) {
                                                $__componentOriginal511d4862ff04963c3c16115c05a86a9d = $component;
                                            } ?>
<?php if (isset($attributes)) {
                                                $__attributesOriginal511d4862ff04963c3c16115c05a86a9d = $attributes;
                                            } ?>
<?php $component = DynamicComponent::resolve(['component' => TallStackUi::prefix('icon')] + (isset($attributes) && $attributes instanceof ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('dynamic-component'); ?>
<?php if ($component->shouldRender()) { ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof ComponentAttributeBag) { ?>
<?php $attributes = $attributes->except(DynamicComponent::ignoredParameterNames()); ?>
<?php } ?>
<?php $component->withAttributes(['icon' => TallStackUi::icon($sorted($header) ? ($head($header)['direction'] === 'desc' ? 'chevron-up' : 'chevron-down') : 'chevron-up-down'), 'internal' => true, 'class' => ''.e($personalize['table.sort']).'']); ?>
<?php SupportCompiledWireKeys::processComponentKey($component); ?>

<?php echo $__env->renderComponent(); ?>
<?php } ?>
<?php if (isset($__attributesOriginal511d4862ff04963c3c16115c05a86a9d)) { ?>
<?php $attributes = $__attributesOriginal511d4862ff04963c3c16115c05a86a9d; ?>
<?php unset($__attributesOriginal511d4862ff04963c3c16115c05a86a9d); ?>
<?php } ?>
<?php if (isset($__componentOriginal511d4862ff04963c3c16115c05a86a9d)) { ?>
<?php $component = $__componentOriginal511d4862ff04963c3c16115c05a86a9d; ?>
<?php unset($__componentOriginal511d4862ff04963c3c16115c05a86a9d); ?>
<?php } ?>
                                        <?php } ?><?php if (ExtendBlade::isRenderingLivewireComponent()) { ?><!--[if ENDBLOCK]><![endif]--><?php } ?>
                                    </a>
                                </th>
                            <?php if (ExtendBlade::isRenderingLivewireComponent()) { ?><?php SupportCompiledWireKeys::endLoop(); ?><?php } ?><?php } $__env->popLoop();
                    $loop = $__env->getLastLoop(); ?><?php if (ExtendBlade::isRenderingLivewireComponent()) { ?><!--[if ENDBLOCK]><![endif]--><?php SupportCompiledWireKeys::closeLoop(); ?><?php } ?>
                        </tr>
                    </thead>
                <?php } ?><?php if (ExtendBlade::isRenderingLivewireComponent()) { ?><!--[if ENDBLOCK]><![endif]--><?php } ?>
                <tbody class="<?php echo e($personalize['table.tbody']); ?>">
                <?php if (ExtendBlade::isRenderingLivewireComponent()) { ?><!--[if BLOCK]><![endif]--><?php } ?><?php if (is_array($rows) && (count($rows) === 1 && empty($rows[0]))) { ?>
                    <tr>
                        <td class="<?php echo e($personalize['empty']); ?>" colspan="100%">
                            <?php echo e(data_get($placeholders, 'empty')); ?>

                        </td>
                    </tr>
                <?php } else { ?>
                    <?php if (ExtendBlade::isRenderingLivewireComponent()) { ?><!--[if BLOCK]><![endif]--><?php SupportCompiledWireKeys::openLoop(); ?><?php } ?><?php $__empty_5 = true;
                    $__currentLoopData = $rows;
                    $__env->addLoop($__currentLoopData);
                    foreach ($__currentLoopData as $key => $value) {
                        $__env->incrementLoopIndices();
                        $loop = $__env->getLastLoop();
                        $__empty_5 = false; ?><?php if (ExtendBlade::isRenderingLivewireComponent()) { ?><?php SupportCompiledWireKeys::startLoopIteration(); ?><?php } ?>
                        <?php
                                $id = md5(serialize($value).$key);
                        ?>
                        <tr class="<?php echo Arr::toCssClasses([$personalize['table.tr'], 'bg-gray-50 dark:bg-dark-800/50' => $striped && $loop->index % 2 === 0]); ?>" <?php if ($livewire) { ?> <?php SupportCompiledWireKeys::$currentLoop['key'] = ''.e($id).''; ?>wire:key="<?php echo e($id); ?>" <?php } ?>>
                            <?php if (ExtendBlade::isRenderingLivewireComponent()) { ?><!--[if BLOCK]><![endif]--><?php } ?><?php if ($selectable) { ?>
                                <td class="<?php echo e($personalize['table.td']); ?>">
                                    <?php if (isset($component)) {
                                        $__componentOriginal511d4862ff04963c3c16115c05a86a9d = $component;
                                    } ?>
<?php if (isset($attributes)) {
                                        $__attributesOriginal511d4862ff04963c3c16115c05a86a9d = $attributes;
                                    } ?>
<?php $component = DynamicComponent::resolve(['component' => TallStackUi::prefix('checkbox')] + (isset($attributes) && $attributes instanceof ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('dynamic-component'); ?>
<?php if ($component->shouldRender()) { ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof ComponentAttributeBag) { ?>
<?php $attributes = $attributes->except(DynamicComponent::ignoredParameterNames()); ?>
<?php } ?>
<?php $component->withAttributes(['id' => 'checkbox-'.e($key).'', 'attributes' => $modifier(), 'value' => ''.e(data_get($value, $selectableProperty)).'', 'x-on:click' => 'select($el.checked, '.e(Js::from($value)).')', 'sm' => true]); ?>
<?php SupportCompiledWireKeys::processComponentKey($component); ?>

<?php echo $__env->renderComponent(); ?>
<?php } ?>
<?php if (isset($__attributesOriginal511d4862ff04963c3c16115c05a86a9d)) { ?>
<?php $attributes = $__attributesOriginal511d4862ff04963c3c16115c05a86a9d; ?>
<?php unset($__attributesOriginal511d4862ff04963c3c16115c05a86a9d); ?>
<?php } ?>
<?php if (isset($__componentOriginal511d4862ff04963c3c16115c05a86a9d)) { ?>
<?php $component = $__componentOriginal511d4862ff04963c3c16115c05a86a9d; ?>
<?php unset($__componentOriginal511d4862ff04963c3c16115c05a86a9d); ?>
<?php } ?>
                                </td>
                            <?php } ?><?php if (ExtendBlade::isRenderingLivewireComponent()) { ?><!--[if ENDBLOCK]><![endif]--><?php } ?>
                            <?php if (ExtendBlade::isRenderingLivewireComponent()) { ?><!--[if BLOCK]><![endif]--><?php SupportCompiledWireKeys::openLoop(); ?><?php } ?><?php $__currentLoopData = $headers;
                        $__env->addLoop($__currentLoopData);
                        foreach ($__currentLoopData as $header) {
                            $__env->incrementLoopIndices();
                            $loop = $__env->getLastLoop(); ?><?php if (ExtendBlade::isRenderingLivewireComponent()) { ?><?php SupportCompiledWireKeys::startLoopIteration(); ?><?php } ?>
                                <?php
                                    $row = str_replace('.', '_', $header['index']);
                            $url = $href($value);
                            $clickable = $link !== null;
                            ?>
                                <?php if (ExtendBlade::isRenderingLivewireComponent()) { ?><!--[if BLOCK]><![endif]--><?php } ?><?php if (isset(${'column_'.$row})) { ?>
                                    <td <?php if ($clickable) { ?> x-on:click.prevent="redirect(<?php echo Js::from($url)->toHtml() ?>, <?php echo Js::from($blank)->toHtml() ?>)" <?php } ?> class="<?php echo Arr::toCssClasses([$personalize['table.td'], 'cursor-pointer' => $clickable]); ?>">
                                        <?php echo e(${'column_'.$row}($value)); ?>

                                    </td>
                                <?php } else { ?>
                                    <td <?php if ($clickable) { ?> x-on:click.prevent="redirect(<?php echo Js::from($url)->toHtml() ?>, <?php echo Js::from($blank)->toHtml() ?>)" <?php } ?> class="<?php echo Arr::toCssClasses([$personalize['table.td'], 'cursor-pointer' => $clickable]); ?>">
                                        <?php echo e(data_get($value, $header['index'])); ?>

                                    </td>
                                <?php } ?><?php if (ExtendBlade::isRenderingLivewireComponent()) { ?><!--[if ENDBLOCK]><![endif]--><?php } ?>
                            <?php if (ExtendBlade::isRenderingLivewireComponent()) { ?><?php SupportCompiledWireKeys::endLoop(); ?><?php } ?><?php } $__env->popLoop();
                        $loop = $__env->getLastLoop(); ?><?php if (ExtendBlade::isRenderingLivewireComponent()) { ?><!--[if ENDBLOCK]><![endif]--><?php SupportCompiledWireKeys::closeLoop(); ?><?php } ?>
                        </tr>
                    <?php if (ExtendBlade::isRenderingLivewireComponent()) { ?><?php SupportCompiledWireKeys::endLoop(); ?><?php } ?><?php } $__env->popLoop();
                    $loop = $__env->getLastLoop();
                    if ($__empty_5) { ?><?php if (ExtendBlade::isRenderingLivewireComponent()) { ?><?php SupportCompiledWireKeys::closeLoop(); ?><?php } ?>
                        <tr>
                            <td class="<?php echo e($personalize['empty']); ?>" colspan="100%">
                                <?php echo e(data_get($placeholders, 'empty')); ?>

                            </td>
                        </tr>
                    <?php } ?><?php if (ExtendBlade::isRenderingLivewireComponent()) { ?><!--[if ENDBLOCK]><![endif]--><?php } ?>
                <?php } ?><?php if (ExtendBlade::isRenderingLivewireComponent()) { ?><!--[if ENDBLOCK]><![endif]--><?php } ?>
                </tbody>
            </table>
        </div>
    </div>
    <?php if (ExtendBlade::isRenderingLivewireComponent()) { ?><!--[if BLOCK]><![endif]--><?php } ?><?php if (is_string($footer)) { ?>
        <p class="<?php echo e($personalize['slots.footer']); ?>"><?php echo e($footer); ?></p>
    <?php } else { ?>
        <?php echo e($footer); ?>

    <?php } ?><?php if (ExtendBlade::isRenderingLivewireComponent()) { ?><!--[if ENDBLOCK]><![endif]--><?php } ?>
    <?php if (ExtendBlade::isRenderingLivewireComponent()) { ?><!--[if BLOCK]><![endif]--><?php } ?><?php if ($paginate && (! is_array($rows) && $rows->hasPages())) { ?>
        <?php echo e($rows->onEachSide($onEachSide)->links($paginator, [
            'simplePagination' => $simplePagination,
            'scrollTo' => $persistent ?? false,
        ])); ?>

    <?php } ?><?php if (ExtendBlade::isRenderingLivewireComponent()) { ?><!--[if ENDBLOCK]><![endif]--><?php } ?>
</div>
<?php /**PATH /var/www/html/mediction/ravedental.mediction.id/vendor/tallstackui/tallstackui/src/resources/views/components/table/index.blade.php ENDPATH**/ ?>