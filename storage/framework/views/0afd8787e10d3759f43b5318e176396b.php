

<?php $__env->startSection('title', 'Toutes les affectations'); ?>

<?php $__env->startSection('content'); ?>
    <div class="d-flex justify-content-between align-items-center">
        <h1><?php echo $__env->yieldContent('title'); ?></h1>
        <a href="<?php echo e(route('admin.affectationbiens.create')); ?>" class="btn btn-primary">Effectuer une affectation</a>
    </div>
    <div class="panel panel-primary">
        <div class="panel-heading">Liste</div>
        <div class="panel-body">

        <table class=" table table-striped">
        <thead>
            <tr>
                <th>Nom utilisateur</th>
                <th>Marque du biens</th>
                <th class="text-end">Actions</th>
            </tr>
        </thead>
        <?php $__currentLoopData = $affectationbiens; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $affectationbien): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
            <tbody>
                <td><?php echo e($affectationbien->user->nom); ?></td>
                <td><?php echo e($affectationbien->bien->marque); ?></td>
                <td>
                    <div class="d-flex gap-2  w-100 justify-content-end">
                        <a href="<?php echo e(route('admin.affectationbiens.edit', $affectationbien->id)); ?>" class="btn btn-primary">Editer</a>
                        <form action="<?php echo e(route('admin.affectationbiens.destroy', $affectationbien->id)); ?>" method="post">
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

   

    <?php echo e($affectationbiens->links()); ?>

<?php $__env->stopSection(); ?>
<?php echo $__env->make('admin.admin', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH C:\Users\guyax\OneDrive\Bureau\GestionParc\resources\views/admin/affectation/index.blade.php ENDPATH**/ ?>