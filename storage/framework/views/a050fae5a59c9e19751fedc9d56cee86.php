<?php $__env->startSection('titulo', 'Registro - FutPlay'); ?>
<?php $__env->startSection('menuActivo', 'registro'); ?>
<?php $__env->startSection('encabezado', 'Registro de Usuario'); ?>

<?php $__env->startSection('formulario'); ?>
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

        <label for="num_documento">Número de documento (mínimo 10 dígitos):</label>
        <input type="text" id="num_documento" name="num_documento" value="<?php echo e(old('num_documento')); ?>" inputmode="numeric" maxlength="20" data-solo-numeros required>

        <label for="primer_nombre">Primer nombre:</label>
        <input type="text" id="primer_nombre" name="primer_nombre" value="<?php echo e(old('primer_nombre')); ?>" maxlength="25" data-solo-letras required>

        <label for="segundo_nombre">Segundo nombre (opcional):</label>
        <input type="text" id="segundo_nombre" name="segundo_nombre" value="<?php echo e(old('segundo_nombre')); ?>" maxlength="25" data-solo-letras>

        <label for="primer_apellido">Primer apellido:</label>
        <input type="text" id="primer_apellido" name="primer_apellido" value="<?php echo e(old('primer_apellido')); ?>" maxlength="25" data-solo-letras required>

        <label for="segundo_apellido">Segundo apellido (opcional):</label>
        <input type="text" id="segundo_apellido" name="segundo_apellido" value="<?php echo e(old('segundo_apellido')); ?>" maxlength="25" data-solo-letras>

        <label for="correo">Correo Electrónico:</label>
        <input type="email" id="correo" name="correo" value="<?php echo e(old('correo')); ?>" placeholder="ejemplo@gmail.com" maxlength="100" required>

        <label for="telefono">Teléfono / Celular (mínimo 10 dígitos):</label>
        <input type="tel" id="telefono" name="telefono" value="<?php echo e(old('telefono')); ?>" placeholder="3001234567" inputmode="numeric" maxlength="15" data-solo-numeros required>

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
            <option value="administrador" <?php if(old('rol') === 'administrador'): echo 'selected'; endif; ?>>Administrador</option>
        </select>

        <div id="campo-codigo-admin" class="campo-oculto">
            <label for="codigo_admin">Código de autorización de administrador:</label>
            <input type="password" id="codigo_admin" name="codigo_admin" maxlength="100" autocomplete="off" placeholder="Código entregado por el equipo FutPlay">
        </div>

        <button type="submit" class="btn-submit">Crear Cuenta</button>

        <p class="login-link">¿Ya tienes cuenta? <a href="<?php echo e(route('login')); ?>">Inicia sesión aquí</a></p>
    </form>
<?php $__env->stopSection(); ?>

<?php $__env->startPush('scripts'); ?>
    <?php echo app('Illuminate\Foundation\Vite')([
        'resources/js/componentes/verPassword.js',
        'resources/js/componentes/bloqueoEntradas.js',
        'resources/js/auth/validacionAuth.js',
        'resources/js/auth/codigoAdmin.js',
    ]); ?>
<?php $__env->stopPush(); ?>

<?php echo $__env->make('layouts.formulario', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\Users\CHILITO\Downloads\FutPlay\resources\views/registro.blade.php ENDPATH**/ ?>