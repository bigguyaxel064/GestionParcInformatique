<div>
    <form wire:submit.prevent="submit">
        <!-- Sélection du type de bien -->
        <label for="typeBien">Type de bien :</label>
        <select wire:model="typeBienId" id="typeBien">
            <option value="">Sélectionnez un type de bien</option>
            <!--[if BLOCK]><![endif]--><?php $__currentLoopData = $typesBiens; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $type): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                <option value="<?php echo e($type->id); ?>"><?php echo e($type->nom); ?></option>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><!--[if ENDBLOCK]><![endif]-->
        </select>

        <!-- Affichez les champs généraux -->
        <div>
            <label for="marque">Marque :</label>
            <input type="text" wire:model="marque" id="marque">

            <label for="modele">Modèle :</label>
            <input type="text" wire:model="modele" id="modele">

            <label for="num_serie">Numéro de série :</label>
            <input type="text" wire:model="num_serie" id="num_serie">
        </div>

        <!-- Affiche le formulaire spécifique en fonction du type de bien -->
        <!--[if BLOCK]><![endif]--><?php if($typesBienId): ?>
            <?php if ($__env->exists('formulaires.' . $typesBiens->firstWhere('id', $typeBienId)->nom)) echo $__env->make('formulaires.' . $typesBiens->firstWhere('id', $typeBienId)->nom, \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
        <?php endif; ?><!--[if ENDBLOCK]><![endif]-->

        <button type="submit">Enregistrer</button>
    </form>

    <!--[if BLOCK]><![endif]--><?php if(session()->has('message')): ?>
        <div><?php echo e(session('message')); ?></div>
    <?php endif; ?><!--[if ENDBLOCK]><![endif]-->
</div>
<?php /**PATH C:\Users\guyax\OneDrive\Bureau\GestionParc\resources\views/livewire/bienform.blade.php ENDPATH**/ ?>