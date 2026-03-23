<?php $__env->startSection('content'); ?>
<div class="card">
    <div class="card-header d-flex justify-content-between align-items-center">
        <h5>Property Types</h5>
        <?php if (app(\Illuminate\Contracts\Auth\Access\Gate::class)->check('create-property-types')): ?>
        <a href="<?php echo e(route('property-types.create')); ?>" class="btn btn-primary">
            <i data-lucide="plus"></i> Add New Type
        </a>
        <?php endif; ?>
    </div>

    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-hover align-middle table-sm">
                <thead>
                     <tr class="bg-success">
                        <th>Name</th>
                        <th>Description</th>
                        <th>Created By</th>
                        <th>Created At</th>
                        <th class="text-end">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php $__empty_1 = true; $__currentLoopData = $types; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $type): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                    <tr>
                        <td><?php echo e($type->name); ?></td>
                        <td><?php echo e(Str::limit($type->description ?? '-', 60)); ?></td>
                        <td><?php echo e($type->created_by_name); ?></td>
                        <td><?php echo e($type->created_at->format('d M Y')); ?></td>
                        <td class="text-end">
                            <?php if (app(\Illuminate\Contracts\Auth\Access\Gate::class)->check('edit-property-types')): ?>
                            <a href="<?php echo e(route('property-types.edit', $type)); ?>" class="btn btn-sm btn-outline-primary">Edit</a>
                            <?php endif; ?>

                            <?php if (app(\Illuminate\Contracts\Auth\Access\Gate::class)->check('delete-property-types')): ?>
                            <form action="<?php echo e(route('property-types.destroy', $type)); ?>" method="POST" class="d-inline">
                                <?php echo csrf_field(); ?>
                                <?php echo method_field('DELETE'); ?>
                                <button type="submit" class="btn btn-sm btn-outline-danger"
                                        onclick="return confirm('Delete <?php echo e($type->name); ?>? This cannot be undone.')">
                                    Delete
                                </button>
                            </form>
                            <?php endif; ?>
                        </td>
                    </tr>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                    <tr>
                        <td colspan="5" class="text-center py-4 text-muted">No property types found.</td>
                    </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>
<?php $__env->stopSection(); ?>
<?php echo $__env->make('layouts.base', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH D:\homehub\resources\views/property-types/index.blade.php ENDPATH**/ ?>