

<?php $__env->startSection('content'); ?>

<h2>Détails de la réparation</h2>

<p>Technicien: <?php echo e($reparation->technicien_id); ?></p>
<p>Véhicule: <?php echo e($reparation->vehicule_id); ?></p>
<p>Objet / Description: <?php echo e($reparation->objet_reparation); ?></p>
<p>Date: <?php echo e($reparation->date); ?></p>
<p>Durée main d'oeuvre: <?php echo e($reparation->duree_main_oeuvre); ?></p>

<a href="<?php echo e(route('reparations.index')); ?>">Retour à la liste</a>

<?php $__env->stopSection(); ?>

<?php echo $__env->make('templates.layout', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\laragon\www\garage-app\resources\views/details/repdetail.blade.php ENDPATH**/ ?>