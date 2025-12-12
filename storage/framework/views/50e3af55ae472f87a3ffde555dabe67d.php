

<?php $__env->startSection('title', 'Toutes les pannes'); ?>

<?php $__env->startSection('content'); ?>
    <div class="container">
        <div class="d-flex justify-content-between align-items-center">
            <h1><?php echo $__env->yieldContent('title'); ?></h1>
            <a href="<?php echo e(route('maintenancier.panne.create')); ?>" class="btn btn-primary">Signaler une panne</a>
        </div>

        <div class="panel panel-primary">
            <div class="panel-heading"></div>
            <div class="panel-body">
            <table class="table table-striped">
                <thead>
                    <tr>
                        <th>Description</th>
                        <th>Date de signalement</th>
                        <th>Marque du bien</th>
                        <th>Modèle du bien</th>
                        <th>Type de bien</th>
                        <th>En panne ?</th>
                        <th>Après intervention</th>
                        <th class="text-end">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php $__currentLoopData = $pannes; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $panne): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <tr>
                        <td><?php echo e($panne->description); ?></td>
                        <td><?php echo e($panne->date_signalement); ?></td>
                        <td><?php echo e($panne->bien->marque); ?></td>
                        <td><?php echo e($panne->bien->modele); ?></td>
                        <td><?php echo e($panne->typebien->nom); ?></td>
                        <td><?php echo e($panne->etat); ?></td>
                        <td><?php echo e($panne->etat == 0 ? 'Non résolue' : 'Résolue'); ?></td>
                        <td>
                            <div class="d-flex gap-2 justify-content-end">
                                <a href="<?php echo e(route('maintenancier.panne.edit', $panne)); ?>" class="btn btn-primary">Modifier</a>
                                <form action="<?php echo e(route('maintenancier.panne.destroy', $panne)); ?>" method="post">
                                    <?php echo csrf_field(); ?>
                                    <?php echo method_field('delete'); ?>
                                    <button class="btn btn-danger">Supprimer</button>
                                </form>
                            </div>
                        </td>
                    </tr>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                </tbody>
            </table>
            </div>
        </div>
    </div>
<?php $__env->stopSection(); ?>
<?php echo $__env->make('maintenancier.maintenancier', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH C:\Users\guyax\OneDrive\Bureau\GestionParc\resources\views/maintenancier/panne/index.blade.php ENDPATH**/ ?>