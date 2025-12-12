<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo $__env->yieldContent('title'); ?> | Maintenance</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.2.3/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-rbsA2VBKQhggwzxH7pPCaAqO46MgnOM80zW1RWuH61DGLwZJEdK2Kadq2F9CUG65" crossorigin="anonymous">
    <link href="https://cdn.jsdelivr.net/npm/tom-select@2.3.1/dist/css/tom-select.css" rel="stylesheet">
    <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.7.1/jquery.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.2.3/dist/js/bootstrap.bundle.min.js" integrity="sha384-kenU1KFdBIe4zVF0s0G1M5b4hcpxyD9F7jL+jjXkk+Q2h455rYXK/7HAuoJl+0I4" crossorigin="anonymous"></script>
    <script src="https://cdn.jsdelivr.net/npm/tom-select@2.3.1/dist/js/tom-select.complete.min.js"></script>
</head>
<body>
    <?php
        $route = request()->route()->getName(); 
    ?>
    <nav class="navbar navbar-expand-lg navbar-light bg-light">
        <div class="container-fluid">
            <a class="navbar-brand" href="/">GPI</a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav" aria-controls="navbarNav" aria-expanded="false" aria-label="Toggle navigation">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav me-auto mb-2 mb-lg-0">
                    <?php if(auth()->guard()->check()): ?>
                        <?php if(Auth::user()->role == 'maintenancier'): ?>
                            <li class="nav-item">
                                <a class="nav-link <?php echo e(str_contains($route, 'biens.') ? 'active' : ''); ?>" href="<?php echo e(route('maintenancier.biens.index')); ?>">Gestion des biens</a>
                            </li>
                            <li class="nav-item">
                                <a class="nav-link <?php echo e(str_contains($route, 'panne.') ? 'active' : ''); ?>" href="<?php echo e(route('maintenancier.panne.index')); ?>">Gestion des pannes</a>
                            </li>
                            <li class="nav-item">
                                <a class="nav-link <?php echo e(str_contains($route, 'intervention.') ? 'active' : ''); ?>" href="<?php echo e(route('maintenancier.intervention.index')); ?>">Gestion des interventions</a>
                            </li>
                            <li class="nav-item">
                                <a class="nav-link <?php echo e(str_contains($route, 'affectations.') ? 'active' : ''); ?>" href="<?php echo e(route('maintenancier.affectations.index')); ?>">Gestion des affectations</a>
                            </li>
                        <?php endif; ?> 
                    <?php endif; ?>
                </ul>
                <div class="d-flex">
                    <?php if(auth()->guard()->check()): ?>
                        <div class="dropdown">
                            <button class="btn btn-secondary dropdown-toggle" type="button" id="userDropdown" data-bs-toggle="dropdown" aria-expanded="false">
                                <?php echo e(Auth::user()->name); ?>

                            </button>
                            <ul class="dropdown-menu dropdown-menu-end" aria-labelledby="userDropdown">
                                <li>
                                    <form action="<?php echo e(route('logout')); ?>" method="post">
                                        <?php echo csrf_field(); ?>
                                        <?php echo method_field("delete"); ?>
                                        <button class="dropdown-item text-danger">Se déconnecter</button>
                                    </form>
                                </li>
                            </ul>
                        </div>
                    <?php else: ?>
                        <a class="btn btn-primary" href="<?php echo e(route('login')); ?>">Se connecter</a>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </nav>

    
    <div class="container mt-5">
    
        <?php if(session('success')): ?>
            <div class="alert alert-success">
                <?php echo e(session('success')); ?>

            </div>
        <?php endif; ?>

    
        <?php if($errors->any()): ?>
            <div class="alert alert-danger">
                <ul class="my-0">
                    <?php $__currentLoopData = $errors->all(); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $error): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <li><?php echo e($error); ?></li>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                </ul>
            </div>
        <?php endif; ?>

    
        <?php echo $__env->yieldContent('content'); ?>
    </div>
</body>
</html>
<?php /**PATH C:\Users\guyax\OneDrive\Bureau\GestionParc\resources\views/maintenancier/maintenancier.blade.php ENDPATH**/ ?>