@extends('layouts.panel')

@section('titulo', 'FutPlay - Panel Árbitro')

@push('estilos')
    @vite(['resources/css/dashboards/dashboardArbitro.css'])
@endpush

@php
    $limites = config('limites.arbitro');
@endphp

@section('contenido')
    <div class="dashboard-container">
        <aside class="sidebar-arbitro">
            <h2><i class="fa-solid fa-hand"></i> FutPlay Árbitros</h2>

            <nav class="menu-nav">
                <a href="#convocatorias" data-seccion-destino="convocatorias" class="activo"><i class="fa-solid fa-bullhorn"></i> Convocatorias</a>
                <a href="#partidos-asignados" data-seccion-destino="partidos-asignados"><i class="fa-solid fa-calendar-check"></i> Partidos Asignados</a>
                <a href="#perfil-arbitral" data-seccion-destino="perfil-arbitral"><i class="fa-solid fa-id-card"></i> Mi Perfil Arbitral</a>
            </nav>

            <div class="sidebar-footer">
                <a href="{{ route('inicio') }}" class="btn-sidebar-home"><i class="fa-solid fa-house"></i> Volver al Inicio</a>
                <button type="button" class="btn-sidebar-logout" data-cerrar-sesion data-texto="Saldrás del panel de árbitros."><i class="fa-solid fa-right-from-bracket"></i> Cerrar Sesión</button>
            </div>
        </aside>

        <main class="content-main">
            <header class="top-header">
                <div>
                    <h1>Panel de Juzgamiento y Arbitraje</h1>
                    <p>Árbitro: <strong class="nombre-resaltado">{{ $sesion['nombre'] }}</strong></p>
                </div>
                <div>
                    <span class="badge-rol"><i class="fa-solid fa-whistle"></i> Árbitro Oficial</span>
                </div>
            </header>

            @include('partials.mensajes')

            <section class="card-panel seccion-panel" id="seccion-perfil-arbitral">
                <h3><i class="fa-solid fa-user-gear"></i> Configuración de Perfil Arbitral</h3>
                <form id="form-perfil-arbitral" action="{{ route('tarifa.guardar') }}" method="POST" class="form-grid-3" novalidate>
                    @csrf
                    <div class="form-control-custom">
                        <label for="categoriaArbitro">Categoría Arbitral</label>
                        <select id="categoriaArbitro" name="categoria" required>
                            @foreach (['Aficionado / Local', 'Departamental / Liga', 'Nacional / Profesional'] as $categoria)
                                <option value="{{ $categoria }}" @selected(old('categoria', $perfil->categoria) === $categoria)>{{ $categoria }}</option>
                            @endforeach
                        </select>
                    </div>

                    <div class="form-control-custom">
                        <label for="experienciaAnos">Años de Experiencia</label>
                        <input type="number" id="experienciaAnos" name="experiencia" value="{{ old('experiencia', $perfil->experiencia) }}" placeholder="Ej. 4" min="0" max="60" data-solo-numeros required>
                    </div>

                    <div class="form-control-custom">
                        <label for="sueldo">Sueldo (COP, entre ${{ number_format($limites['min'], 0, ',', '.') }} y ${{ number_format($limites['max'], 0, ',', '.') }})</label>
                        <input type="text" id="sueldo" name="sueldo" value="{{ old('sueldo', $perfil->sueldo) }}" inputmode="numeric" maxlength="7" placeholder="Ej. 2500000" data-solo-numeros
                            data-rango data-min-valor="{{ $limites['min'] }}" data-max-valor="{{ $limites['max'] }}" data-etiqueta="El sueldo" required>
                    </div>

                    <div class="form-group-full espaciado-boton">
                        <button type="submit" class="btn-orange">
                            <i class="fa-solid fa-floppy-disk"></i> Guardar Configuración de Perfil
                        </button>
                    </div>
                </form>
            </section>

            <section class="card-panel seccion-panel" id="seccion-convocatorias">
                <h3><i class="fa-solid fa-briefcase"></i> Convocatorias de Juzgamiento Disponibles</h3>
                <div class="tabla-scroll">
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
                        <tbody>
                            @forelse ($convocatorias as $convocatoria)
                                <tr>
                                    <td><strong>{{ $convocatoria->torneo->nombre }}</strong></td>
                                    <td>{{ $convocatoria->fecha_partido->format('d/m/Y') }}</td>
                                    <td>{{ $convocatoria->torneo->cancha }}<br><small>{{ $convocatoria->torneo->localidad->nombre }}</small></td>
                                    <td><span class="badge-pago">${{ number_format($convocatoria->pago, 0, ',', '.') }} COP</span></td>
                                    <td>
                                        @if (isset($misPostulaciones[$convocatoria->id_convocatoria]))
                                            <span class="badge-estado">{{ $misPostulaciones[$convocatoria->id_convocatoria] }}</span>
                                        @else
                                            <form action="{{ route('arbitro.postular', $convocatoria->id_convocatoria) }}" method="POST" class="form-postular">
                                                @csrf
                                                <input type="text" name="nota" maxlength="255" placeholder="Observaciones (opcional)">
                                                <button type="submit" class="btn-orange"><i class="fa-solid fa-paper-plane"></i> Postularme</button>
                                            </form>
                                        @endif
                                    </td>
                                </tr>
                            @empty
                                <tr><td colspan="5" class="fila-vacia">No hay convocatorias disponibles en este momento.</td></tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </section>

            <section class="card-panel seccion-panel" id="seccion-partidos-asignados">
                <h3><i class="fa-solid fa-clipboard-list"></i> Partidos Asignados y Planillas</h3>
                <div class="tabla-scroll">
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
                        <tbody>
                            @forelse ($partidos as $partido)
                                <tr>
                                    <td>{{ $partido->fecha->format('d/m/Y') }} {{ substr($partido->hora, 0, 5) }}</td>
                                    <td><strong>{{ $partido->torneo->nombre }}</strong></td>
                                    <td>{{ $partido->local->nombre }} vs {{ $partido->visitante->nombre }}@if ($partido->estado === 'Finalizado') <small>({{ $partido->marcador_local }} - {{ $partido->marcador_visitante }})</small>@endif</td>
                                    <td>{{ $partido->torneo->cancha }}</td>
                                    <td><span class="badge-estado">{{ $partido->estado }}</span></td>
                                    <td>
                                        @if ($partido->estado !== 'Finalizado')
                                            <form action="{{ route('arbitro.planilla', $partido->id_partido) }}" method="POST" class="form-postular">
                                                @csrf
                                                <input type="number" name="marcador_local" min="0" max="99" placeholder="Local" data-solo-numeros required>
                                                <input type="number" name="marcador_visitante" min="0" max="99" placeholder="Visitante" data-solo-numeros required>
                                                <button type="submit" class="btn-action-sm"><i class="fa-solid fa-file-pen"></i> Llenar Planilla</button>
                                            </form>
                                        @else
                                            -
                                        @endif
                                    </td>
                                </tr>
                            @empty
                                <tr><td colspan="6" class="fila-vacia">No tienes partidos asignados actualmente.</td></tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </section>
        </main>
    </div>
@endsection

@push('scripts')
    @vite(['resources/js/componentes/bloqueoEntradas.js', 'resources/js/dashboards/arbitro.js'])
@endpush
