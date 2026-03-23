<?php $__env->startPush('styles'); ?>
<meta name="csrf-token" content="<?php echo e(csrf_token()); ?>">
<?php $__env->stopPush(); ?>

<?php $__env->startSection('content'); ?>
<div class="card">
    <div class="card-header d-flex justify-content-between align-items-center">
        <h5>Users</h5>
        <?php if (app(\Illuminate\Contracts\Auth\Access\Gate::class)->check('create-users')): ?>
        <a href="<?php echo e(route('users.create')); ?>" class="btn btn-primary">Add User</a>
        <?php endif; ?>
    </div>

    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-hover align-middle table-sm">
                <thead>
                   <tr class="bg-success">
                        <th>Name</th>
                        <th>Email</th>
                        <th>Phone</th>
                        <th>Role(s)</th>
                        <th>Status</th>
                        <th class="text-end">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php $__empty_1 = true; $__currentLoopData = $users; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $user): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                    <tr>
                        <td><?php echo e($user->fullName()); ?></td>
                        <td><?php echo e($user->email); ?></td>
                        <td><?php echo e($user->phone); ?></td>
                        <td>
                            <?php $__currentLoopData = $user->roles; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $role): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                            <span class="badge bg-info"><?php echo e($role->name); ?></span>
                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                            <?php if($user->roles->isEmpty()): ?>
                            <span class="badge bg-secondary">—</span>
                            <?php endif; ?>
                        </td>
                        <td><?php echo $user->statusBadge(); ?></td>
                        <td class="text-end">
                            <!-- Inside the actions <td> -->
                            <?php if (app(\Illuminate\Contracts\Auth\Access\Gate::class)->check('edit-users')): ?>  <!-- or create a separate 'deactivate-users' permission if you want -->
                                <a href="<?php echo e(route('users.edit', $user)); ?>" class="btn btn-sm btn-outline-primary">Edit</a>

                                <button class="btn btn-sm toggle-status <?php echo e($user->is_active ? 'btn-outline-danger' : 'btn-outline-success'); ?>"
                                        data-id="<?php echo e($user->id); ?>"
                                        data-name="<?php echo e($user->fullName()); ?>"
                                        data-current="<?php echo e($user->is_active ? 'active' : 'inactive'); ?>">
                                    <?php echo e($user->is_active ? 'Deactivate' : 'Activate'); ?>

                                </button>
                            <?php endif; ?>
                        </td>
                    </tr>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                    <tr>
                        <td colspan="6" class="text-center py-4">No users found.</td>
                    </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<!-- Delete confirmation script -->
<script>

    const csrfToken = document.querySelector('meta[name="csrf-token"]')?.content;

    if (!csrfToken) {
        console.error('CSRF token missing');
        // You can show alert here if critical
    }

    document.querySelectorAll('.toggle-status').forEach(button => {
        button.addEventListener('click', async function () {
            const userId   = this.dataset.id;
            const userName = this.dataset.name || 'this user';
            const current  = this.dataset.current;

            const actionWord = current === 'active' ? 'deactivate' : 'activate';

            if (!confirm(`Are you sure you want to ${actionWord} ${userName}?`)) {
                return;
            }

            try {
                const response = await fetch(`/users/${userId}/toggle-status`, {
                    method: 'POST',
                    headers: {
                        'X-CSRF-TOKEN': csrfToken,
                        'Accept': 'application/json',
                        'Content-Type': 'application/json',
                    },
                });

                const data = await response.json();

                if (response.ok) {
                    alert(data.message || `User ${actionWord}d successfully`);
                    location.reload();  // or update row dynamically (see bonus below)
                } else {
                    alert(data.message || 'Failed to update status');
                }
            } catch (error) {
                console.error('Toggle error:', error);
                alert('Network error – please try again');
            }
        });
    });

</script>

<?php $__env->stopSection(); ?>
<?php echo $__env->make('layouts.base', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH D:\homehub\resources\views/users/index.blade.php ENDPATH**/ ?>