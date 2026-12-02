<?php $__env->startSection('titulo', 'FutPlay - Plataforma de Torneos'); ?>
<?php $__env->startSection('menuActivo', 'inicio'); ?>

<?php $__env->startPush('cabeza'); ?>
    <?php echo app('Illuminate\Foundation\Vite')(['resources/css/paginas/inicio.css', 'resources/css/componentes/modales.css']); ?>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <script>window.FUTPLAY_RUTAS = { login: "<?php echo e(route('login')); ?>", registro: "<?php echo e(route('registro')); ?>" };</script>
<?php $__env->stopPush(); ?>

<?php $__env->startSection('contenido'); ?>
    <section class="banner-bienvenida">
        <h1>Bienvenido a la Plataforma de Torneos FutPlay</h1>
        <p>¡Organiza, compite y gestiona tus equipos y estadísticas en un solo lugar!</p>
        <button id="btnUnirseTorneo" class="btn-principal">
            <i class="fa-solid fa-trophy"></i> Unirse al Torneo
        </button>
    </section>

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

    <script type="application/json" id="datos-inicio"><?php echo json_encode($datosInicio, JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT, 512) ?></script>
<?php $__env->stopSection(); ?>

<?php $__env->startPush('scripts'); ?>
    <?php echo app('Illuminate\Foundation\Vite')(['resources/js/paginas/inicio.js']); ?>
<?php $__env->stopPush(); ?>

<?php echo $__env->make('layouts.publico', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\Users\CHILITO\Desktop\FutPlay\resources\views/inicio.blade.php ENDPATH**/ ?>