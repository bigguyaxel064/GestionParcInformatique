

<?php $__env->startSection('title', 'Tous les utilisateurs'); ?>

<?php $__env->startSection('content'); ?>
    <div class="d-flex justify-content-between align-items-center">
        <h1><?php echo $__env->yieldContent('title'); ?></h1>
        <a href="<?php echo e(route('maintenancier.user.create')); ?>" class="btn btn-primary">Ajouter un utilisateur</a>
    </div>
    <div class="panel panel-primary">
        <div class="panel-heading"></div>
        <div class="panel-body">
                <table class=" table table-striped">
                <thead>
                    <tr>
                        <th>Nom</th>
                        <th>Prenom</th>
                        <th>Matricule</th>
                        <th>Numéro téléphone</th>
                        <th class="text-end">Actions</th>
                    </tr>
                </thead>
                <?php $__currentLoopData = $users; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $user): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <tbody>
                        <td><?php echo e($user->nom); ?></td>
                        <td><?php echo e($user->prenom); ?></td>
                        <td><?php echo e($user->matricule); ?></td>
                        <td><?php echo e($user->num_tel); ?></td>
                        <td>
                            <div class="d-flex gap-2  w-100 justify-content-end">
                                <a href="<?php echo e(route('maintenancier.user.edit', $user)); ?>" class="btn btn-primary">Editer</a>
                                <form action="<?php echo e(route('maintenancier.user.destroy', $user)); ?>" method="post">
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
    <?php echo e($users->links()); ?>

<?php $__env->stopSection(); ?>
<?php echo $__env->make('maintenancier.maintenancier', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH C:\Users\guyax\OneDrive\Bureau\GestionParc\resources\views/maintenancier/users/index.blade.php ENDPATH**/ ?>