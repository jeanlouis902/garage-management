<div>
    <label for="nom">Nom :</label><br>
    <input type="text" name="nom" id="nom" value="<?php echo e(old('nom', $technicien->nom ?? '')); ?>" required>
    <?php $__errorArgs = ['nom'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?><div style="color:red"><?php echo e($message); ?></div><?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
</div>

<div style="margin-top:8px">
    <label for="prenom">Prenom :</label><br>
    <input type="text" name="prenom" id="prenom" value="<?php echo e(old('prenom', ($technicien->prenom) ?? '')); ?>">
    <?php $__errorArgs = ['prenom'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?><div style="color:red"><?php echo e($message); ?></div><?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
</div>

<div style="margin-top:8px">
    <label for="specialite"></label>
    <select class="form-select" name="specialite" id="specialite" aria-label="Default select example">
            <option selected>--</option>
            <option value="Technicien mécanicien automobile">Technicien mécanicien automobile</option>
            <option value="Technicien polyvalent" <?php echo e(old('specialite', $technicien->specialite ?? '') == 'Technicien polyvalent' ? 'selected' : ''); ?>>Technicien polyvalent</option>
            <option value="Technicien en carrosserie" <?php echo e(old('specialite', $technicien->specialite ?? '') == 'Technicien en carrosserie' ? 'selected' : ''); ?>>Technicien en carrosserie</option>
            <option value="Technicien en électricité" <?php echo e(old('specialite', $technicien->specialite ?? '') == 'Technicien en électricité' ? 'selected' : ''); ?>>Technicien en électricité</option>
            <option value="Technicien en pneumatique" <?php echo e(old('specialite', $technicien->specialite ?? '') == 'Technicien en pneumatique' ? 'selected' : ''); ?>>Technicien en pneumatique</option>
        </select>
    <?php $__errorArgs = ['specialite'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?><div style="color:red"><?php echo e($message); ?></div><?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
</div>

<div style="margin-top:12px">
    <button type="submit"><?php echo e($buttonText ?? 'Save'); ?></button>
</div>


<?php /**PATH C:\laragon\www\garage-app\resources\views/edition/formt.blade.php ENDPATH**/ ?>