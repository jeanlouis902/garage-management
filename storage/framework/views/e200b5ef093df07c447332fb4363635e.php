

<?php $__env->startSection('content'); ?>

<div class="container">
    <div class="card">
        <div class="flex items-center justify-between mb-3">
            <h2 class="text-xl font-semibold">Liste des véhicules</h2>
            <a href="<?php echo e(route('vehicules.create')); ?>" class="btn btn-primary">➕ Ajouter un véhicule</a>
        </div>

        <?php if(session('success')): ?>
            <div class="mb-3 text-success"><?php echo e(session('success')); ?></div>
        <?php endif; ?>

        <div class="overflow-x-auto">
            <table class="min-w-full">
                <thead>
                    <tr>
                        <th class="text-left text-sm text-muted px-3 py-2">Marque</th>
                        <th class="text-left text-sm text-muted px-3 py-2">Modèle</th>
                        <th class="text-left text-sm text-muted px-3 py-2">Immatriculation</th>
                        <th class="text-left text-sm text-muted px-3 py-2">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php $__empty_1 = true; $__currentLoopData = $vehicules; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $veh): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                        <tr class="hover:bg-gray-50">
                            <td class="px-3 py-3"><?php echo e($veh->marque); ?></td>
                            <td class="px-3 py-3"><?php echo e($veh->modele); ?></td>
                            <td class="px-3 py-3"><?php echo e($veh->immatriculation); ?></td>
                            <td class="px-3 py-3">
                                <a href="<?php echo e(route('vehicules.show', ['vehicule' => $veh])); ?>" class="btn btn-secondary mr-2">Voir</a>
                                <a href="<?php echo e(route('vehicules.edit', ['vehicule' => $veh])); ?>" class="btn">Modifier</a>
                            </td>
                        </tr>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                        <tr>
                            <td colspan="4" class="px-3 py-3">Aucun véhicule enregistré.</td>
                        </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<?php $__env->stopSection(); ?>

<?php echo $__env->make('templates.layout', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\laragon\www\garage-app\resources\views/listes/vehlist.blade.php ENDPATH**/ ?>