

<?php $__env->startSection('content'); ?>
<h1>Bon de Livraison - Code: <?php echo e($bonLivraison->code); ?></h1>

<form action="<?php echo e(route('admin.biens.store')); ?>" method="POST">
    <?php echo csrf_field(); ?>
    <input type="hidden" name="bon_livraison_id" value="<?php echo e($bonLivraison->id); ?>">

    <!-- Formulaire pour ajouter un bien -->
    <?php echo $__env->make('admin.biens.form', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?> <!-- Inclut le formulaire existant -->

    <button type="submit" class="btn btn-primary">Ajouter bien</button>
</form>

<h2>Biens enregistrés</h2>
<table class="table">
    <thead>
        <tr>
            <th>Type</th>
            <th>Marque</th>
            <th>Modèle</th>
            <th>Quantité</th>
        </tr>
    </thead>
    <tbody>
        <?php $__currentLoopData = $bonLivraison->biens; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $bien): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
        <tr>
            <td><?php echo e($bien->type_biens->nom); ?></td>
            <td><?php echo e($bien->marque); ?></td>
            <td><?php echo e($bien->modele); ?></td>
            <td><?php echo e($bien->quantite); ?></td>
        </tr>
        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
    </tbody>
</table>

<!-- Bouton pour le chef de service -->
<?php if(Auth::user()->role == 'chefservice'): ?>
    <form action="<?php echo e(route('admin.biens.validerBonLivraison', $bonLivraison)); ?>" method="POST">
        <?php echo csrf_field(); ?>
        <button type="submit" class="btn btn-success">Valider</button>
    </form>
<?php endif; ?>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('admin.admin', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH C:\Users\guyax\OneDrive\Bureau\GestionParc\resources\views/admin/biens/bon_livraison.blade.php ENDPATH**/ ?>