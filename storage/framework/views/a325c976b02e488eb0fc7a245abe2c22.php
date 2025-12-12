

<?php $__env->startSection('title', $affectation->exists ? 'Modifier une affectation':'Créer une affectation'); ?>

<?php $__env->startSection('content'); ?>
    <div class="container">
        <form action="<?php echo e(route($affectation->exists ? 'maintenancier.affectations.update':'maintenancier.affectations.store', $affectation)); ?>" method="post">
            <?php echo csrf_field(); ?> 
            <?php echo method_field($affectation->exists ? 'put':'post'); ?>
            
            <div class="form-group">
                <label for="user_id">Nom d'utilisateur</label>
                <select name="user_id" class="form-control">
                    <option value="">---Votre choix---</option>
                    <?php $__currentLoopData = $users; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $user): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <option value="<?php echo e($user->id); ?>" <?php echo e($user->user_id = $user ? 'selected': ''); ?>><?php echo e($user->nom); ?></option>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                </select>
            </div>

            <div class="form-group">
                <label for="bien_id">Marque du bien</label>
                <select name="bien_id" class="form-control">
                    <option value="">---Votre choix---</option>
                    <?php $__currentLoopData = $biens; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $bien): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <option value="<?php echo e($bien->id); ?>" <?php echo e($bien->bien_id = $bien ? 'selected': ''); ?>><?php echo e($bien->marque); ?></option>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                </select>
            </div>

            <div class="form-group">
                <label for="user_id">Direction</label>
                <select name="user_id" class="form-control">
                    <option value="">---Votre choix---</option>
                    <?php $__currentLoopData = $users; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $user): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <option value="<?php echo e($user->id); ?>" <?php echo e($user->user_id =  $user ? 'selected': ''); ?>><?php echo e($user->direction); ?></option>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                </select>
            </div>

            <div class="form-group">
                <label for="user_id">Sous-Direction</label>
                <select name="user_id" class="form-control">
                    <option value="">---Votre choix---</option>
                    <?php $__currentLoopData = $users; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $user): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <option value="<?php echo e($user->id); ?>" <?php echo e($user->user_id = $user ? 'selected': ''); ?> ><?php echo e($user->sous_direction); ?></option>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                </select>
            </div>

            <div class="form-group">
                <label for="user_id">Service</label>
                <select name="user_id" class="form-control">
                    <option value="">---Votre choix---</option>
                    <?php $__currentLoopData = $users; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $user): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <option value="<?php echo e($user->id); ?>" <?php echo e($user->user_id = $user ? 'selected': ''); ?>><?php echo e($user->service); ?></option>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                </select>
            </div>

            <div class="container mt-5">
                <button class="btn btn-primary">
                    <?php if($affectation->exists): ?>
                        Modifier 
                    <?php else: ?>
                        Créer 
                    <?php endif; ?>
                </button>
            </div>

        </form>

        <div class="container mt-3">
            <a href="<?php echo e(route('maintenancier.affectations.index')); ?>" class="btn btn-warning">Retour</a>
        </div>
    </div>
<?php $__env->stopSection(); ?>
<?php echo $__env->make('maintenancier.maintenancier', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH C:\Users\guyax\OneDrive\Bureau\GestionParc\resources\views/maintenancier/affectations/form.blade.php ENDPATH**/ ?>