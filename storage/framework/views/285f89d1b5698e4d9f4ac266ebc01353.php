<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Bon de Validation</title>
    <style>
        body {
            font-family: Arial, sans-serif;
        }
        .header {
            text-align: center;
            font-size: 18px;
            font-weight: bold;
        }
        .table {
            width: 100%;
            margin-top: 20px;
            border-collapse: collapse;
        }
        .table th, .table td {
            padding: 8px 12px;
            border: 1px solid #ddd;
            text-align: center;
        }
    </style>
</head>
<body>

    <div class="header">
        <p>Bon de Livraison - Code: <?php echo e($filePath); ?></p>
        <p>Date et Heure: <?php echo e($date); ?></p>
        <img src="<?php echo e(asset('public/assets/images/logo-icon.png')); ?>" alt="">
    </div>

    <table class="table">
        <thead>
            <tr>
                <th>Type de Bien</th>
                <th>Nombre</th>
            </tr>
        </thead>
        <tbody>
            <?php $__currentLoopData = $type_biens; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $type_bien): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                <tr>
                    <td><?php echo e($type_bien->nom); ?></td>
                    <td><?php echo e($type_bien->nombre); ?></td>
                </tr>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
        </tbody>
    </table>

</body>
</html>
<?php /**PATH C:\Users\guyax\OneDrive\Bureau\GestionParc\resources\views/chef/bons/pdf.blade.php ENDPATH**/ ?>