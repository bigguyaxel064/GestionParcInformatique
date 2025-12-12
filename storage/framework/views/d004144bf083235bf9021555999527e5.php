

<?php $__env->startSection('title', 'Toutes les affectations'); ?>

<?php $__env->startSection('content'); ?>
<div class="d-flex justify-content-between align-items-center">
        <h1><?php echo $__env->yieldContent('title'); ?></h1>
        <a href="<?php echo e(route('maintenancier.affectations.create')); ?>" class="btn btn-primary">Créer une affectation</a>
    </div>
    <div class="panel panel-primary">
        <div class="panel-heading"></div>
        <div class="panel-body">
                <table class=" table table-striped">
                <thead>
                    <tr>
                        <th>Nom de l'utilisateur</th>
                        <th>Marque du bien</th>
                        <th>Direction</th>
                        <th>Sous direction</th>
                        <th>Service</th>
                        <th>Date de création</th>
                        <th class="text-end">Actions</th>
                    </tr>
                </thead>
                <?php $__currentLoopData = $affectations; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $affectation): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <tbody>
                        <td><?php echo e($affectation->user->nom); ?></td>
                        <td><?php echo e($affectation->bien->marque); ?></td>
                        <td><?php echo e($affectation->user->direction); ?></td>
                        <td><?php echo e($affectation->user->sous_direction); ?></td>
                        <td><?php echo e($affectation->user->service); ?></td>
                        <td><?php echo e($affectation->created_at); ?></td>
                        <td class="text-end">
                            <div class=" d-flex gap-2 w-100 justify-content-end">
                                <a href="<?php echo e(route('maintenancier.affectations.edit', $affectation->id)); ?>" class="btn btn-primary">Editer</a>
                                <form action="<?php echo e(route('maintenancier.affectations.destroy', $affectation->id)); ?>" method="post">
                                    <?php echo csrf_field(); ?> 
                                    <?php echo method_field('delete'); ?>
                                    <button class="btn btn-danger">Supprimer</button>
                                </form>
                            </div>
                        </td>
                    </tbody>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            </table>
        </div>
    </div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('maintenancier.maintenancier', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH C:\Users\guyax\OneDrive\Bureau\GestionParc\resources\views/maintenancier/affectations/index.blade.php ENDPATH**/ ?>