

<?php $__env->startSection('title', 'Toutes les affectations'); ?>

<?php $__env->startSection('content'); ?>
<div class="d-flex justify-content-between align-items-center">
    <h1><?php echo $__env->yieldContent('title'); ?></h1>
</div>

<div class="panel panel-primary">
    <div class="panel-heading"></div>
    <div class="panel-body">
        <table class="table table-striped">
            <thead>
                <tr>
                    <th>Utilisateur</th>
                    <th>Marque du bien</th>
                    <th>Type de bien</th>
                    <th>Direction</th>
                    <th>Sous direction</th>
                    <th>Service</th>
                    <th class="text-end">Actions</th>
                    <th>Etat du bien</th>
                    <th>Etat du bien après intervention</th>
                </tr>
            </thead>
            <?php $__currentLoopData = $affectations; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $affectation): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
            <tbody>
                <td><?php echo e($affectation->user->nom); ?></td>
                <td><?php echo e($affectation->bien->marque); ?></td>
                <td><?php echo e($affectation->bien->typebien->nom); ?></td>
                <td><?php echo e($affectation->user->direction); ?></td>
                <td><?php echo e($affectation->user->sous_direction); ?></td>
                <td><?php echo e($affectation->user->service); ?></td>
                <td class="text-end">
                    <a href="<?php echo e(route('consultant.form')); ?>" class="btn btn-danger">Signaler une panne</a>
                </td>
                <td>
                   <?php if($affectation->panne): ?>
                        <?php echo e($affectation->panne ?($affectation->panne->etat == 0 ? 'En panne':'Plus de panne') : 'Aucune panne signalée'); ?>

                    <?php else: ?>
                        Pas de panne signalée 
                    <?php endif; ?>
                </td>
                <td>
                    <?php if($affectation->panne && $affectation->panne->intervention): ?>
                        <?php echo e($affectation->panne->intervention->panne->etat == 0  ? 'Non résolue':'Résolue'); ?>

                    <?php else: ?> 
                        Pas encore d'intervention 
                    <?php endif; ?>
                </td>
            </tbody>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
        </table>
    </div>
</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('consultant.consultant', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH C:\Users\guyax\OneDrive\Bureau\GestionParc\resources\views/consultant/affectations.blade.php ENDPATH**/ ?>