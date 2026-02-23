

<?php $__env->startSection('content'); ?>

<h2>Modifier la réparation</h2>

<?php if($errors->any()): ?>
    <div style="color:red">
        <ul>
            <?php $__currentLoopData = $errors->all(); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $error): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                <li><?php echo e($error); ?></li>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
        </ul>
    </div>
<?php endif; ?>

<form action="<?php echo e(route('reparations.update', ['reparation' => $reparation])); ?>" method="post">
    <?php echo csrf_field(); ?>
    <?php echo method_field('PUT'); ?>

    <div>
        <label for="technicien_id">Technicien</label>
        <select name="technicien_id" id="technicien_id">
            <option value="">-- Sélectionnez --</option>
            <?php $__currentLoopData = $techniciens; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $t): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                <option value="<?php echo e($t->id); ?>" <?php echo e(old('technicien_id', $reparation->technicien_id) == $t->id ? 'selected' : ''); ?>><?php echo e($t->nom); ?> <?php echo e($t->prenom); ?></option>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
        </select>
        <?php $__errorArgs = ['technicien_id'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?><div style="color:red"><?php echo e($message); ?></div><?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
    </div>

    <div>
        <label for="vehicule_id">Véhicule</label>
        <select name="vehicule_id" id="vehicule_id">
            <option value="">-- Sélectionnez --</option>
            <?php $__currentLoopData = $vehicules; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $v): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                <option value="<?php echo e($v->id); ?>" <?php echo e(old('vehicule_id', $reparation->vehicule_id) == $v->id ? 'selected' : ''); ?>><?php echo e($v->marque); ?> - <?php echo e($v->immatriculation); ?></option>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
        </select>
        <?php $__errorArgs = ['vehicule_id'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?><div style="color:red"><?php echo e($message); ?></div><?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
    </div>

    <div>
        <label for="objet_reparation">Objet / Description</label>
        <textarea name="objet_reparation" id="objet_reparation"><?php echo e(old('objet_reparation', $reparation->objet_reparation)); ?></textarea>
        <?php $__errorArgs = ['objet_reparation'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?><div style="color:red"><?php echo e($message); ?></div><?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
    </div>

    <div>
        <label for="date">Date</label>
        <input type="date" name="date" id="date" value="<?php echo e(old('date', $reparation->date)); ?>">
        <?php $__errorArgs = ['date'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?><div style="color:red"><?php echo e($message); ?></div><?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
    </div>

    <div>
        <label for="duree_main_oeuvre">Durée main d'oeuvre (heures)</label>
        <input type="number" name="duree_main_oeuvre" id="duree_main_oeuvre" value="<?php echo e(old('duree_main_oeuvre', $reparation->duree_main_oeuvre)); ?>">
    </div>

    <button type="submit">Enregistrer</button>
    <a href="<?php echo e(route('reparations.index')); ?>">Annuler</a>
</form>

<?php $__env->stopSection(); ?>

<?php echo $__env->make('templates.layout', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\laragon\www\garage-app\resources\views/edition/repedit.blade.php ENDPATH**/ ?>