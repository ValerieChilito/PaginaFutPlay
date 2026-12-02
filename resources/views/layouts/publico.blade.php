<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('titulo')</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    @vite([
        'resources/js/app.js',
        'resources/css/componentes/base.css',
        'resources/css/componentes/cabecera.css',
        'resources/css/componentes/pie.css',
    ])
    @stack('cabeza')
</head>
<body class="@yield('claseBody')">
    @include('partials.cabecera', ['activa' => $__env->yieldContent('menuActivo')])

    @yield('contenido')

    @include('partials.pie')
    @stack('scripts')
</body>
</html>
