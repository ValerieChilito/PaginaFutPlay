@extends('layouts.panel')

@section('titulo', 'FutPlay - Panel Organizador')

@push('estilos')
    @vite(['resources/css/dashboards/dashboardOrganizador.css'])
@endpush

@php
    $limites = config('limites');
@endphp

@section('contenido')
    <div class="dashboard-container">
        <aside class="sidebar">
            <h2><i class="fa-solid fa-trophy"></i> FP Organizador</h2>
            <nav class="menu-nav">
                <a href="#mis-torneos" data-seccion-destino="mis-torneos" class="activo"><i class="fa-solid fa-list-check"></i> Mis Torneos</a>
                <a href="#crear-torneo" data-seccion-destino="crear-torneo"><i class="fa-solid fa-plus-circle"></i> Crear Torneo</a>
                <a href="#solicitar-arbitros" data-seccion-destino="solicitar-arbitros"><i class="fa-solid fa-bullhorn"></i> Solicitar Árbitros</a>
                <a href="#equipos-inscritos" data-seccion-destino="equipos-inscritos"><i class="fa-solid fa-users"></i> Equipos Inscritos</a>
            </nav>
            <div class="sidebar-footer">
                <a href="{{ route('inicio') }}" class="btn-sidebar-home"><i class="fa-solid fa-house"></i> Volver al Inicio</a>
                <button type="button" class="btn-sidebar-logout" data-cerrar-sesion data-texto="Saldrás de tu panel de organizador."><i class="fa-solid fa-right-from-bracket"></i> Cerrar Sesión</button>
            </div>
        </aside>

        <main class="content-main">
            <header class="top-header">
                <div>
                    <h1>Perfil de Organizador</h1>
                    <p>Bienvenido, <strong class="nombre-resaltado">{{ $sesion['nombre'] }}</strong></p>
                </div>
                <div>
                    <span class="badge-rol"><i class="fa-solid fa-circle-check"></i> Organizador de Torneos</span>
                </div>
            </header>

            @include('partials.mensajes')

            <section class="card-panel seccion-panel" id="seccion-mis-torneos">
                <h3><i class="fa-solid fa-trophy"></i> Mis Torneos Publicados</h3>
                <div class="tabla-scroll">
                    <table class="tabla-estilo">
                        <thead>
                            <tr>
                                <th>Torneo</th>
                                <th>Localidad</th>
                                <th>Categoría</th>
                                <th>Cancha</th>
                                <th>Premio</th>
                                <th>Fecha Inicio</th>
                                <th>Fecha Fin</th>
                                <th>Cupos</th>
                                <th>Estado</th>
                                <th>Acciones</th>
                            </tr>
                        </thead>
                        <tbody id="tabla-torneos-organizador">
                            @forelse ($torneos as $torneo)
                                <tr>
                                    <td><strong>{{ $torneo->nombre }}</strong></td>
                                    <td>{{ $torneo->localidad->nombre }}</td>
                                    <td>{{ $torneo->categoria->nombre_categoria }}</td>
                                    <td>{{ $torneo->cancha }}</td>
                                    <td>${{ number_format($torneo->premio, 0, ',', '.') }}</td>
                                    <td>{{ $torneo->fecha_inicio->format('d/m/Y') }}</td>
                                    <td>{{ $torneo->fecha_fin ? $torneo->fecha_fin->format('d/m/Y') : 'No definida' }}</td>
                                    <td>{{ $torneo->cupos_maximos }}</td>
                                    <td>{{ $torneo->estado }}</td>
                                    <td>
                                        <form action="{{ route('torneos.destroy', $torneo->id_torneo) }}" method="POST" class="form-en-linea" data-confirmar="¿Eliminar el torneo {{ $torneo->nombre }}? Esta acción no se puede deshacer.">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn-del-sm"><i class="fa-solid fa-trash"></i> Eliminar</button>
                                        </form>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="10" class="fila-vacia">No has publicado ningún torneo aún.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </section>

            <section class="card-panel seccion-panel" id="seccion-crear-torneo">
                <h3><i class="fa-solid fa-bullhorn"></i> Publicar Nuevo Torneo</h3>

                <form id="form-crear-torneo" action="{{ route('torneos.store') }}" method="POST" class="form-grid-2" novalidate
                    data-fecha-min="{{ $limites['fechas']['min'] }}" data-fecha-max="{{ $limites['fechas']['max'] }}"
                    data-cupo-min="{{ $limites['cupos']['min'] }}" data-cupo-max="{{ $limites['cupos']['max'] }}">
                    @csrf

                    <div class="form-control-custom">
                        <label for="nombre">Nombre del Torneo (Máx. 20 carac.)</label>
                        <input type="text" id="nombre" name="nombre" value="{{ old('nombre') }}" maxlength="20" placeholder="Ej. Copa Verano" required>
                    </div>

                    <div class="form-control-custom">
                        <label for="id_localidad">Localidad</label>
                        <select id="id_localidad" name="id_localidad" required>
                            <option value="">Selecciona una localidad...</option>
                            @foreach ($localidades as $localidad)
                                <option value="{{ $localidad->id_localidad }}" @selected((string) old('id_localidad') === (string) $localidad->id_localidad)>{{ $localidad->nombre }}</option>
                            @endforeach
                        </select>
                    </div>

                    <div class="form-control-custom">
                        <label for="id_categoria">Categoría</label>
                        <select id="id_categoria" name="id_categoria" required>
                            <option value="">Selecciona una categoría...</option>
                            @foreach ($categorias as $categoria)
                                <option value="{{ $categoria->id_categoria }}" @selected((string) old('id_categoria') === (string) $categoria->id_categoria)>{{ $categoria->nombre_categoria }}</option>
                            @endforeach
                        </select>
                    </div>

                    <div class="form-control-custom">
                        <label for="cupos_maximos">Cupos Máximos (par, máx. {{ $limites['cupos']['max'] }})</label>
                        <input type="number" id="cupos_maximos" name="cupos_maximos" value="{{ old('cupos_maximos') }}" min="{{ $limites['cupos']['min'] }}" max="{{ $limites['cupos']['max'] }}" step="2" placeholder="Ej. 16" data-solo-numeros required>
                    </div>

                    <div class="form-control-custom">
                        <label for="cancha">Cancha</label>
                        <input type="text" id="cancha" name="cancha" value="{{ old('cancha') }}" maxlength="60" placeholder="Ej. Cancha El Campincito" required>
                    </div>

                    <div class="form-control-custom">
                        <label for="premio">Precio del Premio (COP, entre ${{ number_format($limites['premio']['min'], 0, ',', '.') }} y ${{ number_format($limites['premio']['max'], 0, ',', '.') }})</label>
                        <input type="text" id="premio" name="premio" value="{{ old('premio') }}" inputmode="numeric" maxlength="8" placeholder="Ej. 5000000" data-solo-numeros
                            data-rango data-min-valor="{{ $limites['premio']['min'] }}" data-max-valor="{{ $limites['premio']['max'] }}" data-etiqueta="El premio" required>
                    </div>

                    <div class="form-control-custom">
                        <label for="fecha_inicio">Fecha de Inicio (2026 - 2027)</label>
                        <input type="date" id="fecha_inicio" name="fecha_inicio" value="{{ old('fecha_inicio') }}" min="{{ $limites['fechas']['min'] }}" max="{{ $limites['fechas']['max'] }}" required>
                    </div>

                    <div class="form-control-custom">
                        <label for="fecha_fin">Fecha de Fin (Opcional, 2026 - 2027)</label>
                        <input type="date" id="fecha_fin" name="fecha_fin" value="{{ old('fecha_fin') }}" min="{{ $limites['fechas']['min'] }}" max="{{ $limites['fechas']['max'] }}">
                    </div>

                    <div class="form-group-full espaciado-boton">
                        <button type="submit" class="btn-submit-org">
                            <i class="fa-solid fa-plus-circle"></i> Publicar Torneo para Inscripciones
                        </button>
                    </div>
                </form>
            </section>

            <section class="card-panel seccion-panel" id="seccion-solicitar-arbitros">
                <h3><i class="fa-solid fa-bullhorn"></i> Solicitar Árbitros</h3>

                @if ($torneos->isEmpty())
                    <p class="texto-suave">Primero publica un torneo para poder solicitar árbitros.</p>
                @else
                    <form id="form-solicitar-arbitro" action="{{ route('convocatorias.store') }}" method="POST" class="form-grid-3" novalidate>
                        @csrf

                        <div class="form-control-custom">
                            <label for="id_torneo_convocatoria">Torneo</label>
                            <select id="id_torneo_convocatoria" name="id_torneo" required>
                                @foreach ($torneos as $torneo)
                                    <option value="{{ $torneo->id_torneo }}" @selected((string) old('id_torneo') === (string) $torneo->id_torneo)>{{ $torneo->nombre }}</option>
                                @endforeach
                            </select>
                        </div>

                        <div class="form-control-custom">
                            <label for="fecha_partido">Fecha del Partido</label>
                            <input type="date" id="fecha_partido" name="fecha_partido" value="{{ old('fecha_partido') }}" min="{{ $limites['fechas']['min'] }}" max="{{ $limites['fechas']['max'] }}" required>
                        </div>

                        <div class="form-control-custom">
                            <label for="pago">Pago al Árbitro (COP, entre ${{ number_format($limites['arbitro']['min'], 0, ',', '.') }} y ${{ number_format($limites['arbitro']['max'], 0, ',', '.') }})</label>
                            <input type="text" id="pago" name="pago" value="{{ old('pago') }}" inputmode="numeric" maxlength="7" placeholder="Ej. 2500000" data-solo-numeros
                                data-rango data-min-valor="{{ $limites['arbitro']['min'] }}" data-max-valor="{{ $limites['arbitro']['max'] }}" data-etiqueta="El pago al árbitro" required>
                        </div>

                        <div class="form-group-full-3 espaciado-boton">
                            <button type="submit" class="btn-submit-org">
                                <i class="fa-solid fa-bullhorn"></i> Publicar Convocatoria
                            </button>
                        </div>
                    </form>
                @endif

                <div class="tabla-scroll espaciado-superior">
                    <table class="tabla-estilo">
                        <thead>
                            <tr>
                                <th>Torneo</th>
                                <th>Fecha</th>
                                <th>Pago</th>
                                <th>Árbitro Postulado</th>
                                <th>Estado</th>
                                <th>Acciones</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse ($convocatorias as $convocatoria)
                                @forelse ($convocatoria->postulaciones as $postulacion)
                                    <tr>
                                        <td><strong>{{ $convocatoria->torneo->nombre }}</strong></td>
                                        <td>{{ $convocatoria->fecha_partido->format('d/m/Y') }}</td>
                                        <td>${{ number_format($convocatoria->pago, 0, ',', '.') }}</td>
                                        <td>{{ $postulacion->arbitro->nombre }}@if ($postulacion->nota)<br><small>{{ $postulacion->nota }}</small>@endif</td>
                                        <td>{{ $postulacion->estado }}</td>
                                        <td>
                                            @if ($postulacion->estado === 'Pendiente')
                                                <form action="{{ route('postulaciones.responder', $postulacion->id_postulacion) }}" method="POST" class="form-en-linea">
                                                    @csrf
                                                    <button type="submit" name="estado" value="Aceptada" class="btn-ok-sm"><i class="fa-solid fa-check"></i> Aceptar</button>
                                                    <button type="submit" name="estado" value="Rechazada" class="btn-del-sm"><i class="fa-solid fa-xmark"></i> Rechazar</button>
                                                </form>
                                            @else
                                                -
                                            @endif
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td><strong>{{ $convocatoria->torneo->nombre }}</strong></td>
                                        <td>{{ $convocatoria->fecha_partido->format('d/m/Y') }}</td>
                                        <td>${{ number_format($convocatoria->pago, 0, ',', '.') }}</td>
                                        <td colspan="3"><span class="texto-suave">Sin postulaciones aún</span></td>
                                    </tr>
                                @endforelse
                            @empty
                                <tr><td colspan="6" class="fila-vacia">Aún no has publicado convocatorias.</td></tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </section>

            <section class="card-panel seccion-panel" id="seccion-equipos-inscritos">
                <h3><i class="fa-solid fa-users"></i> Equipos Inscritos</h3>
                <div class="tabla-scroll">
                    <table class="tabla-estilo">
                        <thead>
                            <tr>
                                <th>Equipo</th>
                                <th>Torneo</th>
                                <th>Fecha</th>
                                <th>Estado</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse ($inscripciones as $inscripcion)
                                <tr>
                                    <td><strong>{{ $inscripcion->equipo->nombre }}</strong></td>
                                    <td>{{ $inscripcion->torneo->nombre }}</td>
                                    <td>{{ $inscripcion->fecha->format('d/m/Y') }}</td>
                                    <td>{{ $inscripcion->estado }}</td>
                                </tr>
                            @empty
                                <tr><td colspan="4" class="fila-vacia">Aún no hay equipos inscritos en tus torneos.</td></tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

                <h3 class="espaciado-superior"><i class="fa-solid fa-clipboard-user"></i> Entrenadores que Aceptaron</h3>
                <div class="tabla-scroll">
                    <table class="tabla-estilo">
                        <thead>
                            <tr>
                                <th>Entrenador</th>
                                <th>Torneo</th>
                                <th>Sueldo Acordado</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse ($entrenadores as $respuesta)
                                <tr>
                                    <td><strong>{{ $respuesta->entrenador->nombre }}</strong></td>
                                    <td>{{ $respuesta->torneo->nombre }}</td>
                                    <td>${{ number_format($respuesta->pago, 0, ',', '.') }}</td>
                                </tr>
                            @empty
                                <tr><td colspan="3" class="fila-vacia">Ningún entrenador ha aceptado tus torneos todavía.</td></tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </section>
        </main>
    </div>
@endsection

@push('scripts')
    @vite(['resources/js/componentes/bloqueoEntradas.js', 'resources/js/dashboards/organizador.js'])
@endpush
