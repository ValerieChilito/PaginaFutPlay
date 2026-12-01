<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="csrf-token" content="<?php echo e(csrf_token()); ?>">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>FutPlay - Panel del Jugador</title>
    
    <!-- CSS Exclusivo del Dashboard -->
    <?php echo app('Illuminate\Foundation\Vite')(['resources/css/dashboard.css']); ?>
    
    <!-- Íconos FontAwesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    
    <!-- Alertas SweetAlert2 -->
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
</head>
<body class="body-dashboard">

    <div class="dashboard-container">
        <!-- BARRA LATERAL (SIDEBAR) -->
        <aside class="sidebar">
            <div class="sidebar-header">
                <i class="fa-solid fa-futbol logo-icon"></i>
                <h2>FutPlay Panel</h2>
            </div>

            <nav class="sidebar-menu">
                <button class="menu-item active" onclick="mostrarSeccion('perfil', this)">
                    <i class="fa-solid fa-user"></i> <span>Mi Perfil</span>
                </button>
                <button class="menu-item" onclick="mostrarSeccion('equipos', this)">
                    <i class="fa-solid fa-users"></i> <span>Mis Equipos</span>
                </button>
                <button class="menu-item" onclick="mostrarSeccion('torneos', this)">
                    <i class="fa-solid fa-trophy"></i> <span>Torneos Activos</span>
                </button>
                <button class="menu-item" onclick="mostrarSeccion('tarjetas', this)">
                    <i class="fa-solid fa-note-sticky"></i> <span>Tarjetas y Estado</span>
                </button>
                <button class="menu-item" onclick="mostrarSeccion('estadisticas', this)">
                    <i class="fa-solid fa-chart-line"></i> <span>Estadísticas</span>
                </button>
            </nav>

            <div class="sidebar-footer">
                <a href="<?php echo e(route('inicio')); ?>" class="btn-volver">
                    <i class="fa-solid fa-house"></i> Volver al Inicio
                </a>
                <button class="btn-cerrar-sesion" onclick="confirmarCierreSesion()">
                    <i class="fa-solid fa-right-from-bracket"></i> Cerrar Sesión
                </button>
            </div>
        </aside>

        <!-- CONTENIDO PRINCIPAL -->
        <main class="dashboard-content">

            <!-- HEADER SUPERIOR DEL PANEL -->
                        <header class="top-header">
    <div class="user-greeting">
        <h1>Perfil de Jugador / Usuario</h1>
        <p>Bienvenido, <strong id="nombre-usuario">Cargando...</strong> (Rol: <span id="rol-usuario">Jugador / Cliente</span>)</p>
    </div>
    <div class="header-acciones">
        <span class="estado-badge disponible" id="badgeEstado">
            <i class="fa-solid fa-circle-check"></i> Habilitado para Jugar
        </span>
        <!-- Botón estético y pequeño en la esquina superior derecha -->
        <button id="btn-cerrar-sesion-top" class="btn-logout-header">
            <i class="fa-solid fa-right-from-bracket"></i> Cerrar Sesión
        </button>
    </div>
</header>

