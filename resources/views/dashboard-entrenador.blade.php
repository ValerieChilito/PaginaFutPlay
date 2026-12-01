<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>FutPlay - Panel Entrenador</title>
    <!-- CSS general del proyecto -->
    @vite(['resources/css/dashboard.css'])
    <!-- FontAwesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <!-- SweetAlert2 -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/sweetalert2@11/dist/sweetalert2.min.css">
        <!-- Librería SweetAlert2 -->
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <!-- Script de lógica -->
    <script>
        window.FUTPLAY_RUTAS = { login: "{{ route('login') }}", panel: "{{ route('panel') }}", salir: "{{ route('salir') }}" };
        window.FUTPLAY_SESION = @json($sesion, JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT);
    </script>
    @vite(['resources/js/auth.js', 'resources/js/dashboard-entrenador.js'])

</head>
<body>
    <style>
        body {
            margin: 0;
            padding: 0;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background-color: #f4f7f6;
        }

        .dashboard-container {
            display: flex;
            min-height: 100vh;
        }

        /* SIDEBAR ENTRENADOR */
        .sidebar-entrenador {
            width: 260px;
            background-color: #1b3b2b;
            color: #ffffff;
            display: flex;
            flex-direction: column;
            padding: 20px 15px;
            box-sizing: border-box;
            position: fixed;
            height: 100vh;
            left: 0;
            top: 0;
            z-index: 100;
        }

        .sidebar-entrenador h2 {
            color: #2a9d8f;
            font-size: 1.4rem;
            margin-bottom: 25px;
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .menu-nav {
            display: flex;
            flex-direction: column;
            gap: 8px;
            flex-grow: 1;
        }

        .menu-nav a {
            color: #e0e6ed;
            text-decoration: none;
            padding: 12px 15px;
            border-radius: 8px;
            display: flex;
            align-items: center;
            gap: 12px;
            font-size: 0.95rem;
            transition: all 0.3s ease;
        }

        .menu-nav a:hover, .menu-nav a.activo {
            background-color: #2a9d8f;
            color: #ffffff;
        }

        .sidebar-footer {
            display: flex;
            flex-direction: column;
            gap: 10px;
            margin-top: auto;
        }

        .btn-sidebar-home, .btn-sidebar-logout {
            width: 100%;
            padding: 10px;
            border: none;
            border-radius: 6px;
            cursor: pointer;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
            font-weight: 600;
            text-decoration: none;
            box-sizing: border-box;
        }

        .btn-sidebar-home {
            background-color: #264653;
            color: #ffffff;
        }

        .btn-sidebar-logout {
            background-color: #e76f51;
            color: #ffffff;
        }

        /* CONTENIDO PRINCIPAL */
        .content-main {
            margin-left: 260px;
            padding: 30px;
            width: calc(100% - 260px);
            box-sizing: border-box;
        }

        .top-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            background-color: #ffffff;
            padding: 20px 25px;
            border-radius: 12px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.05);
            margin-bottom: 25px;
            border-left: 5px solid #2a9d8f;
        }

        .top-header h1 {
            margin: 0 0 5px 0;
            font-size: 1.5rem;
            color: #1b3b2b;
        }

        .top-header p {
            margin: 0;
            color: #6c757d;
        }

        .card-panel {
            background-color: #ffffff;
            border-radius: 12px;
            padding: 25px;
            margin-bottom: 25px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.05);
        }

        .card-panel h3 {
            margin-top: 0;
            margin-bottom: 20px;
            color: #1b3b2b;
            display: flex;
            align-items: center;
            gap: 10px;
            font-size: 1.2rem;
            border-bottom: 2px solid #e9ecef;
            padding-bottom: 10px;
        }

        .form-grid-3 {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 18px;
        }

        .form-group-full {
            grid-column: span 3;
        }

        .form-control-custom {
            display: flex;
            flex-direction: column;
            gap: 6px;
        }

        .form-control-custom label {
            font-weight: 600;
            font-size: 0.9rem;
            color: #2b2d42;
        }

        .form-control-custom input, .form-control-custom select, .form-control-custom textarea {
            padding: 11px;
            border: 1px solid #ced4da;
            border-radius: 8px;
            font-size: 0.95rem;
            outline: none;
        }

        .form-control-custom input:focus, .form-control-custom select:focus {
            border-color: #2a9d8f;
        }

        .btn-green {
            background-color: #2a9d8f;
            color: #ffffff;
            border: none;
            padding: 10px 18px;
            border-radius: 8px;
            font-size: 0.95rem;
            font-weight: bold;
            cursor: pointer;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
            transition: background 0.3s ease;
        }

        .btn-green:hover {
            background-color: #21867a;
        }

        .btn-action-sm {
            background-color: #264653;
            color: white;
            border: none;
            padding: 7px 12px;
            border-radius: 6px;
            cursor: pointer;
            font-size: 0.85rem;
        }

        .tabla-estilo {
            width: 100%;
            border-collapse: collapse;
            margin-top: 10px;
        }

        .tabla-estilo th, .tabla-estilo td {
            padding: 12px 15px;
            text-align: left;
            border-bottom: 1px solid #e9ecef;
        }

        .tabla-estilo th {
            background-color: #e8f5e9;
            color: #1b3b2b;
            font-weight: 600;
        }

        .status-badge {
            padding: 6px 12px;
            border-radius: 20px;
            font-size: 0.85rem;
            font-weight: bold;
            display: inline-block;
        }

        .status-disponible { background-color: #d4edda; color: #155724; }
        .status-nodisponible { background-color: #f8d7da; color: #721c24; }
        .status-incapacitado { background-color: #fff3cd; color: #856404; }

        .notif-card {
            border-left: 4px solid #e76f51;
            background-color: #fff8f6;
            padding: 15px;
            border-radius: 8px;
            margin-bottom: 12px;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }
    </style>

    <div class="dashboard-container">
        
        <!-- SIDEBAR -->
        <aside class="sidebar-entrenador">
            <h2><i class="fa-solid fa-clipboard-user"></i>FutPlay Entrenador</h2>
            
            <nav class="menu-nav">
                <a href="#notificaciones" class="activo"><i class="fa-solid fa-bell"></i> Ofertas de Torneos</a>
                <a href="#mis-equipos"><i class="fa-solid fa-people-group"></i> Equipos y Horarios</a>
                <a href="#planificacion"><i class="fa-solid fa-person-running"></i> Plan de Entrenamientos</a>
                <a href="#postulaciones"><i class="fa-solid fa-clipboard-check"></i> Mis Respuestas</a>
            </nav>

            <div class="sidebar-footer">
                <a href="{{ route('inicio') }}" class="btn-sidebar-home"><i class="fa-solid fa-house"></i> Volver al Inicio</a>
                <button id="btn-cerrar-sesion" class="btn-sidebar-logout"><i class="fa-solid fa-right-from-bracket"></i> Cerrar Sesión</button>
            </div>
        </aside>

        <!-- CONTENIDO PRINCIPAL -->
        <main class="content-main">

            <!-- ENCABEZADO Y ESTADO DEL ENTRENADOR -->
            <header class="top-header">
                <div>
                    <h1>Panel Técnico del Entrenador</h1>
                    <p>Bienvenido, Director Técnico <strong id="nombre-entrenador" style="color: #2a9d8f;">Profesor</strong></p>
                </div>
                <div style="display: flex; align-items: center; gap: 15px;">
                    <div class="form-control-custom" style="margin: 0;">
                        <label for="selectEstadoEntrenador">Estado Actual:</label>
                        <select id="selectEstadoEntrenador" style="padding: 6px 12px;">
                            <option value="Disponible">🟢 Disponible</option>
                            <option value="No disponible">🔴 No disponible</option>
                            <option value="Incapacitado">🟡 Incapacitado</option>
                        </select>
                    </div>
                </div>
            </header>

            <!-- NOTIFICACIONES Y OFERTAS DE ORGANIZADORES -->
            <section class="card-panel" id="notificaciones">
                <h3><i class="fa-solid fa-envelope-open-text"></i> Torneos publicados por Organizadores (revisa la tarifa y decide)</h3>
                <div id="contenedor-notificaciones">
                    <!-- Se cargará mediante JavaScript -->
                </div>
            </section>

            <!-- PROGRAMACIÓN DE EQUIPOS Y HORARIOS -->
            <section class="card-panel" id="mis-equipos">
                <h3><i class="fa-solid fa-calendar-days"></i> Gestión de Equipo, Horarios y Sede</h3>
                
                <form id="form-nuevo-equipo" class="form-grid-3" style="margin-bottom: 20px;">
                    <div class="form-control-custom">
                        <label for="nombreEquipo">Nombre del Equipo</label>
                        <input type="text" id="nombreEquipo" placeholder="Ej. Leones FC Sub-17" required>
                    </div>
                    <div class="form-control-custom">
                        <label for="localidadEquipo">Localidad / Zona</label>
                        <input type="text" id="localidadEquipo" placeholder="Ej. Bosa / Chapinero" required>
                    </div>
                    <div class="form-control-custom">
                        <label for="canchaEquipo">Cancha / Sede Deportivo</label>
                        <input type="text" id="canchaEquipo" placeholder="Ej. Canchas El Campincito - Cancha 3" required>
                    </div>
                    <div class="form-control-custom">
                        <label for="diasEntreno">Días de Entrenamiento</label>
                        <input type="text" id="diasEntreno" placeholder="Ej. Lunes, Miércoles y Viernes" required>
                    </div>
                    <div class="form-control-custom">
                        <label for="horaEntreno">Hora de Entrenamiento</label>
                        <input type="time" id="horaEntreno" required>
                    </div>
                    <div class="form-control-custom">
                        <label for="categoriaEdad">Categoría por Edad</label>
                        <select id="categoriaEdad" required>
                            <option value="Infantil (8-12 años)">Infantil (8 - 12 años)</option>
                            <option value="Juvenil (13-17 años)">Juvenil (13 - 17 años)</option>
                            <option value="Mayores (18+ años)">Mayores (18+ años)</option>
                        </select>
                    </div>
                    <div class="form-group-full">
                        <button type="submit" class="btn-green">
                            <i class="fa-solid fa-plus-circle"></i> Registrar Equipo y Asignar Horario
                        </button>
                    </div>
                </form>

                <div style="overflow-x: auto;">
                    <table class="tabla-estilo">
                        <thead>
                            <tr>
                                <th>Equipo</th>
                                <th>Localidad y Sede</th>
                                <th>Días y Hora</th>
                                <th>Categoría</th>
                                <th>Acciones</th>
                            </tr>
                        </thead>
                        <tbody id="tabla-equipos-entrenador">
                            <!-- Se renderiza mediante JS -->
                        </tbody>
                    </table>
                </div>
            </section>

            <!-- ACTIVIDADES Y EJERCICIOS SEGÚN EDAD -->
            <section class="card-panel" id="planificacion">
                <h3><i class="fa-solid fa-stopwatch"></i> Planificación de Ejercicios por Edad</h3>
                <div class="form-grid-3">
                    <div class="form-control-custom">
                        <label for="filtroEdadPlan">Selecciona Categoría de Edad:</label>
                        <select id="filtroEdadPlan">
                            <option value="Infantil (8-12 años)">Infantil (8 - 12 años)</option>
                            <option value="Juvenil (13-17 años)">Juvenil (13 - 17 años)</option>
                            <option value="Mayores (18+ años)">Mayores (18+ años)</option>
                        </select>
                    </div>
                    <div class="form-group-full" id="detalle-ejercicios-categoria">
                        <!-- Carga dinámica del catálogo de ejercicios -->
                    </div>
                </div>
            </section>

            <!-- POSTULARSE COMO ENTRENADOR -->
            <section class="card-panel" id="postulaciones">
                <h3><i class="fa-solid fa-handshake"></i> Mis Respuestas a Ofertas</h3>
                <div style="overflow-x: auto;">
                    <table class="tabla-estilo">
                        <thead>
                            <tr>
                                <th>Torneo</th>
                                <th>Organizador</th>
                                <th>Sede y Fecha</th>
                                <th>Pago</th>
                                <th>Estado</th>
                                <th>Acción</th>
                            </tr>
                        </thead>
                        <tbody id="tabla-torneos-postulacion">
                            <!-- Se renderiza mediante JS -->
                        </tbody>
                    </table>
                </div>
            </section>

        </main>
    </div>
</body>
</html>