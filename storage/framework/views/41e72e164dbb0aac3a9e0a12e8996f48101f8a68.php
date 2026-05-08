<div class="flex items-center gap-3">
    <?php if (app(\Illuminate\Contracts\Auth\Access\Gate::class)->check('supplier.update')): ?>
        <a
            href="<?php echo e(route('supplier.edit', $row->id)); ?>"
            class="text-slate-800 hover:text-slate-700"
        >
            <?php echo e(__('Edit')); ?>

        </a>
    <?php endif; ?>

    <?php if (app(\Illuminate\Contracts\Auth\Access\Gate::class)->check('supplier.delete')): ?>
        <a
            href="#"
            wire:click.prevent="actionDelete('<?php echo e($row->id); ?>')"
            class="text-slate-800 hover:text-slate-700"
        >
            <?php echo e(__('Delete')); ?>

        </a>
    <?php endif; ?>
</div>
<?php /**PATH D:\laragon\laragon\www\warehouse-wms-fixed\warehouse-wms\resources\views/livewire/supplier/components/supplier-action-menu.blade.php ENDPATH**/ ?>