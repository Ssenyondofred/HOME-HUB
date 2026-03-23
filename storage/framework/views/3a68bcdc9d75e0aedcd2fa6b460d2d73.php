<?php $__env->startSection('content'); ?>
<div class="card">
    <div class="card-header d-flex justify-content-between align-items-center">
        <h5>Amenities</h5>
        <?php if (app(\Illuminate\Contracts\Auth\Access\Gate::class)->check('create-amenities')): ?>
        <a href="<?php echo e(route('amenities.create')); ?>" class="btn btn-primary">Add Amenity</a>
        <?php endif; ?>
    </div>

    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-hover align-middle table-sm">
                <thead>
                      <tr class="bg-success">
                        <th>Name</th>
                        <th>Description</th>
                        <th>Property Type</th>
                        <th>Used In Properties</th>
                        <th>Created By</th>
                        <th class="text-end">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php $__empty_1 = true; $__currentLoopData = $amenities; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $amenity): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                    <tr>
                        <td><?php echo e($amenity->name); ?></td>
                        <td><?php echo e(Str::limit($amenity->description ?? '—', 60)); ?></td>
                        <td>
                            <?php echo e($amenity->propertyType?->name ?? 'General'); ?>

                        </td>
                        <td><?php echo e($amenity->properties_count); ?></td>
                        <td><?php echo e($amenity->creator?->fullName() ?? '—'); ?></td>
                        <td class="text-end">
                            <?php if (app(\Illuminate\Contracts\Auth\Access\Gate::class)->check('edit-amenities')): ?>
                            <a href="<?php echo e(route('amenities.edit', $amenity)); ?>" class="btn btn-sm btn-outline-primary">Edit</a>
                            <?php endif; ?>

                            <?php if (app(\Illuminate\Contracts\Auth\Access\Gate::class)->check('delete-amenities')): ?>
                            <?php if($amenity->properties_count === 0): ?>
                            <form action="<?php echo e(route('amenities.destroy', $amenity)); ?>" method="POST" class="d-inline">
                                <?php echo csrf_field(); ?> <?php echo method_field('DELETE'); ?>
                                <button type="submit" class="btn btn-sm btn-outline-danger"
                                        onclick="return confirm('Delete <?php echo e(addslashes($amenity->name)); ?>?')">
                                    Delete
                                </button>
                            </form>
                            <?php else: ?>
                            <span class="badge bg-secondary">In use</span>
                            <?php endif; ?>
                            <?php endif; ?>
                        </td>
                    </tr>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                    <tr><td colspan="6" class="text-center py-4">No amenities found.</td></tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>
<?php $__env->stopSection(); ?>
<?php echo $__env->make('layouts.base', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH D:\homehub\resources\views/amenities/index.blade.php ENDPATH**/ ?>