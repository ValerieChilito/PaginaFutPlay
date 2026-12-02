<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>FutPlay - Plataforma de Torneos</title>


    <!-- Librería de Iconos FontAwesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

    <!-- Librería SweetAlert2 para mensajes emergentes -->
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <script>window.FUTPLAY_RUTAS = { login: "<?php echo e(route('login')); ?>", registro: "<?php echo e(route('registro')); ?>" };</script>
    <?php echo app('Illuminate\Foundation\Vite')(['resources/js/main.js']); ?>

    <?php echo app('Illuminate\Foundation\Vite')(['resources/css/estilos.css']); ?>
</head>
<body>

    <header class="header-principal">
        <div class="logo-container">
            <a href="<?php echo e(route('inicio')); ?>">
                <img src="<?php echo e(Vite::asset('resources/images/LogoFP.png')); ?>" alt="Logo FutPlay" class="logo-img">
            </a>
        </div>
        <nav class="navegacion">
            <a href="<?php echo e(route('inicio')); ?>" class="nav-btn active"><i class="fa-solid fa-house"></i> Inicio</a>
            <a href="<?php echo e(route('login')); ?>" class="nav-btn"><i class="fa-solid fa-right-to-bracket"></i> Iniciar Sesión</a>
            <a href="<?php echo e(route('registro')); ?>" class="nav-btn btn-highlight"><i class="fa-solid fa-user-plus"></i> Registrarse</a>
        </nav>
    </header>

    <!-- Banner con botón dinámico -->
    <section class="banner-bienvenida">
        <h1>Bienvenido a la Plataforma de Torneos FutPlay</h1>
        <p>¡Organiza, compite y gestiona tus equipos y estadísticas en un solo lugar!</p>
        <button id="btnUnirseTorneo" class="btn-principal">
            <i class="fa-solid fa-trophy"></i> Unirse al Torneo
        </button>
    </section>

    <!-- Las 3 Tablas / Tarjetas Interactivas -->
    <section class="contenedor-cards">
        <div class="card-feature" id="cardGestion">
            <div class="card-icon"><i class="fa-solid fa-people-group"></i></div>
            <h3>Gestión de Equipos</h3>
            <p>Registra tu plantilla de jugadores, cuerpo técnico y escudos.</p>
            <span class="card-badge"><i class="fa-solid fa-arrow-pointer"></i> Haz clic para ver</span>
        </div>

        <div class="card-feature" id="cardPosiciones">
            <div class="card-icon"><i class="fa-solid fa-ranking-star"></i></div>
            <h3>Tablas de Posiciones</h3>
            <p>Consulta goles, puntos y faltas en tiempo real según los resultados.</p>
            <span class="card-badge"><i class="fa-solid fa-arrow-pointer"></i> Haz clic para ver</span>
        </div>

        <div class="card-feature" id="cardProgramacion">
            <div class="card-icon"><i class="fa-solid fa-calendar-days"></i></div>
            <h3>Programación de Partidos</h3>
            <p>Entérate de las fechas, canchas y arbitrajes asignados.</p>
            <span class="card-badge"><i class="fa-solid fa-arrow-pointer"></i> Haz clic para ver</span>
        </div>
    </section>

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
</body>
</html>
<?php /**PATH C:\Users\CHILITO\Downloads\FutPlay\resources\views/inicio.blade.php ENDPATH**/ ?>