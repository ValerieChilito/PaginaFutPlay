@extends('layouts.panel')

@section('titulo', 'FutPlay - Panel Entrenador')

@push('estilos')
    @vite(['resources/css/dashboards/dashboardEntrenador.css'])
@endpush

@php
    $limites = config('limites.entrenador');
@endphp

@section('contenido')
    <div class="dashboard-container">
        <aside class="sidebar-entrenador">
            <h2><i class="fa-solid fa-clipboard-user"></i>FutPlay Entrenador</h2>

            <nav class="menu-nav">
                <a href="#notificaciones" data-seccion-destino="notificaciones" class="activo"><i class="fa-solid fa-bell"></i> Ofertas de Torneos</a>
                <a href="#mis-equipos" data-seccion-destino="mis-equipos"><i class="fa-solid fa-people-group"></i> Equipos y Horarios</a>
                <a href="#planificacion" data-seccion-destino="planificacion"><i class="fa-solid fa-person-running"></i> Plan de Entrenamientos</a>
                <a href="#postulaciones" data-seccion-destino="postulaciones"><i class="fa-solid fa-clipboard-check"></i> Mis Respuestas</a>
                <a href="#mi-sueldo" data-seccion-destino="mi-sueldo"><i class="fa-solid fa-money-bill-wave"></i> Mi Sueldo</a>
            </nav>

            <div class="sidebar-footer">
                <a href="{{ route('inicio') }}" class="btn-sidebar-home"><i class="fa-solid fa-house"></i> Volver al Inicio</a>
                <button type="button" class="btn-sidebar-logout" data-cerrar-sesion data-texto="Saldrás del panel de entrenador."><i class="fa-solid fa-right-from-bracket"></i> Cerrar Sesión</button>
            </div>
        </aside>

        <main class="content-main">
            <header class="top-header">
                <div>
                    <h1>Panel Técnico del Entrenador</h1>
                    <p>Bienvenido, Director Técnico <strong class="nombre-resaltado">{{ $sesion['nombre'] }}</strong></p>
                </div>
                <div class="header-estado">
                    <form action="{{ route('entrenador.disponibilidad') }}" method="POST" class="form-control-custom form-estado">
                        @csrf
                        <label for="selectEstadoEntrenador">Estado Actual:</label>
                        <select id="selectEstadoEntrenador" name="disponibilidad" data-autoenviar>
                            <option value="Disponible" @selected($perfil->disponibilidad === 'Disponible')>🟢 Disponible</option>
                            <option value="No disponible" @selected($perfil->disponibilidad === 'No disponible')>🔴 No disponible</option>
                            <option value="Incapacitado" @selected($perfil->disponibilidad === 'Incapacitado')>🟡 Incapacitado</option>
                        </select>
                    </form>
                </div>
            </header>

            @include('partials.mensajes')

            <section class="card-panel seccion-panel" id="seccion-notificaciones">
                <h3><i class="fa-solid fa-envelope-open-text"></i> Torneos publicados por Organizadores (revisa y decide)</h3>
                <div>
                    @forelse ($ofertas as $torneo)
                        <div class="notif-card">
                            <div>
                                <strong><i class="fa-solid fa-trophy"></i> {{ $torneo->nombre }}</strong>
                                — organiza {{ $torneo->organizador->nombre }}
                                <br><span class="detalle-oferta">
                                    <i class="fa-solid fa-location-dot"></i> {{ $torneo->cancha }}, {{ $torneo->localidad->nombre }} &nbsp;|&nbsp;
                                    <i class="fa-regular fa-calendar"></i> Inicia {{ $torneo->fecha_inicio->format('d/m/Y') }} &nbsp;|&nbsp;
                                    <i class="fa-solid fa-users"></i> {{ $torneo->cupos_maximos }} equipos &nbsp;|&nbsp;
                                    {{ $torneo->categoria->nombre_categoria }}
                                </span>
                            </div>
                            <form action="{{ route('entrenador.ofertas.responder', $torneo->id_torneo) }}" method="POST" class="acciones-oferta">
                                @csrf
                                <button type="submit" name="decision" value="Aceptada" class="btn-green"><i class="fa-solid fa-check"></i> Aceptar</button>
                                <button type="submit" name="decision" value="Rechazada" class="btn-rechazar"><i class="fa-solid fa-xmark"></i> Rechazar</button>
                            </form>
                        </div>
                    @empty
                        <p class="texto-suave">No hay torneos nuevos por revisar. Cuando un organizador publique uno, aparecerá aquí.</p>
                    @endforelse
                </div>
            </section>

            <section class="card-panel seccion-panel" id="seccion-mis-equipos">
                <h3><i class="fa-solid fa-calendar-days"></i> Gestión de Equipo, Horarios y Sede</h3>

                <form id="form-nuevo-equipo" action="{{ route('entrenador.equipos.store') }}" method="POST" class="form-grid-3 espaciado-inferior" novalidate>
                    @csrf
                    <div class="form-control-custom">
                        <label for="nombreEquipo">Nombre del Equipo</label>
                        <input type="text" id="nombreEquipo" name="nombre" value="{{ old('nombre') }}" maxlength="20" placeholder="Ej. Leones FC Sub-17" required>
                    </div>
                    <div class="form-control-custom">
                        <label for="localidadEquipo">Localidad / Zona</label>
                        <select id="localidadEquipo" name="id_localidad" required>
                            <option value="">Selecciona una localidad...</option>
                            @foreach ($localidades as $localidad)
                                <option value="{{ $localidad->id_localidad }}" @selected((string) old('id_localidad') === (string) $localidad->id_localidad)>{{ $localidad->nombre }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="form-control-custom">
                        <label for="canchaEquipo">Cancha / Sede Deportivo</label>
                        <input type="text" id="canchaEquipo" name="cancha" value="{{ old('cancha') }}" maxlength="60" placeholder="Ej. Canchas El Campincito - Cancha 3" required>
                    </div>
                    <div class="form-control-custom">
                        <label for="diasEntreno">Días de Entrenamiento</label>
                        <input type="text" id="diasEntreno" name="dias_entreno" value="{{ old('dias_entreno') }}" maxlength="60" placeholder="Ej. Lunes, Miércoles y Viernes" required>
                    </div>
                    <div class="form-control-custom">
                        <label for="horaEntreno">Hora de Entrenamiento</label>
                        <input type="time" id="horaEntreno" name="hora_entreno" value="{{ old('hora_entreno') }}" required>
                    </div>
                    <div class="form-control-custom">
                        <label for="categoriaEdad">Categoría por Edad</label>
                        <select id="categoriaEdad" name="id_categoria" required>
                            <option value="">Selecciona una categoría...</option>
                            @foreach ($categorias as $categoria)
                                <option value="{{ $categoria->id_categoria }}" @selected((string) old('id_categoria') === (string) $categoria->id_categoria)>{{ $categoria->nombre_categoria }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="form-group-full">
                        <button type="submit" class="btn-green">
                            <i class="fa-solid fa-plus-circle"></i> Registrar Equipo y Asignar Horario
                        </button>
                    </div>
                </form>

                <div class="tabla-scroll">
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
                        <tbody>
                            @forelse ($equipos as $equipo)
                                <tr>
                                    <td><strong>{{ $equipo->nombre }}</strong></td>
                                    <td>{{ $equipo->localidad->nombre }} - {{ $equipo->cancha }}</td>
                                    <td>{{ $equipo->dias_entreno }} a las {{ substr($equipo->hora_entreno, 0, 5) }}</td>
                                    <td><span class="status-badge status-disponible">{{ $equipo->categoria->nombre_categoria ?? '-' }}</span></td>
                                    <td>
                                        <form action="{{ route('entrenador.equipos.destroy', $equipo->id_equipo) }}" method="POST" class="form-en-linea" data-confirmar="¿Eliminar el equipo {{ $equipo->nombre }}?">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn-action-sm btn-peligro"><i class="fa-solid fa-trash"></i></button>
                                        </form>
                                    </td>
                                </tr>
                            @empty
                                <tr><td colspan="5" class="fila-vacia">No has configurado ningún equipo aún.</td></tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </section>

            <section class="card-panel seccion-panel" id="seccion-planificacion">
                <h3><i class="fa-solid fa-stopwatch"></i> Planificación de Ejercicios por Edad</h3>
                <div class="form-grid-3">
                    <div class="form-control-custom">
                        <label for="filtroEdadPlan">Selecciona Categoría de Edad:</label>
                        <select id="filtroEdadPlan">
                            <option value="infantil">Infantil (8 - 12 años)</option>
                            <option value="juvenil">Juvenil (13 - 17 años)</option>
                            <option value="mayores">Mayores (18+ años)</option>
                        </select>
                    </div>
                    <div class="form-group-full">
                        <div class="plan-ejercicios" data-plan="infantil">
                            <h4><i class="fa-solid fa-child"></i> Rutina Recomendada: Iniciación y Juego Ludotécnico</h4>
                            <ul>
                                <li><strong>Coordinación y Agilidad:</strong> Circuitos de aros, estacas y saltos suaves (20 min).</li>
                                <li><strong>Pases y Control:</strong> Pases en parejas con balón liviano N° 4 (20 min).</li>
                                <li><strong>Partido Recreativo:</strong> Juego adaptado 5v5 enfocado en diversión y reglas básicas (30 min).</li>
                            </ul>
                        </div>
                        <div class="plan-ejercicios" data-plan="juvenil">
                            <h4><i class="fa-solid fa-person-running"></i> Rutina Recomendada: Perfeccionamiento Técnico y Físico</h4>
                            <ul>
                                <li><strong>Resistencia Aeróbica:</strong> Intervalados con cambios de dirección y velocidad (25 min).</li>
                                <li><strong>Posicionamiento Táctico:</strong> Basculación defensiva y salidas en velocidad (30 min).</li>
                                <li><strong>Definición:</strong> Tiros a puerta bajo presión y centros por banda (25 min).</li>
                            </ul>
                        </div>
                        <div class="plan-ejercicios" data-plan="mayores">
                            <h4><i class="fa-solid fa-dumbbell"></i> Rutina Recomendada: Rendimiento y Estrategia Competitiva</h4>
                            <ul>
                                <li><strong>Trabajo de Presión Alta:</strong> Rondo de tenencia de balón 8v2 a alta intensidad (20 min).</li>
                                <li><strong>Estrategia a Balón Parado:</strong> Tiros libres, tiros de esquina ofensivos/defensivos (30 min).</li>
                                <li><strong>Fútbol Formal 11v11:</strong> Aplicación de la táctica de partido con análisis en tiempo real (40 min).</li>
                            </ul>
                        </div>
                    </div>
                </div>
            </section>

            <section class="card-panel seccion-panel" id="seccion-postulaciones">
                <h3><i class="fa-solid fa-handshake"></i> Mis Respuestas a Ofertas</h3>
                <div class="tabla-scroll">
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
                        <tbody>
                            @forelse ($respuestas as $respuesta)
                                <tr>
                                    <td><strong>{{ $respuesta->torneo->nombre }}</strong></td>
                                    <td>{{ $respuesta->torneo->organizador->nombre }}</td>
                                    <td>{{ $respuesta->torneo->cancha }}<br><small>Inicia {{ $respuesta->torneo->fecha_inicio->format('d/m/Y') }}</small></td>
                                    <td>{{ $respuesta->pago ? '$' . number_format($respuesta->pago, 0, ',', '.') . ' COP' : '—' }}</td>
                                    <td><span class="status-badge {{ $respuesta->estado === 'Aceptada' ? 'status-disponible' : 'status-nodisponible' }}">{{ $respuesta->estado }}</span></td>
                                    <td>
                                        <form action="{{ route('entrenador.ofertas.reconsiderar', $respuesta->id_torneo) }}" method="POST" class="form-en-linea">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn-action-sm"><i class="fa-solid fa-rotate-left"></i> Cambiar decisión</button>
                                        </form>
                                    </td>
                                </tr>
                            @empty
                                <tr><td colspan="6" class="fila-vacia">Aún no has respondido ninguna oferta.</td></tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </section>

            <section class="card-panel seccion-panel" id="seccion-mi-sueldo">
                <h3><i class="fa-solid fa-money-bill-wave"></i> Mi Sueldo como Entrenador</h3>
                <form id="form-sueldo-entrenador" action="{{ route('tarifa.guardar') }}" method="POST" class="form-grid-3" novalidate>
                    @csrf
                    <div class="form-control-custom">
                        <label for="sueldo">Sueldo (COP, entre ${{ number_format($limites['min'], 0, ',', '.') }} y ${{ number_format($limites['max'], 0, ',', '.') }})</label>
                        <input type="text" id="sueldo" name="sueldo" value="{{ old('sueldo', $perfil->sueldo) }}" inputmode="numeric" maxlength="7" placeholder="Ej. 2000000" data-solo-numeros
                            data-rango data-min-valor="{{ $limites['min'] }}" data-max-valor="{{ $limites['max'] }}" data-etiqueta="El sueldo" required>
                    </div>
                    <div class="form-group-full">
                        <button type="submit" class="btn-green"><i class="fa-solid fa-floppy-disk"></i> Guardar Sueldo</button>
                    </div>
                </form>
            </section>
        </main>
    </div>
@endsection

@push('scripts')
    @vite(['resources/js/componentes/bloqueoEntradas.js', 'resources/js/dashboards/entrenador.js'])
@endpush
