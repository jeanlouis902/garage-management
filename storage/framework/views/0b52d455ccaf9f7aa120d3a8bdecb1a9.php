

<?php $__env->startSection('content'); ?>

<div class="container">
    <div class="card">
        <h2 class="text-xl font-semibold mb-3">Modifier le technicien</h2>

        <?php if($errors->any()): ?>
            <div class="mb-3 text-danger">
                <ul>
                    <?php $__currentLoopData = $errors->all(); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $error): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <li><?php echo e($error); ?></li>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                </ul>
            </div>
        <?php endif; ?>

        <form action="<?php echo e(route('techniciens.update', $technicien)); ?>" method="POST">
            <?php echo csrf_field(); ?>
            <?php echo method_field('PUT'); ?>
            <?php echo $__env->make('edition.formt', ['technicien' => $technicien, 'buttonText' => 'Mettre à jour'], array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
        </form>

        <div class="mt-4">
            <a href="<?php echo e(route('techniciens.index')); ?>" class="btn">Retour à la liste</a>
        </div>
    </div>
</div>

<?php $__env->stopSection(); ?>
<?php echo $__env->make('templates.layout', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\laragon\www\garage-app\resources\views/edition/techedit.blade.php ENDPATH**/ ?>