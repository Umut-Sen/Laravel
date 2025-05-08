<h1>Vakken en hun docenten</h1>
<?php $__currentLoopData = $subjects; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $subject): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
    <h2><?php echo e($subject->name); ?></h2>
    <p><?php echo e($subject->description); ?></p>
    <p>Docent: <?php echo e($subject->teacher->name); ?></p>
<?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
<?php /**PATH C:\Users\madaz\Desktop\School\Laravel\schoolapp\resources\views/subjects/index.blade.php ENDPATH**/ ?>