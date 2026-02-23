

<?php $__env->startSection('content'); ?>

<div class="container">
    <div class="card">
        <div class="flex items-center justify-between mb-3">
            <h2 class="text-xl font-semibold">Liste des réparations</h2>
            <a href="<?php echo e(route('reparations.create')); ?>" class="btn btn-primary">➕ Ajouter une réparation</a>
        </div>

        <?php if(session('success')): ?>
            <div class="mb-3 text-success"><?php echo e(session('success')); ?></div>
        <?php endif; ?>

        <div class="overflow-x-auto">
            <table class="min-w-full">
                <thead>
                    <tr>
                        <th class="text-left text-sm text-muted px-3 py-2">Technicien</th>
                        <th class="text-left text-sm text-muted px-3 py-2">Véhicule</th>
                        <th class="text-left text-sm text-muted px-3 py-2">Objet</th>
                        <th class="text-left text-sm text-muted px-3 py-2">Date</th>
                        <th class="text-left text-sm text-muted px-3 py-2">Durée (h)</th>
                        <th class="text-left text-sm text-muted px-3 py-2">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php $__empty_1 = true; $__currentLoopData = $reparations; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $rep): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                        <tr class="hover:bg-gray-50">
                            <td class="px-3 py-3"><?php echo e($rep->technicien_id); ?></td>
                            <td class="px-3 py-3"><?php echo e($rep->vehicule_id); ?></td>
                            <td class="px-3 py-3"><?php echo e($rep->objet_reparation); ?></td>
                            <td class="px-3 py-3"><?php echo e($rep->date); ?></td>
                            <td class="px-3 py-3"><?php echo e($rep->duree_main_oeuvre); ?></td>
                            <td class="px-3 py-3">
                                <a href="<?php echo e(route('reparations.show', ['reparation' => $rep])); ?>" class="btn btn-secondary mr-2">Voir</a>
                                <a href="<?php echo e(route('reparations.edit', ['reparation' => $rep])); ?>" class="btn">Modifier</a>
                            </td>
                        </tr>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                        <tr>
                            <td colspan="6" class="px-3 py-3">Aucune réparation.</td>
                        </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<?php $__env->stopSection(); ?>

<?php echo $__env->make('templates.layout', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\laragon\www\garage-app\resources\views/listes/replist.blade.php ENDPATH**/ ?>