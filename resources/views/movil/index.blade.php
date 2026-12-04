<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, viewport-fit=cover">
    <meta name="theme-color" content="#1b4332">
    <meta name="mobile-web-app-capable" content="yes">
    <title>FutPlay Móvil</title>
    <link rel="manifest" href="{{ asset('manifest-futplay.webmanifest') }}">
    <link rel="apple-touch-icon" href="{{ asset('icono-futplay.png') }}">
    @vite(['resources/js/app.js', 'resources/css/movil/movil.css', 'resources/js/movil/app.js'])
</head>
<body class="movil" data-api="{{ url('/api') }}" data-sw="{{ asset('sw-futplay.js') }}" data-scope="{{ parse_url(url('/movil'), PHP_URL_PATH) }}">
    <header class="movil-cabecera">
        <img src="{{ asset('icono-futplay.png') }}" alt="Logo FutPlay" class="movil-logo">
        <div>
            <h1>FutPlay</h1>
            <p>Torneos de fútbol en Bogotá</p>
        </div>
    </header>

    <div id="movil-aviso" class="movil-aviso" role="status" hidden></div>

    <main class="movil-contenido">
        <section id="vista-torneos" class="movil-vista activa">
            <h2>Torneos activos</h2>
            <form id="filtros-torneos" class="movil-filtros">
                <input type="search" id="filtro-buscar" placeholder="Buscar por nombre" maxlength="20">
                <select id="filtro-localidad"><option value="">Todas las localidades</option></select>
                <select id="filtro-categoria"><option value="">Todas las categorías</option></select>
            </form>
            <div id="lista-torneos" class="movil-lista"></div>
        </section>

        <section id="vista-posiciones" class="movil-vista">
            <h2>Tabla de posiciones</h2>
            <div id="lista-posiciones" class="movil-lista"></div>
        </section>

        <section id="vista-cuenta" class="movil-vista">
            <h2>Mi cuenta</h2>

            <form id="form-login-movil" class="movil-formulario" novalidate>
                <label for="movil-correo">Correo electrónico</label>
                <input type="email" id="movil-correo" autocomplete="username" placeholder="ejemplo@gmail.com">
                <label for="movil-clave">Contraseña</label>
                <input type="password" id="movil-clave" autocomplete="current-password" placeholder="••••••••">
                <button type="submit" class="movil-boton">Iniciar sesión</button>
            </form>

            <div id="cuenta-sesion" hidden>
                <p class="movil-saludo">Hola, <strong id="cuenta-nombre"></strong> (<span id="cuenta-rol"></span>)</p>
                <button type="button" id="btn-salir-movil" class="movil-boton movil-boton-claro">Cerrar sesión</button>

                <div id="bloque-organizador" hidden>
                    <h3>Publicar torneo</h3>
                    <form id="form-torneo-movil" class="movil-formulario" novalidate>
                        <label for="t-nombre">Nombre (máx. 20)</label>
                        <input type="text" id="t-nombre" maxlength="20">
                        <label for="t-cancha">Cancha</label>
                        <input type="text" id="t-cancha" maxlength="60">
                        <label for="t-localidad">Localidad</label>
                        <select id="t-localidad"><option value="">Selecciona...</option></select>
                        <label for="t-categoria">Categoría</label>
                        <select id="t-categoria"><option value="">Selecciona...</option></select>
                        <label for="t-cupos">Cupos (par, 2 a 16)</label>
                        <input type="number" id="t-cupos" min="{{ config('limites.cupos.min') }}" max="{{ config('limites.cupos.max') }}" step="2" data-solo-numeros>
                        <label for="t-inicio">Fecha de inicio</label>
                        <input type="date" id="t-inicio" min="{{ config('limites.fechas.min') }}" max="{{ config('limites.fechas.max') }}">
                        <label for="t-fin">Fecha de fin (opcional)</label>
                        <input type="date" id="t-fin" min="{{ config('limites.fechas.min') }}" max="{{ config('limites.fechas.max') }}">
                        <label for="t-premio">Premio (COP)</label>
                        <input type="text" id="t-premio" inputmode="numeric" maxlength="8" placeholder="Entre 2000000 y 10000000" data-solo-numeros>
                        <button type="submit" class="movil-boton">Publicar torneo</button>
                    </form>

                    <h3>Mis torneos</h3>
                    <div id="lista-mis-torneos" class="movil-lista"></div>
                </div>
            </div>
        </section>
    </main>

    <nav class="movil-nav" aria-label="Navegación principal">
        <button type="button" class="movil-nav-boton activo" data-vista="torneos">Torneos</button>
        <button type="button" class="movil-nav-boton" data-vista="posiciones">Posiciones</button>
        <button type="button" class="movil-nav-boton" data-vista="cuenta">Cuenta</button>
    </nav>

    <dialog id="detalle-torneo" class="movil-dialogo">
        <div id="detalle-contenido"></div>
        <button type="button" id="cerrar-detalle" class="movil-boton">Cerrar</button>
    </dialog>
</body>
</html>
