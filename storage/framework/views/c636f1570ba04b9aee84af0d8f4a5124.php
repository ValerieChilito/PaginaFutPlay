<?php $__env->startSection('claseBody', 'pagina-formulario'); ?>

<?php $__env->startPush('cabeza'); ?>
    <?php echo app('Illuminate\Foundation\Vite')([
        'resources/css/componentes/alertas.css',
        'resources/css/auth/formulario.css',
        'resources/css/auth/enlaces.css',
    ]); ?>
<?php $__env->stopPush(); ?>

<?php $__env->startSection('contenido'); ?>
    <main class="pagina-formulario">
        <div class="contenedor-formulario">
            <h2><?php echo $__env->yieldContent('encabezado'); ?></h2>

            <?php echo $__env->make('partials.mensajes', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>

            <?php echo $__env->yieldContent('formulario'); ?>
        </div>
    </main>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.publico', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\Users\CHILITO\Downloads\FutPlay\resources\views/layouts/formulario.blade.php ENDPATH**/ ?>