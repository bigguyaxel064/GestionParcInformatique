

<?php $__env->startSection('title', $bien->exists ? 'Modifier un bien' : 'Créer un bien'); ?>

<?php $__env->startSection('content'); ?>
    <h1><?php echo $__env->yieldContent('title'); ?></h1>
    <div class="container">
        <form action="<?php echo e(route($bien->exists ? 'admin.biens.update' : 'admin.biens.store', $bien)); ?>" method="post">
            <?php echo csrf_field(); ?>
            <?php echo method_field($bien->exists ? 'put' : 'post'); ?>

            <!-- Champ de sélection du type de bien -->
            <div class="form-group">
                <label for="type_biens">Type de bien</label>
                <select id="type_biens" name="type_biens" class="form-control" onchange="showSpecificForm()">
                    <option value="">Sélectionnez un type de bien</option>
                    <?php $__currentLoopData = $type_biens; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $type_bien): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <option value="<?php echo e($type_bien->id); ?>"><?php echo e($type_bien->nom); ?></option>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                </select>
            </div>

            <div class="form-group">
                <label for="marque">Marque</label>
                <input type="text" id="marque" name="marque" placeholder="La marque" class="form-control" value="<?php echo e($bien->marque); ?>">
                <label for="modele">Modèle</label>
                <input type="text" id="modele" name="modele" placeholder="Le modèle" class="form-control" value="<?php echo e($bien->modele); ?>">
                <label for="num_serie">Numérie de série</label>
                <input type="text" id="num_serie" name="num_serie" placeholder="Le numéro de série" class="form-control" value="<?php echo e($bien->num_serie); ?>">
            </div>


            <!-- Sections spécifiques aux types de biens -->
            <div id="ecranForm" class="specific-form d-none">
                <div class="form-group">
                    <label for="taille">Taille</label>
                    <input type="text" id="taille" name="taille" class="form-control" placeholder="Taille de l'écran" value=" <?php echo e($bien->taille); ?>">
                </div>
            </div>

            <div id="sourisForm" class="specific-form d-none">
            </div>

            <div id="laptopForm" class="specific-form d-none">
                <div class="form-group">
                </div>
            </div>

            <div id="clavierForm" class="specific-form d-none">
                <div class="form-group">
                </div>
            </div>

            <div id="ucForm" class="specific-form d-none">
                <div class="form-group">
                </div>
            </div>


            <div id="disquedurForm" class="specific-form d-none">
                <div class="form-group">
                    <label for="type_disque_dur">Type</label>
                    <select name="type_disque_dur" id="type_disque_dur" class="form-control" onchange="showSpecificForm()">
                        <option value="">Votre choix</option>
                        <option value="sata">Sata</option>
                        <option value="ssd">SSD</option>
                        <option value="m2">M2</option>
                    </select>
                </div>
            </div>

            <div  id ="ramForm" class="specific-form d-none">
                <div class="form-group">
                    <label for="modele_ram">Modèle</label>
                    <select name="modele_ram" id="modele_ram" class="form-control" onchange="showSpecificForm()">
                        <option value="">Votre Choix</option>
                        <option value="DDR3">DDR3</option>
                        <option value="DDR4">DDR4</option>
                    </select>
                    <label for="capacite_ram">Capacité</label>
                    <select name="capacite_ram" id="capacite_ram" class="form-control" onchange="showSpecificForm()">
                        <option value="">Votre choix</option>
                        <option value="2GB">2GB</option>
                        <option value="4GB">4GB</option>
                        <option value="8GB">8GB</option>
                        <option value="16GB">16GB</option>
                        <option value="32GB">32GB</option>
                    </select>
                </div>
            </div>

            <div id="imprimanteForm" class="specific-form d-none">
                <div class="form-group">
                    <label for="couleur_imp">Couleur</label>
                    <select name="couleur_imp" id="couleur_imp" class="form-control" onchange="showSpecificForm()">
                        <option value="">Votre choix</option>
                        <option value="blancnoir">Blanc/Noir</option>
                        <option value="couleur">Couleur</option>
                    </select>
                    <label for="multifonction">Multifonction</label>
                    <select name="multifonction" id="multifonction" class="form-control" onchange="showSpecificForm()">
                        <option value="">Votre choix</option>
                        <option value="oui">Oui</option>
                        <option value="non">Non</option>
                    </select>
                </div>
            </div>

            <div  id ="licence_wForm" class="specific-form d-none">
                <div class="form-group">
                    <label for="type_licence_w">Licence Windows</label>
                    <select name="type_licence_w" id="type_licence_w" class="form-control" onchange="showSpecificForm()">
                        <option value="">Votre choix</option>
                        <option value="10">10</option>
                        <option value="11">11</option>
                    </select>
                    <label for="quantite">Quantité</label>
                    <input type="number" name="quantite" class="form-control" placeholder="Quantite" value="<?php echo e($bien->quantite); ?>">
                </div>
            </div>

            <div  id ="licence_oForm" class="specific-form d-none">
                <div class="form-group">
                    <label for="licence_o">Licence Office</label>
                    <input type="number" name="annee" class="form-control" placeholder="annee" value="<?php echo e($bien->annee); ?>">
                    <label for="quantite">Quantité</label>
                    <input type="number" name="quantite" class="form-control" placeholder="Quantite" value="<?php echo e($bien->quantite); ?>">
                </div>
            </div>

            <div class="form-group">
                <label for="type_bien_id">L'id du type de bien</label>
                <input type="number" name="type_bien_id" class="form-control" placeholder="Entrer l'id correspondant au premier de type de bien">
            </div>
            
            <div class="container mt-5">
                <button class="btn btn-primary">
                    <?php if($bien->exists): ?>
                        Modifier
                    <?php else: ?>
                        Créer
                    <?php endif; ?>
                </button>
            </div>
        </form>

        <div class="container mt-3">
            <a href="<?php echo e(route('admin.biens.index')); ?>" class="btn btn-secondary">Retour</a>
        </div>
    </div>

    <script>
        function showSpecificForm() {
            document.querySelectorAll('.specific-form').forEach(form => form.classList.add('d-none'));

            const typeBien = document.getElementById('type_biens').value;
            if (typeBien == "1") {
                document.getElementById('ecranForm').classList.remove('d-none');
            } else if (typeBien == "2") {
                document.getElementById('imprimanteForm').classList.remove('d-none');
            } else if (typeBien == "3") {
                document.getElementById('disquedurForm').classList.remove('d-none');
            } else if (typeBien == "4") {
                document.getElementById('ramForm').classList.remove('d-none');
            } else if (typeBien == "5") {
                document.getElementById('licence_wForm').classList.remove('d-none');
            } else if (typeBien == "6") {
                document.getElementById('licence_oForm').classList.remove('d-none');
            } else if (typeBien == "7") {
                document.getElementById('sourisForm').classList.remove('d-none');
            } else if (typeBien == "10") {
                document.getElementById('laptopForm').classList.remove('d-none');
            } else if (typeBien == "9") {
                document.getElementById('ucForm').classList.remove('d-none');
            } else if (typeBien == "8") {
                document.getElementById('clavierForm').classList.remove('d-none');
            }
        }
    </script>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('admin.admin', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH C:\Users\guyax\OneDrive\Bureau\GestionParc\resources\views/admin/biens/form.blade.php ENDPATH**/ ?>