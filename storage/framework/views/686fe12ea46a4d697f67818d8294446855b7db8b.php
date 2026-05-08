<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Warehouse Management System</title>
    <link rel="icon" href="/favicon.ico" type="image/x-icon">

    <?php echo app('Illuminate\Foundation\Vite')('resources/js/app.js'); ?>
    <?php echo \Livewire\Livewire::styles(); ?>

    <style>
        [x-cloak] { display: none !important; }
    </style>
</head>
<body class="font-sans text-slate-500 antialiased h-full">
    <?php echo e($slot); ?>


    <?php
if (! isset($_instance)) {
    $html = \Livewire\Livewire::mount('components.toast-message', [])->html();
} elseif ($_instance->childHasBeenRendered('sknd6fL')) {
    $componentId = $_instance->getRenderedChildComponentId('sknd6fL');
    $componentTag = $_instance->getRenderedChildComponentTagName('sknd6fL');
    $html = \Livewire\Livewire::dummyMount($componentId, $componentTag);
    $_instance->preserveRenderedChild('sknd6fL');
} else {
    $response = \Livewire\Livewire::mount('components.toast-message', []);
    $html = $response->html();
    $_instance->logRenderedChild('sknd6fL', $response->id(), \Livewire\Livewire::getRootElementTagName($html));
}
echo $html;
?>

    <?php echo \Livewire\Livewire::scripts(); ?>

    <?php echo $__env->yieldPushContent('scripts'); ?>

</body>
</html>
<?php /**PATH D:\laragon\laragon\www\warehouse-wms-fixed\warehouse-wms\resources\views/layouts/login.blade.php ENDPATH**/ ?>