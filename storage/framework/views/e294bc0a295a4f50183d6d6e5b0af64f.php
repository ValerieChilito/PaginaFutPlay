<?php $__env->startSection('titulo', 'Iniciar Sesión - FutPlay'); ?>
<?php $__env->startSection('menuActivo', 'login'); ?>
<?php $__env->startSection('encabezado', 'Ingreso a FutPlay'); ?>

<?php $__env->startSection('formulario'); ?>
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
<?php $__env->stopSection(); ?>

<?php $__env->startPush('scripts'); ?>
    <?php echo app('Illuminate\Foundation\Vite')(['resources/js/componentes/verPassword.js', 'resources/js/auth/validacionAuth.js']); ?>
<?php $__env->stopPush(); ?>

<?php echo $__env->make('layouts.formulario', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\Users\CHILITO\Downloads\FutPlay\resources\views/login.blade.php ENDPATH**/ ?>