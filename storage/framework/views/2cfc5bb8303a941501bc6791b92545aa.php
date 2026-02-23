<?php $__env->startSection('content'); ?>

<div class="container mt-5">
    <div class="row justify-content-center">
        <div class="col-md-8 text-center">
            <h1 class="mb-4">Bienvenue sur LUC Garage</h1>
            
            <?php if(Auth::check()): ?>
                <p class="lead">Connecté en tant que <strong><?php echo e(Auth::user()->name); ?></strong></p>
                <div class="mt-4">
                    <a href="<?php echo e(route('vehicules.index')); ?>" class="btn btn-primary btn-lg mr-2">
                        <i class="fas fa-car"></i> Véhicules
                    </a>
                    <a href="<?php echo e(route('techniciens.index')); ?>" class="btn btn-success btn-lg mr-2">
                        <i class="fas fa-tools"></i> Techniciens
                    </a>
                    <a href="<?php echo e(route('reparations.index')); ?>" class="btn btn-warning btn-lg">
                        <i class="fas fa-wrench"></i> Réparations
                    </a>
                </div>
            <?php else: ?>
                <p class="lead">Gérez efficacement vos véhicules et réparations</p>
                <div class="mt-4">
                    <a href="<?php echo e(route('login')); ?>" class="btn btn-primary btn-lg mr-2">
                        <i class="fas fa-sign-in-alt"></i> Se connecter
                    </a>
                    <a href="<?php echo e(route('register')); ?>" class="btn btn-success btn-lg">
                        <i class="fas fa-user-plus"></i> S'inscrire
                    </a>
                </div>
            <?php endif; ?>
        </div>
    </div>
</div>

<?php $__env->stopSection(); ?>

<?php echo $__env->make('templates.layout', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\laragon\www\garage-app\resources\views/welcome.blade.php ENDPATH**/ ?>