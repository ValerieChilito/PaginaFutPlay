<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo $__env->yieldContent('titulo'); ?></title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <?php echo app('Illuminate\Foundation\Vite')([
        'resources/js/app.js',
        'resources/css/componentes/base.css',
        'resources/css/componentes/cabecera.css',
        'resources/css/componentes/pie.css',
    ]); ?>
    <?php echo $__env->yieldPushContent('cabeza'); ?>
</head>
<body class="<?php echo $__env->yieldContent('claseBody'); ?>">
    <?php echo $__env->make('partials.cabecera', ['activa' => $__env->yieldContent('menuActivo')], array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>

    <?php echo $__env->yieldContent('contenido'); ?>

    <?php echo $__env->make('partials.pie', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
    <?php echo $__env->yieldPushContent('scripts'); ?>
</body>
</html>
<?php /**PATH C:\Users\CHILITO\Downloads\FutPlay\resources\views/layouts/publico.blade.php ENDPATH**/ ?>