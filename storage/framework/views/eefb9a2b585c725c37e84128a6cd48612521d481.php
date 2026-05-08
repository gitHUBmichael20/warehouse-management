<div class="flex items-center gap-3">
    <a
        href="#"
        wire:click.prevent="actionEdit('<?php echo e($row->id); ?>')"
        class="text-slate-800 hover:text-slate-700"
    >
        <?php echo e(__('Edit')); ?>

    </a>
    <a
        href="#"
        wire:click.prevent="actionDelete('<?php echo e($row->id); ?>')"
        class="text-slate-800 hover:text-slate-700"
    >
        <?php echo e(__('Delete')); ?>

    </a>
</div>
<?php /**PATH D:\laragon\laragon\www\warehouse-wms-fixed\warehouse-wms\resources\views/livewire/user/components/role-action-menu.blade.php ENDPATH**/ ?>