<!-- SECCIÓN 1: MI PERFIL Y GENERAL -->
<div id="seccion-perfil" class="seccion-panel activa">
    <!-- MÉTRICAS / TARJETAS RESUMEN -->
    <div class="cards-grid">
        <div class="card-metric">
            <div class="icon-box green"><i class="fa-solid fa-shield-halved"></i></div>
            <div>
                <h3>Partidos Jugados</h3>
                <span class="number" id="stat-partidos">0</span>
            </div>
        </div>

        <div class="card-metric">
            <div class="icon-box gold"><i class="fa-solid fa-soccer-ball"></i></div>
            <div>
                <h3>Goles Anotados</h3>
                <span class="number" id="stat-goles">0</span>
            </div>
        </div>

        <div class="card-metric">
            <div class="icon-box yellow"><i class="fa-solid fa-square"></i></div>
            <div>
                <h3>Tarjetas Amarillas</h3>
                <span class="number" id="stat-amarillas">0</span>
            </div>
        </div>

        <div class="card-metric">
            <div class="icon-box red"><i class="fa-solid fa-square"></i></div>
            <div>
                <h3>Tarjetas Rojas</h3>
                <span class="number" id="stat-rojas">0</span>
            </div>
        </div>
    </div>

    <!-- TARIFA DEL JUGADOR -->
    <div class="tabla-contenedor" style="margin-top: 30px;">
        <h3><i class="fa-solid fa-money-bill-wave"></i> Mi Tarifa como Jugador</h3>
        <form id="form-tarifa-jugador" style="display:flex; gap:12px; align-items:flex-end; flex-wrap:wrap;">
            <div style="display:flex; flex-direction:column; gap:6px;">
                <label for="tarifaJugador" style="font-weight:600; font-size:0.9rem;">Pago esperado (COP, máx. $10.000.000)</label>
                <input type="number" id="tarifaJugador" placeholder="Ej. 2000000" min="1" max="10000000" step="1000" required style="padding:10px; border:1px solid #ced4da; border-radius:8px; min-width:260px;">
            </div>
            <button type="submit" class="btn-tabla" style="padding:11px 18px;">Guardar tarifa</button>
        </form>
    </div>

    <!-- TABLA DE PRÓXIMOS ENCUENTROS -->
    <div class="tabla-contenedor" style="margin-top: 30px;">
        <h3><i class="fa-solid fa-calendar-days"></i> Próximos Encuentros Programados</h3>
        <table class="tabla-general">
            <thead>
                <tr>
                    <th>Fecha</th>
                    <th>Rival</th>
                    <th>Cancha</th>
                    <th>Estado</th>
                    <th>Acciones</th>
                </tr>
            </thead>
            <tbody id="tabla-encuentros-body">
                <!-- Se rellena automáticamente con JS según el usuario -->
            </tbody>
        </table>
    </div>
</div>

            <!-- SECCIÓN 2: MIS EQUIPOS -->
<div id="seccion-equipos" class="seccion-panel">
    <h3><i class="fa-solid fa-users"></i> Mis Equipos Registrados</h3>
    <div class="tabla-contenedor">
        <table class="tabla-general">
            <thead>
                <tr>
                    <th>Equipo</th>
                    <th>Categoría</th>
                    <th>Posición Jugador</th>
                    <th>Dorsal</th>
                    <th>Acción</th>
                </tr>
            </thead>
            <tbody id="tabla-equipos-body">
                <!-- Se renderiza desde JS -->
            </tbody>
        </table>
    </div>
</div>

<!-- SECCIÓN 3: TORNEOS ACTIVOS -->
<div id="seccion-torneos" class="seccion-panel">
    <h3><i class="fa-solid fa-trophy"></i> Torneos Activos</h3>
    <div class="tabla-contenedor">
        <table class="tabla-general">
            <thead>
                <tr>
                    <th>Nombre del Torneo</th>
                    <th>Sede</th>
                    <th>Fecha de Inicio</th>
                    <th>Cupos</th>
                    <th>Inscripción</th>
                </tr>
            </thead>
            <tbody id="tabla-torneos-body">
                <!-- Se renderiza desde JS -->
            </tbody>
        </table>
    </div>
</div>

<!-- SECCIÓN 4: TARJETAS Y ESTADO DISCIPLINARIO -->
<div id="seccion-tarjetas" class="seccion-panel">
    <h3><i class="fa-solid fa-triangle-exclamation"></i> Estado Disciplinario e Historial de Tarjetas</h3>
    <div class="tabla-contenedor">
        <table class="tabla-general">
            <thead>
                <tr>
                    <th>Fecha</th>
                    <th>Torneo</th>
                    <th>Tipo de Sanción / Tarjeta</th>
                    <th>Motivo</th>
                    <th>Estado</th>
                </tr>
            </thead>
            <tbody id="tabla-tarjetas-body">
                <!-- Se renderiza desde JS -->
            </tbody>
        </table>
    </div>
