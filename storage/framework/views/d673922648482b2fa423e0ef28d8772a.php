

<?php $__env->startSection('title', 'Toutes les interventions'); ?>

<?php $__env->startSection('content'); ?>
    <div class="d-flex justify-content-between align-items-center">
        <h1><?php echo $__env->yieldContent('title'); ?></h1>
        <a href="<?php echo e(route('maintenancier.intervention.create')); ?>" class="btn btn-primary">Noter une intervention</a>
    </div>
    <div class="panel panel-primary">
        <div class="panel-heading">Liste des interventions</div>
        <div class="panel-body">
            <table class=" table table-striped">
            <thead>
                <tr>
                    <th>Type de bien</th>
                    <th>Marque du bien</th>
                    <th>Etat</th>
                    <th class="text-end">Actions</th>
                </tr>
            </thead>
            <?php $__currentLoopData = $interventions; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $intervention): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                <tbody>
                    <td><?php echo e($intervention->typebien->nom); ?></td>
                    <td><?php echo e($intervention->bien->marque); ?></td>
                    <td><?php echo e($intervention->panne->etat); ?></td>
                    <td>
                        <div class="d-flex gap-2  w-100 justify-content-end">
                            <a href="<?php echo e(route('maintenancier.intervention.edit', $intervention)); ?>" class="btn btn-primary">Editer</a>
                            <form action="<?php echo e(route('maintenancier.intervention.destroy', $intervention)); ?>" method="post">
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
    <?php echo e($interventions->links()); ?>

<?php $__env->stopSection(); ?>
<?php echo $__env->make('maintenancier.maintenancier', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH C:\Users\guyax\OneDrive\Bureau\GestionParc\resources\views/maintenancier/int/index.blade.php ENDPATH**/ ?>