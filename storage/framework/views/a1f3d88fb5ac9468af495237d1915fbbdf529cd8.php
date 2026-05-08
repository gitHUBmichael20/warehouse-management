<div>
    <div class="mb-6">
        <div class="mb-3">
            <h3 class="text-2xl font-semibold"><?php echo e(__('Shippers')); ?></h3>
        </div>
    </div>
    <div>
        <?php
if (! isset($_instance)) {
    $html = \Livewire\Livewire::mount('shipper.components.shipper-table', [])->html();
} elseif ($_instance->childHasBeenRendered('l262459457-0')) {
    $componentId = $_instance->getRenderedChildComponentId('l262459457-0');
    $componentTag = $_instance->getRenderedChildComponentTagName('l262459457-0');
    $html = \Livewire\Livewire::dummyMount($componentId, $componentTag);
    $_instance->preserveRenderedChild('l262459457-0');
} else {
    $response = \Livewire\Livewire::mount('shipper.components.shipper-table', []);
    $html = $response->html();
    $_instance->logRenderedChild('l262459457-0', $response->id(), \Livewire\Livewire::getRootElementTagName($html));
}
echo $html;
?>
    </div>
</div>
<?php /**PATH D:\laragon\laragon\www\warehouse-wms-fixed\warehouse-wms\resources\views/livewire/shipper/pages/index-page.blade.php ENDPATH**/ ?>