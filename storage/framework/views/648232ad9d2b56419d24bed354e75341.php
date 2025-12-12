

<?php $__env->startSection('title', $affectation->exists ? 'Modifier une affectation' : 'Créer une affectation'); ?>

<?php $__env->startSection('content'); ?>
    <h1><?php echo $__env->yieldContent('title'); ?></h1>
    <form class="vstack gap-2" action="<?php echo e(route($affectation->exists ? 'admin.affectationbiens.update' : 'admin.affectationbiens.store', $affectation)); ?>" method="post">
        <?php echo csrf_field(); ?> 
        <?php echo method_field($affectation->exists ? 'put' : 'post'); ?>

        <div class="row">
            <label for="user">Utilisateur</label>
            <select name="user" id="user" class="form-control">
                <?php $__currentLoopData = $users; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $user): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?> 
                    <option value="<?php echo e($user->id); ?>" <?php echo e($affectation->create_users_id == $user->id ? 'selected' : ''); ?>>
                        <?php echo e($user->nom); ?> <?php echo e($user->prenom); ?>

                    </option>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            </select>
        </div>

        <div class="row">
            <label for="bien">Bien</label>
            <select name="bien" id="bien" class="form-control">
                <?php $__currentLoopData = $biens; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $bien): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?> 
                    <option value="<?php echo e($bien->id); ?>" <?php echo e($affectation->create_biens_id == $bien->id ? 'selected' : ''); ?>>
                        <?php echo e($bien->marque); ?>

                    </option>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            </select>
        </div>

        <button type="submit" class="btn btn-primary">
            <?php echo e($affectation->exists ? 'Mettre à jour' : 'Affecter'); ?>

        </button>
    </form>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('admin.admin', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH C:\Users\guyax\OneDrive\Bureau\GestionParc\resources\views/admin/affectation/form.blade.php ENDPATH**/ ?>