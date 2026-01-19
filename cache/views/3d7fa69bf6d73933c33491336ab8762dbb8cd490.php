<?php $__env->startSection('content'); ?>
<form method="POST" action="index.php?page=update&id=<?php echo e($student['id']); ?>">
    <p>Name: <input type="text" name="name" value="<?php echo e($student['name']); ?>"></p>
    <p>Email: <input type="email" name="email" value="<?php echo e($student['email']); ?>"></p>
    <p>Course: <input type="text" name="course" value="<?php echo e($student['course']); ?>"></p>
    <button type="submit">Update</button>
</form>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.master', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH /Applications/XAMPP/xamppfiles/htdocs/workshop8/app/views/students/edit.blade.php ENDPATH**/ ?>