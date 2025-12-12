

<?php $__env->startSection('title', $user->exists ? 'Modifier un utilisateur':'Créer un utilisateur'); ?>

<?php $__env->startSection('content'); ?>
    <h1><?php echo $__env->yieldContent('title'); ?></h1>
    <form  class="vstack gap-2" action="<?php echo e(route($user->exists ? 'maintenancier.user.update':'maintenancier.user.store', $user)); ?>" method="post">
        <?php echo csrf_field(); ?>
        <?php echo method_field($user->exists ? 'put':'post'); ?>

        <div class="row">
            <?php echo $__env->make('shared.input', ['class'=> 'col','label'=>'Nom', 'name'=>'nom','value'=>$user->nom], \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
        </div>

        <div class="row">
            <?php echo $__env->make('shared.input', ['class'=> 'col','label'=>'Prenom', 'name'=>'prenom','value'=>$user->prenom], \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
        </div>

        <div class="col row">
            <?php echo $__env->make('shared.input', ['class'=> 'col','label'=>'Matricule', 'name'=>'matricule','value'=>$user->matricule], \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
            <?php echo $__env->make('shared.input', ['class'=> 'col','label'=>'Email', 'name'=>'email','value'=>$user->email], \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
        </div>

        <div class=" col row">
            <?php echo $__env->make('shared.input', ['class'=> 'col','label'=>'Numéro de téléphone', 'name'=>'num_tel','value'=>$user->num_tel], \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
            <?php echo $__env->make('shared.input', ['class'=> 'col','label'=>'Numéro IP', 'name'=> 'num_ip','value'=>$user->num_ip], \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
            <?php echo $__env->make('shared.input', ['class'=> 'col','label'=>'Direction', 'name'=> 'direction','value'=>$user->direction], \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
            <?php echo $__env->make('shared.input', ['class'=> 'col','label'=>'Sous direction', 'name'=> 'sous_direction','value'=>$user->sous_direction], \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
            <?php echo $__env->make('shared.input', ['class'=> 'col','label'=>'Service', 'name'=> 'service','value'=>$user->service], \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
        </div>

        <div class="container mt-5">
            <button class="btn btn-primary">
                <?php if($user->exists): ?>
                    Modifier
                <?php else: ?>
                    Créer
                <?php endif; ?>
            </button>
        </div>
        <div class="container mt-5">
            <a href="<?php echo e(route('maintenancier.user.index')); ?>" class="btn btn-secondary">Retour</a>
        </div>
    </form>
<?php $__env->stopSection(); ?>
<?php echo $__env->make('maintenancier.maintenancier', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH C:\Users\guyax\OneDrive\Bureau\GestionParc\resources\views/maintenancier/users/form.blade.php ENDPATH**/ ?>