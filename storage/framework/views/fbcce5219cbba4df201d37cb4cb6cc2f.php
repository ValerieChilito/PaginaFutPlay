<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Iniciar Sesión - FutPlay</title>
    <?php echo app('Illuminate\Foundation\Vite')(['resources/css/estilos.css', 'resources/css/alertas.css']); ?>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body class="pagina-formulario">
    <header class="header-principal">
        <div class="logo-container">
            <a href="<?php echo e(route('inicio')); ?>">
                <img src="<?php echo e(Vite::asset('resources/images/LogoFP.png')); ?>" alt="Logo FutPlay" class="logo-img">
            </a>
        </div>
        <nav class="navegacion">
            <a href="<?php echo e(route('inicio')); ?>" class="nav-btn"><i class="fa-solid fa-house"></i> Inicio</a>
            <a href="<?php echo e(route('login')); ?>" class="nav-btn active"><i class="fa-solid fa-right-to-bracket"></i> Iniciar Sesión</a>
            <a href="<?php echo e(route('registro')); ?>" class="nav-btn btn-highlight"><i class="fa-solid fa-user-plus"></i> Registrarse</a>
        </nav>
    </header>

    <main class="pagina-formulario">
        <div class="contenedor-formulario">
            <h2>Ingreso a FutPlay</h2>

            <?php echo $__env->make('partials.mensajes', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>

            <!-- Los datos se envían por POST a index.php; la validación se hace en el controlador (PHP) -->
            <form id="form-login" action="<?php echo e(route('login.enviar')); ?>" method="POST" novalidate>
                <?php echo csrf_field(); ?>

                <div class="form-group">
                    <label for="correo">Correo Electrónico:</label>
                    <input type="email" id="correo" name="correo" value="<?php echo e(old('correo')); ?>" placeholder="ejemplo@gmail.com">
                </div>

                <div class="form-group">
                    <label for="contrasena">Contraseña:</label>
                    <input type="password" id="contrasena" name="contrasena" autocomplete="current-password" placeholder="••••••••">
                </div>

                <button type="submit" class="btn-submit">Iniciar Sesión</button>

                <p class="form-footer-link">
                    <a href="<?php echo e(route('recuperar')); ?>">¿Olvidaste tu contraseña?</a>
                </p>
            </form>
        </div>
    </main>

    <footer class="footer">
        <p>© 2026 FutPlay - Proyecto Formativo SENA ADSO</p>
        <p>¡Encuéntranos también en nuestras redes!</p>
        <div class="redes-sociales">
            <a href="#" aria-label="Facebook"><i class="fa-brands fa-facebook-f"></i></a>
            <a href="#" aria-label="Instagram"><i class="fa-brands fa-instagram"></i></a>
            <a href="#" aria-label="Twitter"><i class="fa-brands fa-twitter"></i></a>
            <a href="#" aria-label="YouTube"><i class="fa-brands fa-youtube"></i></a>
            <a href="#" aria-label="WhatsApp"><i class="fa-brands fa-whatsapp"></i></a>
        </div>
    </footer>
    <?php echo app('Illuminate\Foundation\Vite')(['resources/js/verpassword.js', 'resources/js/formularios.js']); ?>
</body>
</html>
<?php /**PATH C:\Users\Aprendiz\Downloads\FutPlay\resources\views/login.blade.php ENDPATH**/ ?>