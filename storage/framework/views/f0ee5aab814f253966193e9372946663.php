

<?php $__env->startSection('title', 'Consultant page'); ?>

<?php $__env->startSection('content'); ?>
<div class="d-flex justify-content-between align-items-center">
        <h1><?php echo $__env->yieldContent('title'); ?></h1>
    </div>
    <div class="panel panel-primary">
        <div class="panel-heading"><?php echo $__env->yieldContent('title'); ?></div>
        <div class="panel-body">
                <table class=" table table-striped">
                <thead>
                    <tr>
                        <th>Utilisateur</th>
                        <th>Marque du bien</th>
                        <th>Direction</th>
                        <th>Sous direction</th>
                        <th>Service</th>
                    </tr>
                </thead>
                <?php $__currentLoopData = $affectations; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $affectation): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <tbody>
                        <td><?php echo e($affectation->user->nom); ?></td>
                        <td><?php echo e($affectation->bien->marque); ?></td>
                        <td><?php echo e($affectation->user->direction); ?></td>
                        <td><?php echo e($affectation->user->sous_direction); ?></td>
                        <td><?php echo e($affectation->user->service); ?></td>
                        <td>
                            <div class="d-flex gap-2 w-100 justify-content-end">
                                <a href="<?php echo e(route('admin.affectations.edit', $affectation)); ?>" class="btn btn-primary">Editer</a>
                            </div>
                        </td>
                    </tbody>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            </table>
        </div>
    </div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('consultant.consultant', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH C:\Users\guyax\OneDrive\Bureau\GestionParc\resources\views/consultant/vue.blade.php ENDPATH**/ ?>