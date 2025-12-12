

<?php $__env->startSection('title', 'Tous les bons'); ?>

<?php $__env->startSection('content'); ?>
    <div class="d-flex justify-content-between align-items-center">
        <h1><?php echo $__env->yieldContent('title'); ?></h1>
        <a href="<?php echo e(route('chef.bons.create')); ?>" class="btn btn-primary">Ajouter un type de bien</a>
    </div>
    <div class="panel panel-primary">
        <div class="panel-heading">Liste d'ajout des biens</div>
        <div class="panel-body">
            <table class=" table table-striped">
            <thead>
                <tr>
                    <th>Type du bien</th>
                    <th>Nombre</th>
                    <th class="text-end">Actions</th>
                </tr>
            </thead>
            <?php $__currentLoopData = $type_biens; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $type_bien): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                <tbody>
                    <td><?php echo e($type_bien->nom); ?></td>
                    <td><?php echo e($type_bien->nombre); ?></td>
                    <td>
                        <div class="d-flex gap-2  w-100 justify-content-end">
                            <a href="<?php echo e(route('chef.bons.edit', $type_bien->id)); ?>" class="btn btn-primary">Editer</a>
                            <form action="<?php echo e(route('chef.bons.destroy', $type_bien->id)); ?>" method="post">
                                <?php echo csrf_field(); ?>
                                <?php echo method_field("delete"); ?>
                                <button class="btn btn-danger">Supprimer</button>
                            </form>
                        </div>
                    </td>
                </tbody>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
        </table>
        </div>
    </div>
    <div class="container mt-3">
        <form action="<?php echo e(route('chef.bons.validate')); ?>" method="post">
            <?php echo csrf_field(); ?> 
            <button class="btn btn-warning">Valider tout</button>
        </form>
    </div>
    <div class="container mt-5">
        <?php echo e($type_biens->links()); ?>

    </div>
<?php $__env->stopSection(); ?>
<?php echo $__env->make('chef.bons', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH C:\Users\guyax\OneDrive\Bureau\GestionParc\resources\views/chef/bons/index.blade.php ENDPATH**/ ?>