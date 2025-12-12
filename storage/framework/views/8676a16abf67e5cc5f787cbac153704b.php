

<?php $__env->startSection('title', $panne->exists ? 'Mettre à jour une panne':'Signaler une panne'); ?>

<?php $__env->startSection('content'); ?>
    <div class="container">
        <h1><?php echo $__env->yieldContent('title'); ?></h1>
        <form action="<?php echo e(route($panne->exits ? 'maintenancier.panne.update':'maintenancier.panne.store', $panne)); ?>" method="post">
            <?php echo csrf_field(); ?> 
            <div class="form-group">
                <label for="description">Le bien</label>
                <select name="bien_id" class="form-control">
                    <?php $__currentLoopData = $biens; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $bien): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <option value="<?php echo e($bien->id); ?>"><?php echo e($bien->marque); ?></option>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                </select>
            </div>

            <div class="form-group">
                <label for="description">Description</label>
                <input type="text" name="description" class="form-control" value="<?php echo e($panne->description); ?>">
            </div>

            <div class="form-group">
                <label for="date_signalement">Date de signalement</label>
                <input type="date" name="date_signalement" class="form-control" value="<?php echo e($panne->date_signalement); ?>">
            </div>

            <div class="form-group">
                <label for="type_id">Type de bien</label>
                <select name="type_id" class="form-control">
                    <option value="">Votre choix</option>
                    <?php $__currentLoopData = $type_biens; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $type_bien): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <option value="<?php echo e($type_bien->id); ?>" <?php echo e($type_bien->type_id = $type_bien ? 'selected': ''); ?>><?php echo e($type_bien->nom); ?></option>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                </select>
            </div>

            <div class="form-group">
                <label for="etat">etat</label>
                <select name="etat" class="form-control">
                    <option value="">Votre choix</option>
                    <option value="0" <?php echo e('etat' == 0 ? 'selected': ''); ?>>0</option>
                    <option value="1" <?php echo e('etat' == 1 ? 'selected': ''); ?>>1</option>
                </select>
            </div>

            <div class="container mt-5">
                <button class="btn btn-primary">
                    <?php if($panne->exists): ?>
                        Mettre à jour
                    <?php else: ?> 
                        Signaler 
                    <?php endif; ?> 
                </button>
            </div>
        </form>

        <div class="container mt-3">
            <a href="<?php echo e(route('maintenancier.panne.index')); ?>" class="btn btn-secondary">Retour</a>
        </div>
    </div>
<?php $__env->stopSection(); ?>
<?php echo $__env->make('maintenancier.maintenancier', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH C:\Users\guyax\OneDrive\Bureau\GestionParc\resources\views/maintenancier/panne/form.blade.php ENDPATH**/ ?>