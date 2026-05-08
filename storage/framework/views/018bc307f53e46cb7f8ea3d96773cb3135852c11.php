<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Warehouse Management System</title>
    <link rel="icon" href="/favicon.ico" type="image/x-icon">
    <?php echo \Livewire\Livewire::styles(); ?>

    <?php echo \Livewire\Livewire::scripts(); ?>

    <?php echo app('Illuminate\Foundation\Vite')('resources/js/app.js'); ?>
    <style>
        [x-cloak] { display: none !important; }
    </style>
</head>
<body
    x-data="sidebar()"
    class="text-slate-500 antialiased bg-gray-100 h-full"
    @resize.window="handleResize()"
>
    <div class="w-full flex font-sans">
        <div
            x-show="isOpen()"
            class="fixed z-10 top-0 left-0 overflow-y-auto h-screen"
        >
            <?php
if (! isset($_instance)) {
    $html = \Livewire\Livewire::mount('components.sidebar', [])->html();
} elseif ($_instance->childHasBeenRendered('BlWpOKt')) {
    $componentId = $_instance->getRenderedChildComponentId('BlWpOKt');
    $componentTag = $_instance->getRenderedChildComponentTagName('BlWpOKt');
    $html = \Livewire\Livewire::dummyMount($componentId, $componentTag);
    $_instance->preserveRenderedChild('BlWpOKt');
} else {
    $response = \Livewire\Livewire::mount('components.sidebar', []);
    $html = $response->html();
    $_instance->logRenderedChild('BlWpOKt', $response->id(), \Livewire\Livewire::getRootElementTagName($html));
}
echo $html;
?>
        </div>
        <div
            class="flex-grow relative"
            :class="{'ml-64': isOpen() && isAboveBreakpoint }"
        >
            <div
                class="bg-white border-b flex justify-between h-16 items-center pl-4 sticky top-0 w-full left-0 right-0"
            >
                <button @click.prevent="handleToggle()" class="rounded-md p-2 hover:text-slate-900">
                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="w-6 h-6">
                       <path stroke-linecap="round" stroke-linejoin="round" d="M3.75 6.75h16.5M3.75 12h16.5m-16.5 5.25h16.5" />
                    </svg>
                </button>
                <div class="mr-3 flex items-center gap-3">
                    <?php if (isset($component)) { $__componentOriginalc254754b9d5db91d5165876f9d051922ca0066f4 = $component; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.user-avatar','data' => []] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? (array) $attributes->getIterator() : [])); ?>
<?php $component->withName('user-avatar'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag && $constructor = (new ReflectionClass(Illuminate\View\AnonymousComponent::class))->getConstructor()): ?>
<?php $attributes = $attributes->except(collect($constructor->getParameters())->map->getName()->all()); ?>
<?php endif; ?>
<?php $component->withAttributes([]); ?>
<?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__componentOriginalc254754b9d5db91d5165876f9d051922ca0066f4)): ?>
<?php $component = $__componentOriginalc254754b9d5db91d5165876f9d051922ca0066f4; ?>
<?php unset($__componentOriginalc254754b9d5db91d5165876f9d051922ca0066f4); ?>
<?php endif; ?>
                </div>
            </div>
            <div class="p-6">
                <?php echo e($slot); ?>

            </div>
        </div>
    </div>

    <?php
if (! isset($_instance)) {
    $html = \Livewire\Livewire::mount('components.toast-message', [])->html();
} elseif ($_instance->childHasBeenRendered('M54rLov')) {
    $componentId = $_instance->getRenderedChildComponentId('M54rLov');
    $componentTag = $_instance->getRenderedChildComponentTagName('M54rLov');
    $html = \Livewire\Livewire::dummyMount($componentId, $componentTag);
    $_instance->preserveRenderedChild('M54rLov');
} else {
    $response = \Livewire\Livewire::mount('components.toast-message', []);
    $html = $response->html();
    $_instance->logRenderedChild('M54rLov', $response->id(), \Livewire\Livewire::getRootElementTagName($html));
}
echo $html;
?>
    <?php
if (! isset($_instance)) {
    $html = \Livewire\Livewire::mount('components.delete-confirm-modal', [])->html();
} elseif ($_instance->childHasBeenRendered('5mxvfLu')) {
    $componentId = $_instance->getRenderedChildComponentId('5mxvfLu');
    $componentTag = $_instance->getRenderedChildComponentTagName('5mxvfLu');
    $html = \Livewire\Livewire::dummyMount($componentId, $componentTag);
    $_instance->preserveRenderedChild('5mxvfLu');
} else {
    $response = \Livewire\Livewire::mount('components.delete-confirm-modal', []);
    $html = $response->html();
    $_instance->logRenderedChild('5mxvfLu', $response->id(), \Livewire\Livewire::getRootElementTagName($html));
}
echo $html;
?>

    <?php echo $__env->yieldPushContent('scripts'); ?>

    <script>
        function sidebar() {
            const breakpoint = 1280
            return {
                open: {
                    above: true,
                    below: false,
                },
                isAboveBreakpoint: window.innerWidth > breakpoint,

                handleToggle() {
                    if (this.isOpen()) {
                        this.handleClose()
                    } else {
                        this.handleOpen()
                    }
                },

                handleResize() {
                    this.isAboveBreakpoint = window.innerWidth > breakpoint
                },

                isOpen() {
                    if (this.isAboveBreakpoint) {
                        return this.open.above
                    }
                    return this.open.below
                },
                handleOpen() {
                    if (this.isAboveBreakpoint) {
                        this.open.above = true
                    }
                    this.open.below = true
                },
                handleClose() {
                    if (this.isAboveBreakpoint) {
                        this.open.above = false
                    }
                    this.open.below = false
                },
                handleAway() {
                    if (!this.isAboveBreakpoint) {
                        this.open.below = false
                    }
                },
            }
        }
    </script>
</body>
</html>
<?php /**PATH D:\laragon\laragon\www\warehouse-wms-fixed\warehouse-wms\resources\views/layouts/app.blade.php ENDPATH**/ ?>