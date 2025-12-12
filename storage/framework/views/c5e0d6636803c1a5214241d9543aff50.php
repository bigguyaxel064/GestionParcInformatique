

<?php $__env->startSection('title', 'Tous les biens'); ?>

<?php $__env->startSection('content'); ?>
    <div class="d-flex justify-content-between align-items-center">
        <h1><?php echo $__env->yieldContent('title'); ?></h1>
        <a href="<?php echo e(route('maintenancier.biens.create')); ?>" class="btn btn-primary">Ajouter un bien </a>
    </div>
    <div class="panel panel-primary">
        <div class="panel-heading"></div>
        <div class="panel-body">
            <table class=" table table-striped">
            <thead>
                <tr>
                    <th>Type du bien</th>
                    <th>Marque</th>
                    <th>Modèle</th>
                    <th>Numéro série</th>
                    <th class="text-end">Actions</th>
                </tr>
            </thead>
            <?php $__currentLoopData = $biens; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $bien): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                <tbody>
                    <td><?php echo e($bien->typebien->nom); ?></td>
                    <td><?php echo e($bien->marque); ?></td>
                    <td><?php echo e($bien->modele); ?></td>
                    <td><?php echo e($bien->num_serie); ?></td>
                    <td>
                        <div class="d-flex gap-2  w-100 justify-content-end">
                            <a href="<?php echo e(route('maintenancier.biens.edit', $bien)); ?>" class="btn btn-primary">Editer</a>
                            <form action="<?php echo e(route('maintenancier.biens.destroy', $bien)); ?>" method="post">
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
    <?php echo e($biens->links()); ?>

<?php $__env->stopSection(); ?>
<?php echo $__env->make('maintenancier.maintenancier', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH C:\Users\guyax\OneDrive\Bureau\GestionParc\resources\views/maintenancier/biens/index.blade.php ENDPATH**/ ?>