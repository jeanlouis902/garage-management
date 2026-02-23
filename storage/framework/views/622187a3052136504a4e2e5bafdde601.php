

<?php $__env->startSection('content'); ?>

<h2>Modifier le véhicule</h2>

<?php if($errors->any()): ?>
    <div style="color: red;">
        <ul>
            <?php $__currentLoopData = $errors->all(); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $error): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                <li><?php echo e($error); ?></li>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
        </ul>
    </div>
<?php endif; ?>

<form action="<?php echo e(route('vehicules.update', ['vehicule' => $vehicule])); ?>" method="post">
    <?php echo csrf_field(); ?>
    <?php echo method_field('PUT'); ?>

    <div>
        <label for="immatriculation">Immatriculation</label>
        <input type="text" name="immatriculation" id="immatriculation" value="<?php echo e(old('immatriculation', $vehicule->immatriculation)); ?>">
        <?php $__errorArgs = ['immatriculation'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?><div style="color:red"><?php echo e($message); ?></div><?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
    </div>

    <div>
        <label for="marque">Marque</label>
        <input type="text" name="marque" id="marque" value="<?php echo e(old('marque', $vehicule->marque)); ?>">
        <?php $__errorArgs = ['marque'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?><div style="color:red"><?php echo e($message); ?></div><?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
    </div>

    <div>
        <label for="modele">Modèle</label>
        <input type="text" name="modele" id="modele" value="<?php echo e(old('modele', $vehicule->modele)); ?>">
        <?php $__errorArgs = ['modele'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?><div style="color:red"><?php echo e($message); ?></div><?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
    </div>

    <div>
        <label for="couleur">Couleur</label>
        <input type="text" name="couleur" id="couleur" value="<?php echo e(old('couleur', $vehicule->couleur)); ?>">
    </div>

    <div>
        <label for="annee">Année</label>
        <input type="number" name="annee" id="annee" value="<?php echo e(old('annee', $vehicule->annee)); ?>">
    </div>

    <div>
        <label for="kilometrage">Kilométrage</label>
        <input type="number" name="kilometrage" id="kilometrage" value="<?php echo e(old('kilometrage', $vehicule->kilometrage)); ?>">
    </div>

    <div>
        <label for="carrosserie">Carrosserie</label>
        <input type="text" name="carrosserie" id="carrosserie" value="<?php echo e(old('carrosserie', $vehicule->carrosserie)); ?>">
    </div>

    <div>
        <label for="energie">Energie</label>
        <input type="text" name="energie" id="energie" value="<?php echo e(old('energie', $vehicule->energie)); ?>">
    </div>

    <div>
        <label for="boite">Boîte</label>
        <input type="text" name="boite" id="boite" value="<?php echo e(old('boite', $vehicule->boite)); ?>">
    </div>

    <button type="submit">Enregistrer</button>
    <a href="<?php echo e(route('vehicules.index')); ?>">Annuler</a>
</form>

<?php $__env->stopSection(); ?>

<?php echo $__env->make('templates.layout', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\laragon\www\garage-app\resources\views/edition/vehedit.blade.php ENDPATH**/ ?>