<div>
    <div class="mb-6">
        <div class="mb-3">
            <h3 class="text-2xl font-semibold"><?php echo e(__('Goods')); ?></h3>
        </div>
    </div>
    <div>
        <?php
if (! isset($_instance)) {
    $html = \Livewire\Livewire::mount('goods.components.goods-table', [])->html();
} elseif ($_instance->childHasBeenRendered('l2807973709-0')) {
    $componentId = $_instance->getRenderedChildComponentId('l2807973709-0');
    $componentTag = $_instance->getRenderedChildComponentTagName('l2807973709-0');
    $html = \Livewire\Livewire::dummyMount($componentId, $componentTag);
    $_instance->preserveRenderedChild('l2807973709-0');
} else {
    $response = \Livewire\Livewire::mount('goods.components.goods-table', []);
    $html = $response->html();
    $_instance->logRenderedChild('l2807973709-0', $response->id(), \Livewire\Livewire::getRootElementTagName($html));
}
echo $html;
?>
    </div>
</div>

<?php /**PATH D:\laragon\laragon\www\warehouse-wms-fixed\warehouse-wms\resources\views/livewire/goods/pages/index-page.blade.php ENDPATH**/ ?>