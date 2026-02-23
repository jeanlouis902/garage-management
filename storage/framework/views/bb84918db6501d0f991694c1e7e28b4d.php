

<?php $__env->startSection('content'); ?>

<div class="container">
    <div class="card">
        <h2 class="text-xl font-semibold mb-3">Ajouter un technicien</h2>

        <form action="<?php echo e(route('techniciens.store')); ?>" method="post">
            <?php echo csrf_field(); ?>
            <div class="form-row">
                <label for="nom">Nom</label>
                <input type="text" name="nom" id="nom" placeholder="votre nom" value="<?php echo e(old('nom')); ?>">
                <?php $__errorArgs = ['nom'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?><div class="text-danger"><?php echo e($message); ?></div><?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
            </div>

            <div class="form-row">
                <label for="prenom">Prénom</label>
                <input type="text" name="prenom" id="prenom" placeholder="votre prénom" value="<?php echo e(old('prenom')); ?>">
                <?php $__errorArgs = ['prenom'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?><div class="text-danger"><?php echo e($message); ?></div><?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
            </div>

            <div class="form-row">
                <label for="specialite">Spécialité</label>
                <select name="specialite" id="specialite">
                        <option value="">-- Sélectionnez --</option>
                        <option value="Technicien mécanicien automobile">Technicien mécanicien automobile</option>
                        <option value="Technicien polyvalent">Technicien polyvalent</option>
                        <option value="Technicien en carrosserie">Technicien en carrosserie</option>
                        <option value="Technicien en électricité">Technicien en électricité</option>
                        <option value="Technicien en pneumatique">Technicien en pneumatique</option>
                </select>
                <?php $__errorArgs = ['specialite'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?><div class="text-danger"><?php echo e($message); ?></div><?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
            </div>

            <div class="mt-4">
                <button type="submit" class="btn btn-primary">Valider</button>
            </div>
        </form>
    </div>
</div>

<?php $__env->stopSection(); ?>
<?php echo $__env->make('templates.layout', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\laragon\www\garage-app\resources\views/technicienVehicule/technicien.blade.php ENDPATH**/ ?>