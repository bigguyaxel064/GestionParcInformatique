

<?php $__env->startSection('content'); ?>
<div class="container">
    <h1>Modifier l'Affectation</h1>

    <form action="<?php echo e(route('admin.affectations.update', $affectation->id)); ?>" method="POST">
        <?php echo csrf_field(); ?>
        <div class="form-group">
            <label for="user_id">Utilisateur</label>
            <select name="user_id" class="form-control">
                <?php $__currentLoopData = $users; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $user): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <option value="<?php echo e($user->id); ?>" <?php echo e($affectation->user_id == $user->id ? 'selected': ''); ?>><?php echo e($user->nom); ?></option>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            </select>
        </div>

        <div class="form-group">
            <label for="bien_id">Bien</label>
            <select name="bien_id" class="form-control">
                <?php $__currentLoopData = $biens; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $bien): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <option value="<?php echo e($bien->id); ?>" <?php echo e($affectation->bien_id == $bien->id ? 'selected' : ''); ?>><?php echo e($bien->marque); ?></option>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            </select>
        </div>

        <div class="form-group">
            <label for="user_id">Direction</label>
            <select name="user_id" class="form-control">
                <?php $__currentLoopData = $users; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $user): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <option value="<?php echo e($user->id); ?>"  <?php echo e($affectation->user_id == $user->id ? 'selected': ''); ?>><?php echo e($user->direction); ?></option>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            </select>
        </div>

        <div class="form-group">
            <label for="user_id">Sous-Direction</label>
            <select name="user_id" class="form-control">
                <?php $__currentLoopData = $users; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $user): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <option value="<?php echo e($user->sous_direction); ?>" <?php echo e($affectation->user_id == $user->id ? 'selected':''); ?>><?php echo e($user->sous_direction); ?></option>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            </select>
        </div>

        <div class="form-group">
            <label for="user_id">Service</label>
            <select name="user_id" class="form-control">
                <?php $__currentLoopData = $users; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $user): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <option value="<?php echo e($user->service); ?>"  <?php echo e($affectation->user_id == $user->id ? 'selected':''); ?>> <?php echo e($user-> service); ?></option>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            </select>
        </div>

        <button type="submit" class="btn btn-primary">Mettre à jour</button>

        <div class="container mt-3">
            <a href="<?php echo e(route('admin.affectations.index')); ?>" class="btn btn-secondary">Retour</a>
        </div>
    </form>
</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('admin.admin', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH C:\Users\guyax\OneDrive\Bureau\GestionParc\resources\views/admin/affectations/edit.blade.php ENDPATH**/ ?>