@extends('layouts.panel')

@section('titulo', 'FutPlay - Panel del Jugador')
@section('claseBody', 'body-dashboard')

@push('estilos')
    @vite(['resources/css/dashboards/dashboardJugador.css'])
@endpush

@php
    $sancionado = $sanciones->where('estado', 'Vigente')->isNotEmpty();
@endphp

@section('contenido')
    <div class="dashboard-container">
        <aside class="sidebar">
            <div class="sidebar-header">
                <i class="fa-solid fa-futbol logo-icon"></i>
                <h2>FutPlay Panel</h2>
            </div>

            <nav class="sidebar-menu">
                <button type="button" class="menu-item active" data-seccion-destino="perfil">
                    <i class="fa-solid fa-user"></i> <span>Mi Perfil</span>
                </button>
                <button type="button" class="menu-item" data-seccion-destino="equipos">
                    <i class="fa-solid fa-users"></i> <span>Mis Equipos</span>
                </button>
                <button type="button" class="menu-item" data-seccion-destino="torneos">
                    <i class="fa-solid fa-trophy"></i> <span>Torneos Activos</span>
                </button>
                <button type="button" class="menu-item" data-seccion-destino="tarjetas">
                    <i class="fa-solid fa-note-sticky"></i> <span>Tarjetas y Estado</span>
                </button>
                <button type="button" class="menu-item" data-seccion-destino="estadisticas">
                    <i class="fa-solid fa-chart-line"></i> <span>Estadísticas</span>
                </button>
            </nav>

            <div class="sidebar-footer">
                <a href="{{ route('inicio') }}" class="btn-volver">
                    <i class="fa-solid fa-house"></i> Volver al Inicio
                </a>
                <button type="button" class="btn-cerrar-sesion" data-cerrar-sesion data-texto="Saldrás de tu panel de jugador.">
                    <i class="fa-solid fa-right-from-bracket"></i> Cerrar Sesión
                </button>
            </div>
        </aside>

        <main class="dashboard-content">
            <header class="top-header">
                <div class="user-greeting">
                    <h1>Perfil de Jugador / Usuario</h1>
                    <p>Bienvenido, <strong>{{ $sesion['nombre'] }}</strong> (Rol: <span>Jugador</span>)</p>
                </div>
                <div class="header-acciones">
                    @if ($sancionado)
                        <span class="estado-badge sancionado">
                            <i class="fa-solid fa-circle-exclamation"></i> Sancionado
                        </span>
                    @else
                        <span class="estado-badge disponible">
                            <i class="fa-solid fa-circle-check"></i> Habilitado para Jugar
                        </span>
                    @endif
                    <button type="button" class="btn-logout-header" data-cerrar-sesion data-texto="Saldrás de tu panel de jugador.">
                        <i class="fa-solid fa-right-from-bracket"></i> Cerrar Sesión
                    </button>
                </div>
            </header>

            @include('partials.mensajes')

            <div id="seccion-perfil" class="seccion-panel activa">
                <div class="cards-grid">
                    <div class="card-metric">
                        <div class="icon-box green"><i class="fa-solid fa-shield-halved"></i></div>
                        <div>
                            <h3>Partidos Jugados</h3>
                            <span class="number">{{ $estadisticas->partidos ?? 0 }}</span>
                        </div>
                    </div>

                    <div class="card-metric">
                        <div class="icon-box gold"><i class="fa-solid fa-soccer-ball"></i></div>
                        <div>
                            <h3>Goles Anotados</h3>
                            <span class="number">{{ $estadisticas->goles ?? 0 }}</span>
                        </div>
                    </div>

                    <div class="card-metric">
                        <div class="icon-box yellow"><i class="fa-solid fa-square"></i></div>
                        <div>
                            <h3>Tarjetas Amarillas</h3>
                            <span class="number">{{ $estadisticas->amarillas ?? 0 }}</span>
                        </div>
                    </div>

                    <div class="card-metric">
                        <div class="icon-box red"><i class="fa-solid fa-square"></i></div>
                        <div>
                            <h3>Tarjetas Rojas</h3>
                            <span class="number">{{ $estadisticas->rojas ?? 0 }}</span>
                        </div>
                    </div>
                </div>

                <div class="tabla-contenedor espaciado-superior">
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
                        <tbody>
                            @forelse ($encuentros as $encuentro)
                                @php
                                    $rival = in_array($encuentro->id_equipo_local, $idsEquipos) ? $encuentro->visitante->nombre : $encuentro->local->nombre;
                                    $fecha = $encuentro->fecha->format('d/m/Y');
                                @endphp
                                <tr>
                                    <td>{{ $fecha }}</td>
                                    <td>{{ $rival }}</td>
                                    <td>{{ $encuentro->torneo->cancha }}</td>
                                    <td>{{ $encuentro->estado }}</td>
                                    <td>
                                        <button type="button" class="btn-ver" data-detalle-partido data-rival="{{ $rival }}" data-fecha="{{ $fecha }}" data-cancha="{{ $encuentro->torneo->cancha }}">Ver</button>
                                    </td>
                                </tr>
                            @empty
                                <tr><td colspan="5" class="fila-vacia">Aún no tienes encuentros programados.</td></tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>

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
                        <tbody>
                            @forelse ($equipos as $equipo)
                                <tr>
                                    <td>{{ $equipo->nombre }}</td>
                                    <td>{{ $equipo->categoria->nombre_categoria ?? '-' }}</td>
                                    <td>{{ $posiciones ?: '-' }}</td>
                                    <td>{{ $equipo->numero_camiseta ?: '-' }}</td>
                                    <td>-</td>
                                </tr>
                            @empty
                                <tr><td colspan="5" class="fila-vacia">Todavía no perteneces a ningún equipo. Inscríbete en un torneo para crear el tuyo.</td></tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>

            <div id="seccion-torneos" class="seccion-panel">
                <h3><i class="fa-solid fa-trophy"></i> Torneos Activos</h3>
                <div class="tabla-contenedor">
                    <table class="tabla-general">
                        <thead>
                            <tr>
                                <th>Nombre del Torneo</th>
                                <th>Sede</th>
                                <th>Fecha de Inicio</th>
                                <th>Premio</th>
                                <th>Cupos</th>
                                <th>Inscripción</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse ($torneos as $torneo)
                                <tr>
                                    <td><strong>{{ $torneo->nombre }}</strong><br><small>{{ $torneo->categoria->nombre_categoria }}</small></td>
                                    <td>{{ $torneo->cancha }}<br><small>{{ $torneo->localidad->nombre }}</small></td>
                                    <td>{{ $torneo->fecha_inicio->format('d/m/Y') }}</td>
                                    <td>${{ number_format($torneo->premio, 0, ',', '.') }}</td>
                                    <td>{{ $torneo->ocupados }} / {{ $torneo->cupos_maximos }}</td>
                                    <td>
                                        @if (in_array($torneo->id_torneo, $inscritos))
                                            <span class="texto-ok">Inscrito ✔</span>
                                        @elseif ($torneo->ocupados >= $torneo->cupos_maximos)
                                            <span class="texto-error">Cupos llenos</span>
                                        @else
                                            <form action="{{ route('jugador.inscribir', $torneo->id_torneo) }}" method="POST" class="form-inscribir" novalidate>
                                                @csrf
                                                <input type="text" name="nombre_equipo" maxlength="20" placeholder="Nombre de tu equipo" required>
                                                <button type="submit" class="btn-ver">Inscribir mi equipo</button>
                                            </form>
                                        @endif
                                    </td>
                                </tr>
                            @empty
                                <tr><td colspan="6" class="fila-vacia">Aún no hay torneos publicados. Vuelve pronto.</td></tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>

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
                        <tbody>
                            @forelse ($sanciones as $sancion)
                                <tr>
                                    <td>{{ \Illuminate\Support\Carbon::parse($sancion->fecha)->format('d/m/Y') }}</td>
                                    <td>{{ $sancion->torneo->nombre ?? '-' }}</td>
                                    <td>{{ $sancion->tipo }}</td>
                                    <td>{{ $sancion->motivo }}</td>
                                    <td>{{ $sancion->estado }}</td>
                                </tr>
                            @empty
                                <tr><td colspan="5" class="fila-vacia">Sin tarjetas ni sanciones. ¡Buen juego limpio!</td></tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>

            <div id="seccion-estadisticas" class="seccion-panel">
                <h3><i class="fa-solid fa-chart-line"></i> Rendimiento Deportivo</h3>
                <div class="cards-grid">
                    <div class="card-metric">
                        <div class="icon-box green"><i class="fa-solid fa-clock"></i></div>
                        <div>
                            <h3>Minutos Jugados</h3>
                            <span class="number">{{ $estadisticas->minutos ?? 0 }} min</span>
                        </div>
                    </div>

                    <div class="card-metric">
                        <div class="icon-box gold"><i class="fa-solid fa-handshake"></i></div>
                        <div>
                            <h3>Asistencias</h3>
                            <span class="number">{{ $estadisticas->asistencias ?? 0 }}</span>
                        </div>
                    </div>
                </div>
            </div>
        </main>
    </div>
@endsection

@push('scripts')
    @vite(['resources/js/dashboards/jugador.js'])
@endpush
