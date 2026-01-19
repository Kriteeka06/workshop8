<?php $__env->startSection('content'); ?>
<a href="index.php?page=create" class="add-student">➕ Add Student</a>

<table>
    <tr>
        <th>Name</th>
        <th>Email</th>
        <th>Course</th>
        <th>Actions</th>
    </tr>

    <?php $__currentLoopData = $students; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $student): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
    <tr>
        <td><?php echo e($student['name']); ?></td>
        <td><?php echo e($student['email']); ?></td>
        <td><?php echo e($student['course']); ?></td>
        <td>
            <a href="index.php?page=edit&id=<?php echo e($student['id']); ?>" class="edit">Edit</a>
            <a href="index.php?page=delete&id=<?php echo e($student['id']); ?>"
               class="delete"
               onclick="return confirm('Delete student?')">Delete</a>
        </td>
    </tr>
    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
</table>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.master', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH /Applications/XAMPP/xamppfiles/htdocs/workshop8/app/views/students/index.blade.php ENDPATH**/ ?>