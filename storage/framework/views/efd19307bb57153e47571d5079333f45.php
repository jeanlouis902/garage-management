

<?php $__env->startSection('content'); ?>

<div class="container">
	<div class="card">
		<h2 class="text-xl font-semibold mb-3">Détail du Véhicule</h2>

		<div class="grid grid-cols-1 gap-2">
			<div><span class="text-muted">Marque :</span> <strong><?php echo e($vehicule->marque); ?></strong></div>
			<div><span class="text-muted">Modèle :</span> <strong><?php echo e($vehicule->modele); ?></strong></div>
			<div><span class="text-muted">Immatriculation :</span> <strong><?php echo e($vehicule->immatriculation); ?></strong></div>
			<div><span class="text-muted">Couleur :</span> <strong><?php echo e($vehicule->couleur); ?></strong></div>
			<div><span class="text-muted">Année :</span> <strong><?php echo e($vehicule->annee); ?></strong></div>
			<div><span class="text-muted">Kilométrage :</span> <strong><?php echo e($vehicule->kilometrage); ?></strong></div>
			<div><span class="text-muted">Carrosserie :</span> <strong><?php echo e($vehicule->carrosserie); ?></strong></div>
			<div><span class="text-muted">Énergie :</span> <strong><?php echo e($vehicule->energie); ?></strong></div>
			<div><span class="text-muted">Boîte :</span> <strong><?php echo e($vehicule->boite); ?></strong></div>
		</div>

		<div class="mt-4">
			<a href="<?php echo e(route('vehicules.index')); ?>" class="btn">Retour à la liste</a>
		</div>
	</div>
</div>

<?php $__env->stopSection(); ?>
<?php echo $__env->make('templates.layout', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\laragon\www\garage-app\resources\views/details/vehdetail.blade.php ENDPATH**/ ?>