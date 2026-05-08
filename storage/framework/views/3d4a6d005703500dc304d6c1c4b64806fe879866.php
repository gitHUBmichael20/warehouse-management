<div>
    <div class="mb-6">
        <div class="mb-3">
            <h3 class="text-2xl font-semibold"><?php echo e(__('Dispatching')); ?></h3>
        </div>
    </div>
    <div>
        <?php
if (! isset($_instance)) {
    $html = \Livewire\Livewire::mount('dispatching.components.dispatching-table', [])->html();
} elseif ($_instance->childHasBeenRendered('l1962467589-0')) {
    $componentId = $_instance->getRenderedChildComponentId('l1962467589-0');
    $componentTag = $_instance->getRenderedChildComponentTagName('l1962467589-0');
    $html = \Livewire\Livewire::dummyMount($componentId, $componentTag);
    $_instance->preserveRenderedChild('l1962467589-0');
} else {
    $response = \Livewire\Livewire::mount('dispatching.components.dispatching-table', []);
    $html = $response->html();
    $_instance->logRenderedChild('l1962467589-0', $response->id(), \Livewire\Livewire::getRootElementTagName($html));
}
echo $html;
?>
    </div>
</div>
<?php /**PATH D:\laragon\laragon\www\warehouse-wms-fixed\warehouse-wms\resources\views/livewire/dispatching/pages/index-page.blade.php ENDPATH**/ ?>