<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>FutPlay - Panel Árbitro</title>
    <!-- CSS de la plataforma -->
    @vite(['resources/css/dashboard.css'])
    <!-- FontAwesome para íconos -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <!-- SweetAlert2 CSS -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/sweetalert2@11/dist/sweetalert2.min.css">
    
    <!-- SweetAlert2 JS -->
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <!-- Script de lógica arbitral -->
    <script>
        window.FUTPLAY_RUTAS = { login: "{{ route('login') }}", panel: "{{ route('panel') }}", salir: "{{ route('salir') }}" };
        window.FUTPLAY_SESION = @json($sesion, JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT);
    </script>
    @vite(['resources/js/auth.js', 'resources/js/dashboard-arbitro.js'])

    <!-- Estilos específicos para el Panel del Árbitro en Tonos Naranja -->
</head>
<body>
    <style>
        body {
            margin: 0;
            padding: 0;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background-color: #fcf8f5;
        }

        .dashboard-container {
            display: flex;
            min-height: 100vh;
        }

        /* BARRA LATERAL (SIDEBAR NARANJA) */
        .sidebar-arbitro {
            width: 260px;
            background-color: #2c3e50;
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

        .sidebar-arbitro h2 {
            color: #e67e22;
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
            color: #ecf0f1;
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
            background-color: #e67e22;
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
            background-color: #34495e;
            color: #ffffff;
        }

        .btn-sidebar-logout {
            background-color: #d35400;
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
            border-left: 5px solid #e67e22;
        }

        .top-header h1 {
            margin: 0 0 5px 0;
            font-size: 1.5rem;
            color: #2c3e50;
        }

        .top-header p {
            margin: 0;
            color: #7f8c8d;
        }

        .badge-rol {
            background-color: #fef5ec;
            color: #d35400;
            padding: 6px 14px;
            border-radius: 20px;
            font-size: 0.85rem;
            font-weight: bold;
            display: inline-flex;
            align-items: center;
            gap: 6px;
            border: 1px solid #f39c12;
        }

        /* TARJETAS Y CONTENEDORES */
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
            color: #d35400;
            display: flex;
            align-items: center;
            gap: 10px;
            font-size: 1.2rem;
            border-bottom: 2px solid #fbeee6;
            padding-bottom: 10px;
        }

        .form-grid-3 {
            display: grid;
            grid-template-columns: 1fr 1fr 1fr;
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
            color: #34495e;
        }

        .form-control-custom input, .form-control-custom select, .form-control-custom textarea {
            padding: 12px;
            border: 1px solid #bdc3c7;
            border-radius: 8px;
            font-size: 0.95rem;
            outline: none;
            transition: border-color 0.2s;
        }

        .form-control-custom input:focus, .form-control-custom select:focus {
            border-color: #e67e22;
        }

        /* BOTONES NARANJAS */
        .btn-orange {
            background-color: #e67e22;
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

        .btn-orange:hover {
            background-color: #d35400;
        }

        .btn-action-sm {
            background-color: #34495e;
            color: white;
            border: none;
            padding: 7px 12px;
            border-radius: 6px;
            cursor: pointer;
            font-size: 0.85rem;
            display: inline-flex;
            align-items: center;
            gap: 6px;
        }

        .btn-action-sm:hover {
            background-color: #2c3e50;
        }

        /* TABLAS */
        .tabla-estilo {
            width: 100%;
            border-collapse: collapse;
            margin-top: 10px;
        }

        .tabla-estilo th, .tabla-estilo td {
            padding: 14px 16px;
            text-align: left;
            border-bottom: 1px solid #ecf0f1;
        }

        .tabla-estilo th {
            background-color: #fef5ec;
            color: #d35400;
            font-weight: 600;
        }

        .badge-pago {
            color: #27ae60;
            font-weight: bold;
        }
    </style>

    <div class="dashboard-container">
        
        <!-- BARRA LATERAL -->
        <aside class="sidebar-arbitro">
            <h2><i class="fa-solid fa-hand"></i> FutPlay Árbitros</h2>
            
            <nav class="menu-nav">
                <a href="#convocatorias" class="activo"><i class="fa-solid fa-bullhorn"></i> Convocatorias</a>
                <a href="#partidos-asignados"><i class="fa-solid fa-calendar-check"></i> Partidos Asignados</a>
                <a href="#perfil-arbitral"><i class="fa-solid fa-id-card"></i> Mi Perfil Arbitral</a>
            </nav>

            <div class="sidebar-footer">
                <a href="{{ route('inicio') }}" class="btn-sidebar-home"><i class="fa-solid fa-house"></i> Volver al Inicio</a>
                <button id="btn-cerrar-sesion" class="btn-sidebar-logout"><i class="fa-solid fa-right-from-bracket"></i> Cerrar Sesión</button>
            </div>
        </aside>

        <!-- CONTENIDO PRINCIPAL -->
        <main class="content-main">

            <!-- ENCABEZADO SUPERIOR -->
            <header class="top-header">
                <div>
                    <h1>Panel de Juzgamiento y Arbitraje</h1>
                    <p>Árbitro: <strong id="nombre-arbitro" style="color: #d35400;">Cargando...</strong></p>
                </div>
                <div>
                    <span class="badge-rol"><i class="fa-solid fa-whistle"></i> Árbitro Oficial</span>
                </div>
            </header>

            <!-- MI PERFIL ARBITRAL (EDITABLE) -->
            <section class="card-panel" id="perfil-arbitral">
                <h3><i class="fa-solid fa-user-gear"></i> Configuración de Perfil Arbitral</h3>
                <form id="form-perfil-arbitral" class="form-grid-3">
                    <div class="form-control-custom">
                        <label for="categoriaArbitro">Categoría Arbitral</label>
                        <select id="categoriaArbitro" required>
                            <option value="Aficionado / Local">Aficionado / Local</option>
                            <option value="Departamental / Liga">Departamental / Liga</option>
                            <option value="Nacional / Profesional">Nacional / Profesional</option>
                        </select>
                    </div>

                    <div class="form-control-custom">
                        <label for="experienciaAnos">Años de Experiencia</label>
                        <input type="number" id="experienciaAnos" placeholder="Ej. 4" min="0" required>
                    </div>

                    <div class="form-control-custom">
                        <label for="tarifaPartido">Tarifa por Partido Dirigido (COP) — sin sueldo fijo</label>
                        <input type="number" id="tarifaPartido" placeholder="Ej. 80000" min="1" step="5000" required>
                    </div>

                    <div class="form-group-full" style="margin-top: 10px;">
                        <button type="submit" class="btn-orange">
                            <i class="fa-solid fa-floppy-disk"></i> Guardar Configuración de Perfil
                        </button>
                    </div>
                </form>
            </section>

            <!-- SOLICITUDES DE ÁRBITROS DISPONIBLES (CONVOCATORIAS) -->
            <section class="card-panel" id="convocatorias">
                <h3><i class="fa-solid fa-briefcase"></i> Convocatorias de Juzgamiento Disponibles</h3>
                <div style="overflow-x: auto;">
                    <table class="tabla-estilo">
                        <thead>
                            <tr>
                                <th>Torneo</th>
                                <th>Fecha</th>
                                <th>Sede</th>
                                <th>Pago Estimado</th>
                                <th>Acción</th>
                            </tr>
                        </thead>
                        <tbody id="tabla-convocatorias-arbitros">
                            <tr>
                                <td colspan="5" style="text-align: center; color: #888; padding: 20px;">
                                    Cargando convocatorias activas...
                                </td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </section>

            <!-- PARTIDOS ASIGNADOS Y REGISTRO DE PLANILLA -->
            <section class="card-panel" id="partidos-asignados">
                <h3><i class="fa-solid fa-clipboard-list"></i> Partidos Asignados y Planillas</h3>
                <div style="overflow-x: auto;">
                    <table class="tabla-estilo">
                        <thead>
                            <tr>
                                <th>Fecha y Hora</th>
                                <th>Torneo</th>
                                <th>Encuentro</th>
                                <th>Cancha / Sede</th>
                                <th>Estado</th>
                                <th>Acción</th>
                            </tr>
                        </thead>
                        <tbody id="tabla-partidos-asignados">
                            <tr>
                                <td colspan="6" style="text-align: center; color: #888; padding: 20px;">
                                    No tienes partidos asignados actualmente.
                                </td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </section>

        </main>
    </div>
</body>
</html>
<form method="POST" action="{{ route('tarifa.guardar') }}">
    @csrf
    <select name="nivel" required>
        @foreach (config('tarifas') as $codigo => $nivel)
            <option value="{{ $codigo }}">{{ $nivel['etiqueta'] }}</option>
        @endforeach
    </select>

    <input type="text" name="categoria" placeholder="ej. arbitro_unico, terna, juez_central" required>
    <input type="number" name="tarifa" min="1" placeholder="Tarifa en COP" required>
    <button type="submit">Guardar tarifa</button>

    @error('tarifa') <p>{{ $message }}</p> @enderror
</form>s