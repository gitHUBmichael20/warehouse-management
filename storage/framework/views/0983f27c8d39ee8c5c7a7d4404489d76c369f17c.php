<div>
    <div class="mb-6">
        <div class="mb-3">
            <h3 class="text-2xl font-semibold"><?php echo e(__('Receiving')); ?></h3>
        </div>
    </div>
    <div>
        <?php
if (! isset($_instance)) {
    $html = \Livewire\Livewire::mount('receiving.components.receiving-table', [])->html();
} elseif ($_instance->childHasBeenRendered('l1369560179-0')) {
    $componentId = $_instance->getRenderedChildComponentId('l1369560179-0');
    $componentTag = $_instance->getRenderedChildComponentTagName('l1369560179-0');
    $html = \Livewire\Livewire::dummyMount($componentId, $componentTag);
    $_instance->preserveRenderedChild('l1369560179-0');
} else {
    $response = \Livewire\Livewire::mount('receiving.components.receiving-table', []);
    $html = $response->html();
    $_instance->logRenderedChild('l1369560179-0', $response->id(), \Livewire\Livewire::getRootElementTagName($html));
}
echo $html;
?>
    </div>
</div>
<?php /**PATH D:\laragon\laragon\www\warehouse-wms-fixed\warehouse-wms\resources\views/livewire/receiving/pages/index-page.blade.php ENDPATH**/ ?>