<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="csrf-token" content="<?php echo e(csrf_token()); ?>">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo $__env->yieldContent('titulo'); ?></title>
    <?php echo app('Illuminate\Foundation\Vite')([
        'resources/js/app.js',
        'resources/css/dashboards/dashboardBase.css',
        'resources/css/componentes/alertas.css',
        'resources/css/componentes/panelComun.css',
    ]); ?>
    <?php echo $__env->yieldPushContent('estilos'); ?>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/sweetalert2@11/dist/sweetalert2.min.css">
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
</head>
<body class="<?php echo $__env->yieldContent('claseBody'); ?>" data-seccion-inicial="<?php echo e(session('seccion', '')); ?>">
    <?php echo $__env->yieldContent('contenido'); ?>

    <form id="form-salir" method="POST" action="<?php echo e(route('salir')); ?>" class="formulario-oculto">
        <?php echo csrf_field(); ?>
    </form>

    <?php echo app('Illuminate\Foundation\Vite')(['resources/js/dashboards/navegacion.js']); ?>
    <?php echo $__env->yieldPushContent('scripts'); ?>
</body>
</html>
<?php /**PATH C:\Users\CHILITO\Downloads\FutPlay\resources\views/layouts/panel.blade.php ENDPATH**/ ?>