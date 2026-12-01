<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Iniciar Sesión - FutPlay</title>
    @vite(['resources/css/estilos.css', 'resources/css/alertas.css'])
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body class="pagina-formulario">
    <header class="header-principal">
        <div class="logo-container">
            <a href="{{ route('inicio') }}">
                <img src="{{ Vite::asset('resources/images/LogoFP.png') }}" alt="Logo FutPlay" class="logo-img">
            </a>
        </div>
        <nav class="navegacion">
            <a href="{{ route('inicio') }}" class="nav-btn"><i class="fa-solid fa-house"></i> Inicio</a>
            <a href="{{ route('login') }}" class="nav-btn active"><i class="fa-solid fa-right-to-bracket"></i> Iniciar Sesión</a>
            <a href="{{ route('registro') }}" class="nav-btn btn-highlight"><i class="fa-solid fa-user-plus"></i> Registrarse</a>
        </nav>
    </header>

    <main class="pagina-formulario">
        <div class="contenedor-formulario">
            <h2>Ingreso a FutPlay</h2>

            @include('partials.mensajes')

            <!-- Los datos se envían por POST a index.php; la validación se hace en el controlador (PHP) -->
            <form id="form-login" action="{{ route('login.enviar') }}" method="POST" novalidate>
                @csrf

                <div class="form-group">
                    <label for="correo">Correo Electrónico:</label>
                    <input type="email" id="correo" name="correo" value="{{ old('correo') }}" placeholder="ejemplo@gmail.com">
                </div>

                <div class="form-group">
                    <label for="contrasena">Contraseña:</label>
                    <input type="password" id="contrasena" name="contrasena" autocomplete="current-password" placeholder="••••••••">
                </div>

                <button type="submit" class="btn-submit">Iniciar Sesión</button>

                <p class="form-footer-link">
                    <a href="{{ route('recuperar') }}">¿Olvidaste tu contraseña?</a>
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
    @vite(['resources/js/verpassword.js', 'resources/js/formularios.js'])
</body>
</html>
