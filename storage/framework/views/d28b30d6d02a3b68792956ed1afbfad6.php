<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title><?php echo $__env->yieldContent('title', 'Page d\'acceuil'); ?></title>
    <link href="<?php echo e(asset('css/style.css')); ?>" rel="stylesheet">
</head>
<body>
    <img src="<?php echo e(asset('assets/images/mon-image.png')); ?>" alt="Image description">
    <script src="<?php echo e(asset('js/main.js')); ?>"></script>
    <?php echo $__env->yieldContent('content'); ?>
</body>
</html>

<?php /**PATH C:\Users\guyax\OneDrive\Bureau\GestionParc\resources\views/base.blade.php ENDPATH**/ ?>