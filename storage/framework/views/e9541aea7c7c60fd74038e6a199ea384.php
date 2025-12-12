

<?php $__env->startSection('title', $type_bien->exists ? 'Modifier le type de bien':'Ajouter un type de bien'); ?>

<?php $__env->startSection('content'); ?>
    <h1><?php echo $__env->yieldContent('title'); ?></h1>
    <div class="container">
        <form action="<?php echo e(route($type_bien->exists ? 'chef.bons.update' : 'chef.bons.store', $type_bien)); ?>" method="post">
            <?php echo csrf_field(); ?> 
            <?php echo method_field($type_bien->exists ? 'put' : 'post'); ?>

            <div class="form-group">
                <label for="nom">Nom</label>
                <input type="text" name="nom" value="<?php echo e($type_bien->nom); ?>" placeholder="Type du bien" class="form-control">
            </div>

            <div class="form-group">
                <label for="nombre">Nombre</label>
                <input type="number" name="nombre" value="<?php echo e($type_bien->nombre); ?>" placeholder="Nombre du type de bien à enregistrer" class="form-control">
            </div>

            <div class="container mt-5">
                <button class="btn btn-primary">
                    <?php if($type_bien->exists): ?>
                        Modifier
                    <?php else: ?>
                        Ajouter
                    <?php endif; ?>
                </button>
            </div>
        </form>
        <div class="container mt-2">
            <a href="<?php echo e(route('chef.bons.index')); ?>" class="btn btn-secondary">Retour</a>
        </div>
    </div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('chef.bons', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH C:\Users\guyax\OneDrive\Bureau\GestionParc\resources\views/chef/bons/form.blade.php ENDPATH**/ ?>