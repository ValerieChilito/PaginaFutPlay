<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Registro - FutPlay</title>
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
            <a href="<?php echo e(route('login')); ?>" class="nav-btn"><i class="fa-solid fa-right-to-bracket"></i> Iniciar Sesión</a>
            <a href="<?php echo e(route('registro')); ?>" class="nav-btn btn-highlight active"><i class="fa-solid fa-user-plus"></i> Registrarse</a>
        </nav>
    </header>

    <main class="pagina-formulario">
        <div class="contenedor-formulario">
            <h2>Registro de Usuario</h2>

            <?php echo $__env->make('partials.mensajes', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>

            <!-- Los datos se envían al controlador Laravel y se guardan en personas y telefono. -->
            <form id="form-registro" action="<?php echo e(route('registro.enviar')); ?>" method="POST" novalidate>
                <?php echo csrf_field(); ?>

                <label for="tipo_documento">Tipo de documento:</label>
                <select id="tipo_documento" name="tipo_documento" required>
                    <option value="">Selecciona...</option>
                    <option value="CC" <?php if(old('tipo_documento') === 'CC'): echo 'selected'; endif; ?>>Cédula de ciudadanía</option>
                    <option value="TI" <?php if(old('tipo_documento') === 'TI'): echo 'selected'; endif; ?>>Tarjeta de identidad</option>
                    <option value="CE" <?php if(old('tipo_documento') === 'CE'): echo 'selected'; endif; ?>>Cédula de extranjería</option>
                    <option value="Pasaporte" <?php if(old('tipo_documento') === 'Pasaporte'): echo 'selected'; endif; ?>>Pasaporte</option>
                </select>

                <label for="num_documento">Número de documento:</label>
                <input type="text" id="num_documento" name="num_documento" value="<?php echo e(old('num_documento')); ?>" maxlength="20" required>

                <label for="primer_nombre">Primer nombre:</label>
                <input type="text" id="primer_nombre" name="primer_nombre" value="<?php echo e(old('primer_nombre')); ?>" maxlength="25" required>

                <label for="segundo_nombre">Segundo nombre (opcional):</label>
                <input type="text" id="segundo_nombre" name="segundo_nombre" value="<?php echo e(old('segundo_nombre')); ?>" maxlength="25">

                <label for="primer_apellido">Primer apellido:</label>
                <input type="text" id="primer_apellido" name="primer_apellido" value="<?php echo e(old('primer_apellido')); ?>" maxlength="25" required>

                <label for="segundo_apellido">Segundo apellido (opcional):</label>
                <input type="text" id="segundo_apellido" name="segundo_apellido" value="<?php echo e(old('segundo_apellido')); ?>" maxlength="25">

                <label for="correo">Correo Electrónico:</label>
                <input type="email" id="correo" name="correo" value="<?php echo e(old('correo')); ?>" placeholder="ejemplo@gmail.com" maxlength="100" required>

                <label for="telefono">Teléfono / Celular:</label>
                <input type="tel" id="telefono" name="telefono" value="<?php echo e(old('telefono')); ?>" placeholder="3001234567" required>

                <label for="password">Contraseña:</label>
                <input type="password" id="password" name="password" placeholder="Mín. 8 caracteres" autocomplete="new-password" required>

                <label for="confirmar">Confirmar Contraseña:</label>
                <input type="password" id="confirmar" name="confirmar" placeholder="Repite la contraseña" autocomplete="new-password" required>

                <label for="rol">Tipo de Usuario / Rol:</label>
                <select id="rol" name="rol" required>
                    <option value="">Selecciona un rol...</option>
                    <option value="jugador" <?php if(old('rol') === 'jugador'): echo 'selected'; endif; ?>>Jugador</option>
                    <option value="organizador" <?php if(old('rol') === 'organizador'): echo 'selected'; endif; ?>>Organizador de Torneos</option>
                    <option value="arbitro" <?php if(old('rol') === 'arbitro'): echo 'selected'; endif; ?>>Árbitro</option>
                    <option value="entrenador" <?php if(old('rol') === 'entrenador'): echo 'selected'; endif; ?>>Entrenador</option>
                </select>

                <button type="submit" class="btn-submit">Crear Cuenta</button>

                <p class="login-link">¿Ya tienes cuenta? <a href="<?php echo e(route('login')); ?>">Inicia sesión aquí</a></p>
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
<?php /**PATH C:\Users\Aprendiz\Downloads\FutPlay\resources\views/registro.blade.php ENDPATH**/ ?>