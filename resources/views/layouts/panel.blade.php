<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('titulo')</title>
    @vite([
        'resources/js/app.js',
        'resources/css/dashboards/dashboardBase.css',
        'resources/css/componentes/alertas.css',
        'resources/css/componentes/panelComun.css',
    ])
    @stack('estilos')
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/sweetalert2@11/dist/sweetalert2.min.css">
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
</head>
<body class="@yield('claseBody')" data-seccion-inicial="{{ session('seccion', '') }}">
    @yield('contenido')

    <form id="form-salir" method="POST" action="{{ route('salir') }}" class="formulario-oculto">
        @csrf
    </form>

    @vite(['resources/js/dashboards/navegacion.js'])
    @stack('scripts')
</body>
</html>
