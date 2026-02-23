

<?php $__env->startSection('content'); ?>
<h2>Listes de nos Techniciens</h2>
<table style>
 
  <tr>
    <th>Nom</th>
    <th>Prenoms</th>
    <th>Action</th>
  </tr>
  <?php $__currentLoopData = $techniciens; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $tech): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
  <tr>
    <td><?php echo e($tech->nom); ?></td>
    <td><?php echo e($tech->prenom); ?></td>
    <td>
        <button type="button"><a href="<?php echo e(route('techniciens.show', ['technicien' =>$tech])); ?>"><img src="<?php echo e(asset('assets/img/show-svgrepo-com.svg')); ?>" alt="" width="20px" height="20px">show</a>
</button>
        <a href="<?php echo e(route('techniciens.edit', ['technicien' =>$tech])); ?>">edit</a>

         
    </td>
  </tr>
  <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
  
</table>
     

<?php $__env->stopSection(); ?>
<?php echo $__env->make('templates.layout', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\laragon\www\garage-app\resources\views/listes/techlist.blade.php ENDPATH**/ ?>