</div>

<!-- SECCIÓN 5: ESTADÍSTICAS / RENDIMIENTO DEPORTIVO -->
<div id="seccion-estadisticas" class="seccion-panel">
    <h3><i class="fa-solid fa-chart-line"></i> Rendimiento Deportivo</h3>
    <div class="cards-grid">
        <div class="card-metric">
            <div class="icon-box green"><i class="fa-solid fa-clock"></i></div>
            <div>
                <h3>Minutos Jugados</h3>
                <span class="number" id="stat-minutos">0 min</span>
            </div>
        </div>

        <div class="card-metric">
            <div class="icon-box gold"><i class="fa-solid fa-handshake"></i></div>
            <div>
                <h3>Asistencias</h3>
                <span class="number" id="stat-asistencias">0</span>
            </div>
        </div>
    </div>
</div>

    <!-- SCRIPT DE INTERACTIVIDAD -->
    <script>
        // Función para cambiar entre pestañas del panel lateral de manera interactiva
        function mostrarSeccion(idSeccion, boton) {
            // Ocultar todas las secciones
            const secciones = document.querySelectorAll('.seccion-panel');
            secciones.forEach(sec => sec.classList.remove('activa'));

            // Quitar clase activa de los botones del menú
            const botones = document.querySelectorAll('.menu-item');
            botones.forEach(btn => btn.classList.remove('active'));

            // Mostrar la sección seleccionada
            const seccionAObjetivo = document.getElementById('seccion-' + idSeccion);
            if(seccionAObjetivo) {
                seccionAObjetivo.classList.add('activa');
            }

            // Activar botón pulsado
            boton.classList.add('active');
        }

        // Alerta interactiva con SweetAlert2 para ver partido
        function verDetallePartido(rival, fecha, cancha) {
            Swal.fire({
                title: '<strong>Detalle del Partido</strong>',
                icon: 'info',
                html: `
                    <div style="text-align: left; font-size: 1rem; line-height: 1.8;">
                        <p><i class="fa-solid fa-shield-halved"></i> <strong>Rival:</strong> ${rival}</p>
                        <p><i class="fa-regular fa-calendar"></i> <strong>Fecha:</strong> ${fecha}</p>
                        <p><i class="fa-solid fa-location-dot"></i> <strong>Cancha:</strong> ${cancha}</p>
                        <p><i class="fa-solid fa-user-ninja"></i> <strong>Convocatoria:</strong> Confirmada</p>
                    </div>
                `,
                confirmButtonText: 'Entendido',
                confirmButtonColor: '#1b4332'
            });
        }

        // Alerta con SweetAlert2 para cierre de sesión
        function confirmarCierreSesion() {
            Swal.fire({
                title: '¿Cerrar Sesión?',
                text: "Saldrás de tu panel de jugador.",
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#d33',
                cancelButtonColor: '#1b4332',
                confirmButtonText: 'Sí, salir',
                cancelButtonText: 'Cancelar'
            }).then((result) => {
                if (result.isConfirmed) {
                    FutPlayAuth.cerrarSesion();
                }
            });
        }
    </script>
    <script>
        window.FUTPLAY_RUTAS = { login: "<?php echo e(route('login')); ?>", panel: "<?php echo e(route('panel')); ?>", salir: "<?php echo e(route('salir')); ?>" };
        window.FUTPLAY_SESION = <?php echo json_encode($sesion, JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT, 512) ?>;
    </script>
    <?php echo app('Illuminate\Foundation\Vite')(['resources/js/auth.js', 'resources/js/dashboard.js']); ?>
</body>
</html><?php /**PATH C:\Users\CHILITO\Downloads\FutPlay\resources\views/dashboard.blade.php ENDPATH**/ ?>