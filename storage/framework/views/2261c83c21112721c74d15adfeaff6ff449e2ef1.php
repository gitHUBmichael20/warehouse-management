<div class="flex items-center gap-3">
    <a
        href="<?php echo e(route('goods.detail',  $row->id)); ?>"
        class="text-slate-800 hover:text-slate-700"
    >
        <?php echo e(__('Detail')); ?>

    </a>
    <?php if (app(\Illuminate\Contracts\Auth\Access\Gate::class)->check('goods.update')): ?>
        <a
            href="<?php echo e(route('goods.edit',  $row->id)); ?>"
            class="text-slate-800 hover:text-slate-700"
        >
            <?php echo e(__('Edit')); ?>

        </a>
    <?php endif; ?>

    <?php if (app(\Illuminate\Contracts\Auth\Access\Gate::class)->check('goods.delete')): ?>
        <a
            href="#"
            wire:click.prevent="actionDelete('<?php echo e($row->id); ?>')"
            class="text-slate-800 hover:text-slate-700"
        >
            <?php echo e(__('Delete')); ?>

        </a>
    <?php endif; ?>
</div>
<?php /**PATH D:\laragon\laragon\www\warehouse-wms-fixed\warehouse-wms\resources\views/livewire/goods/components/goods-action-menu.blade.php ENDPATH**/ ?>