<?php $__env->startPush('styles'); ?>
<meta name="csrf-token" content="<?php echo e(csrf_token()); ?>">
<?php $__env->stopPush(); ?>
<?php $__env->startSection('content'); ?>
<div class="card">
    <div class="card-header d-flex justify-content-between align-items-center">
        <h5>Roles</h5>
        <?php if (app(\Illuminate\Contracts\Auth\Access\Gate::class)->check('create-roles')): ?>
        <a href="<?php echo e(route('roles.create')); ?>" class="btn btn-primary">Add Role</a>
        <?php endif; ?>
    </div>

    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-hover align-middle table-sm">
                <thead>
                     <tr class="bg-success">
                        <th>Name</th>
                        <th>Permissions</th>
                        <th>Users</th>
                        <th class="text-end">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php $__empty_1 = true; $__currentLoopData = $roles; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $role): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                    <tr>
                        <td><?php echo e($role->name); ?></td>
                        <td><?php echo e($role->permissions_count); ?></td>
                        <td><?php echo e($role->users_count); ?></td>
                        <td class="text-end">
                            <?php if (app(\Illuminate\Contracts\Auth\Access\Gate::class)->check('edit-roles')): ?>
                            <a href="<?php echo e(route('roles.edit', $role)); ?>" class="btn btn-sm btn-outline-primary">Edit</a>
                            <?php endif; ?>

                            <?php if (app(\Illuminate\Contracts\Auth\Access\Gate::class)->check('delete-roles')): ?>
                            <?php if($role->users_count === 0): ?>
                            <button class="btn btn-sm btn-outline-danger delete-role"
                                    data-id="<?php echo e($role->id); ?>"
                                    data-name="<?php echo e($role->name); ?>">
                                Delete
                            </button>
                            <?php else: ?>
                            <span class="badge bg-secondary">In use</span>
                            <?php endif; ?>
                            <?php endif; ?>
                        </td>
                    </tr>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                    <tr><td colspan="4" class="text-center py-4">No roles found.</td></tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<script>

    document.querySelectorAll('.delete-role').forEach(btn => {
        btn.addEventListener('click', async function() {
            const id   = this.dataset.id;
            const name = this.dataset.name || 'this role';

            if (!confirm(`Are you sure you want to delete role "${name}"?\n\nThis action cannot be undone.`)) {
                return;
            }

            const token = document.querySelector('meta[name="csrf-token"]')?.content;

            try {
                const res = await fetch(`/roles/${id}`, {
                    method: 'DELETE',
                    headers: {
                        'X-CSRF-TOKEN': token,
                        'Accept': 'application/json',
                    }
                });

                const data = await res.json();

                if (res.ok) {
                    alert(data.message);
                    location.reload();
                } else {
                    alert(data.message || 'Failed to delete role');
                }
            } catch (err) {
                alert('Network error');
            }
        });
    });

</script>
<?php $__env->stopSection(); ?>
<?php echo $__env->make('layouts.base', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH D:\homehub\resources\views/roles/index.blade.php ENDPATH**/ ?>