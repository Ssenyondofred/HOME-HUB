<?php $__env->startPush('styles'); ?>
<meta name="csrf-token" content="<?php echo e(csrf_token()); ?>">
<?php $__env->stopPush(); ?>
<?php $__env->startSection('content'); ?>
<div class="card">
    <div class="card-header d-flex justify-content-between">
        <h5>Properties</h5>
        <?php if (app(\Illuminate\Contracts\Auth\Access\Gate::class)->check('create-properties')): ?>
        <a href="<?php echo e(route('properties.create')); ?>" class="btn btn-primary">Add New Property</a>
        <?php endif; ?>
    </div>
    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-hover table-sm">
                <thead>
                    <tr class="bg-success">
                        <th>Title</th>
                        <th>Type</th>
                         <th>Rooms</th>
                          <th>Units</th>
                        <th>Rent</th>
                        
                        <th>Status</th>
                        <th class="text-end">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php $__empty_1 = true; $__currentLoopData = $properties; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $p): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                    <tr>
                        <td><?php echo e($p->title); ?></td>
                        <td><?php echo e($p->type->name); ?></td>
                         <td><?php echo e($p->units); ?></td>
                         <td><?php echo e($p->rooms); ?></td>
                        <td><?php echo e(number_format($p->rent_fee ?? 0)); ?> / <?php echo e($p->fee_duration_days); ?> days</td>
                        <td>
                            <?php if($p->is_active): ?>
                                <span class="badge bg-success">Active</span>
                            <?php else: ?>
                                <span class="badge bg-danger">Inactive</span>
                            <?php endif; ?>
                        </td>
                        <td class="text-end">
                            <a href="<?php echo e(route('properties.edit', $p)); ?>" class="btn btn-sm btn-outline-primary">Edit</a>
                            <button class="btn btn-sm <?php echo e($p->is_active ? 'btn-outline-danger' : 'btn-outline-success'); ?> toggle-btn"
                                    data-id="<?php echo e($p->id); ?>">
                                <?php echo e($p->is_active ? 'Deactivate' : 'Activate'); ?>

                            </button>
                        </td>
                    </tr>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                    <tr><td colspan="5" class="text-center">No properties yet.</td></tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<script>

        const csrfToken = document.querySelector('meta[name="csrf-token"]')?.content;


document.querySelectorAll('.toggle-btn').forEach(btn => {
    btn.addEventListener('click', async () => {
        if (!confirm('Change status?')) return;
        const id = btn.dataset.id;
        const res = await fetch(`/properties/${id}/toggle`, {
            method: 'POST',
            headers: { 'X-CSRF-TOKEN': csrfToken }
        });
        if (res.ok) location.reload();
    });
});
</script>
<?php $__env->stopSection(); ?>
<?php echo $__env->make('layouts.base', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH D:\homehub\resources\views/properties/index.blade.php ENDPATH**/ ?>