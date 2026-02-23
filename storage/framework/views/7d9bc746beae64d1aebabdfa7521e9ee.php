

<?php $__env->startSection('content'); ?>

<div class="container-fluid">
    <h1>Résultats de recherche</h1>
    
    <?php if(empty($query)): ?>
        <p class="text-muted">Veuillez entrer un terme de recherche.</p>
    <?php else: ?>
        <p>Résultats pour : <strong><?php echo e($query); ?></strong></p>
        
        <?php if($vehicules->isEmpty() && $techniciens->isEmpty() && $reparations->isEmpty()): ?>
            <div class="alert alert-info">Aucun résultat trouvé pour "<?php echo e($query); ?>"</div>
        <?php else: ?>
            <!-- Résultats Véhicules -->
            <?php if(!$vehicules->isEmpty()): ?>
                <div class="card mb-4">
                    <div class="card-header bg-primary text-white">
                        <h5 class="mb-0">Véhicules (<?php echo e($vehicules->count()); ?>)</h5>
                    </div>
                    <div class="card-body">
                        <table class="table table-sm table-hover">
                            <thead>
                                <tr>
                                    <th>Immatriculation</th>
                                    <th>Marque</th>
                                    <th>Modèle</th>
                                    <th>Année</th>
                                    <th>Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php $__currentLoopData = $vehicules; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $vehicule): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                <tr>
                                    <td><?php echo e($vehicule->immatriculation); ?></td>
                                    <td><?php echo e($vehicule->marque); ?></td>
                                    <td><?php echo e($vehicule->modele); ?></td>
                                    <td><?php echo e($vehicule->annee); ?></td>
                                    <td>
                                        <a href="<?php echo e(route('vehicules.show', $vehicule->id)); ?>" class="btn btn-sm btn-info">Voir</a>
                                    </td>
                                </tr>
                                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            <?php endif; ?>

            <!-- Résultats Techniciens -->
            <?php if(!$techniciens->isEmpty()): ?>
                <div class="card mb-4">
                    <div class="card-header bg-success text-white">
                        <h5 class="mb-0">Techniciens (<?php echo e($techniciens->count()); ?>)</h5>
                    </div>
                    <div class="card-body">
                        <table class="table table-sm table-hover">
                            <thead>
                                <tr>
                                    <th>Nom</th>
                                    <th>Prénom</th>
                                    <th>Spécialité</th>
                                    <th>Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php $__currentLoopData = $techniciens; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $technicien): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                <tr>
                                    <td><?php echo e($technicien->nom); ?></td>
                                    <td><?php echo e($technicien->prenom); ?></td>
                                    <td><?php echo e($technicien->specialite); ?></td>
                                    <td>
                                        <a href="<?php echo e(route('techniciens.show', $technicien->id)); ?>" class="btn btn-sm btn-info">Voir</a>
                                    </td>
                                </tr>
                                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            <?php endif; ?>

            <!-- Résultats Réparations -->
            <?php if(!$reparations->isEmpty()): ?>
                <div class="card mb-4">
                    <div class="card-header bg-warning text-white">
                        <h5 class="mb-0">Réparations (<?php echo e($reparations->count()); ?>)</h5>
                    </div>
                    <div class="card-body">
                        <table class="table table-sm table-hover">
                            <thead>
                                <tr>
                                    <th>Objet</th>
                                    <th>Date</th>
                                    <th>Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php $__currentLoopData = $reparations; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $reparation): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                <tr>
                                    <td><?php echo e($reparation->objet_reparation); ?></td>
                                    <td><?php echo e(\Carbon\Carbon::parse($reparation->date)->format('d/m/Y')); ?></td>
                                    <td>
                                        <a href="<?php echo e(route('reparations.show', $reparation->id)); ?>" class="btn btn-sm btn-info">Voir</a>
                                    </td>
                                </tr>
                                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            <?php endif; ?>
        <?php endif; ?>
    <?php endif; ?>
</div>

<?php $__env->stopSection(); ?>

<?php echo $__env->make('templates.layout', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\laragon\www\garage-app\resources\views/search/results.blade.php ENDPATH**/ ?>