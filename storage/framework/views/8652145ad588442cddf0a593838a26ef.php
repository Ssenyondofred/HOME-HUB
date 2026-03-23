<!DOCTYPE html>
<html lang="en" data-bs-theme="light">
<head>
    <meta charset="utf-8">
    <title> <?php echo e(env('APP_NAME')); ?> | <?php echo $__env->yieldContent('page'); ?></title>
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <?php echo $__env->make('layouts.head', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
</head>

<body>
        <?php echo $__env->yieldContent('content'); ?>
</body>
<?php echo $__env->make('layouts.scripts', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
<?php echo $__env->yieldContent('ownjs'); ?>
</html><?php /**PATH D:\homehub\resources\views/layouts/noheader.blade.php ENDPATH**/ ?>