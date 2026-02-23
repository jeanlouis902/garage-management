

<?php $__env->startSection('content'); ?>

<div class="container">
	<div class="card">
		<div class="mb-3">
			<h2 class="text-xl font-semibold">Détail du Technicien</h2>
		</div>

		<div class="grid grid-cols-1 gap-3">
			<div><span class="text-muted">Nom :</span> <strong><?php echo e($technicien->nom); ?></strong></div>
			<div><span class="text-muted">Prénoms :</span> <strong><?php echo e($technicien->prenom); ?></strong></div>
			<div><span class="text-muted">Spécialité :</span> <strong><?php echo e($technicien->specialite); ?></strong></div>
		</div>

		<div class="mt-4">
			<a href="<?php echo e(route('techniciens.index')); ?>" class="btn">Retour à la liste</a>
		</div>
	</div>
</div>

<?php $__env->stopSection(); ?>
<?php echo $__env->make('templates.layout', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\laragon\www\garage-app\resources\views/details/techdetail.blade.php ENDPATH**/ ?>