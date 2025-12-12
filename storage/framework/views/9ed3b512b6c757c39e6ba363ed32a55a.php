

<?php $__env->startSection('title', 'Page d\'inscription.'); ?>

<?php $__env->startSection('content'); ?>
    <div class="container">
        <h1><?php echo $__env->yieldContent('title'); ?></h1>
        <form action="<?php echo e(route('register')); ?>" method="post" >
            <?php echo csrf_field(); ?> 
            <div class="form-group">
                <label for="name">Nom</label>
                <input type="text" name="name" class="form-control">
            </div>
        
            <div class="form-group">
                <label for="email">Email</label>
                <input type="text" name="email" class="form-control">
            </div>

            <div class="form-group">
                <label for="matricule">Matricule</label>
                <input type="text" name="matricule" class="form-control">
            </div>

            <div class="form-group">
                <label for="password">Mot de passe</label>
                <input type="password" name="password" class="form-control">
            </div>

            <div class="form-group">
                <label for="password_confirmation">Confirmer le mot de passe</label>
                <input type="password" name="password_confirmation" class="form-control">
            </div>

            <div class="form-group">
                <label for="role">Rôle</label>
                <select name="role" class="form-control">
                    <option value="">Votre choix</option>
                    <option value="admin">Admin</option>
                    <option value="chef">Chef de service</option>
                    <option value="maintenancier">Maintenancier</option>
                    <option value="consultant">Consultant</option>
                </select>
            </div>

            <div class="container mt-5">
                <button class="btn btn-primary">Enregistrer</button>
            </div>

            <div class="container mt-3">
                <a href="<?php echo e(route('login')); ?>">Vous avez déjà un compte ? Connectez-vous ici !</a>
            </div>
        </form>
    </div>
<?php $__env->stopSection(); ?>
<?php echo $__env->make('admin.admin', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH C:\Users\guyax\OneDrive\Bureau\GestionParc\resources\views/auth/register.blade.php ENDPATH**/ ?>