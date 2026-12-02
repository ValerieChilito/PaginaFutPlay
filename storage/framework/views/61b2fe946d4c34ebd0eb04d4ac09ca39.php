<header class="header-principal">
    <div class="logo-container">
        <a href="<?php echo e(route('inicio')); ?>">
            <img src="<?php echo e(Vite::asset('resources/images/LogoFP.png')); ?>" alt="Logo FutPlay" class="logo-img">
        </a>
    </div>
    <nav class="navegacion">
        <a href="<?php echo e(route('inicio')); ?>" class="nav-btn <?php echo e($activa === 'inicio' ? 'active' : ''); ?>"><i class="fa-solid fa-house"></i> Inicio</a>
        <a href="<?php echo e(route('login')); ?>" class="nav-btn <?php echo e($activa === 'login' ? 'active' : ''); ?>"><i class="fa-solid fa-right-to-bracket"></i> Iniciar Sesión</a>
        <a href="<?php echo e(route('registro')); ?>" class="nav-btn btn-highlight <?php echo e($activa === 'registro' ? 'active' : ''); ?>"><i class="fa-solid fa-user-plus"></i> Registrarse</a>
    </nav>
</header>
<?php /**PATH C:\Users\CHILITO\Downloads\FutPlay\resources\views/partials/cabecera.blade.php ENDPATH**/ ?>