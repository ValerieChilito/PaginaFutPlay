@extends('layouts.panel')

@section('titulo', 'FutPlay - Panel Administrador')

@push('estilos')
    @vite(['resources/css/dashboards/dashboardAdministrador.css'])
@endpush

@php
    $roles = ['jugador' => 'Jugador', 'organizador' => 'Organizador', 'arbitro' => 'Árbitro', 'entrenador' => 'Entrenador', 'administrador' => 'Administrador'];
@endphp

@section('contenido')
    <div class="dashboard-container">
        <aside class="sidebar">
            <h2><i class="fa-solid fa-user-shield"></i> FP Administrador</h2>
            <nav class="menu-nav">
                <a href="#resumen" data-seccion-destino="resumen" class="activo"><i class="fa-solid fa-chart-pie"></i> Resumen</a>
                <a href="#usuarios" data-seccion-destino="usuarios"><i class="fa-solid fa-users-gear"></i> Usuarios y Roles</a>
                <a href="#torneos" data-seccion-destino="torneos"><i class="fa-solid fa-trophy"></i> Torneos</a>
                <a href="#sueldos" data-seccion-destino="sueldos"><i class="fa-solid fa-money-bill-wave"></i> Sueldos</a>
                <a href="#reportes" data-seccion-destino="reportes"><i class="fa-solid fa-file-export"></i> Reportes</a>
            </nav>
            <div class="sidebar-footer">
                <a href="{{ route('inicio') }}" class="btn-sidebar-home"><i class="fa-solid fa-house"></i> Volver al Inicio</a>
                <button type="button" class="btn-sidebar-logout" data-cerrar-sesion data-texto="Saldrás de tu panel de administrador."><i class="fa-solid fa-right-from-bracket"></i> Cerrar Sesión</button>
            </div>
        </aside>

        <main class="content-main">
            <header class="top-header">
                <div>
                    <h1>Panel de Administración</h1>
                    <p>Bienvenido, <strong class="nombre-resaltado">{{ $sesion['nombre'] }}</strong></p>
                </div>
                <div>
                    <span class="badge-rol"><i class="fa-solid fa-circle-check"></i> Administrador</span>
                </div>
            </header>

            @include('partials.mensajes')

            <section class="card-panel seccion-panel" id="seccion-resumen">
                <h3><i class="fa-solid fa-chart-pie"></i> Resumen del Sistema</h3>
                <div class="resumen-grid">
                    <div class="resumen-item"><span class="resumen-numero">{{ $resumen['usuarios'] }}</span><span>Usuarios</span></div>
                    <div class="resumen-item"><span class="resumen-numero">{{ $resumen['activos'] }}</span><span>Activos</span></div>
                    <div class="resumen-item"><span class="resumen-numero">{{ $resumen['suspendidos'] }}</span><span>Suspendidos</span></div>
                    <div class="resumen-item"><span class="resumen-numero">{{ $resumen['torneos'] }}</span><span>Torneos</span></div>
                    <div class="resumen-item"><span class="resumen-numero">{{ $resumen['torneosActivos'] }}</span><span>Torneos activos</span></div>
                </div>
                <div class="tabla-scroll">
                    <table class="tabla-estilo">
                        <thead>
                            <tr><th>Rol</th><th>Cantidad</th></tr>
                        </thead>
                        <tbody>
                            @foreach ($roles as $codigo => $etiqueta)
                                <tr><td>{{ $etiqueta }}</td><td>{{ $porRol[$codigo] ?? 0 }}</td></tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </section>

            <section class="card-panel seccion-panel" id="seccion-usuarios">
                <h3><i class="fa-solid fa-users-gear"></i> Usuarios y Roles</h3>
                <div class="tabla-scroll">
                    <table class="tabla-estilo">
                        <thead>
                            <tr>
                                <th>Nombre</th>
                                <th>Documento</th>
                                <th>Correo</th>
                                <th>Teléfono</th>
                                <th>Rol</th>
                                <th>Estado</th>
                                <th>Acciones</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($usuarios as $usuario)
                                @php $propio = (int) $usuario->id_persona === (int) $sesion['id_persona']; @endphp
                                <tr>
                                    <td><strong>{{ $usuario->nombre }}</strong></td>
                                    <td>{{ $usuario->tipo_documento }} {{ $usuario->num_documento }}</td>
                                    <td>{{ $usuario->correo }}</td>
                                    <td>{{ $usuario->telefono ?? '-' }}</td>
                                    @if ($propio)
                                        <td>{{ $roles[$usuario->rol] ?? $usuario->rol }}</td>
                                        <td>{{ $usuario->estado }}</td>
                                        <td>Tu cuenta</td>
                                    @else
                                        <td colspan="3">
                                            <form action="{{ route('admin.usuarios.update', $usuario->id_persona) }}" method="POST" class="form-fila">
                                                @csrf
                                                <select name="rol">
                                                    @foreach ($roles as $codigo => $etiqueta)
                                                        <option value="{{ $codigo }}" @selected($usuario->rol === $codigo)>{{ $etiqueta }}</option>
                                                    @endforeach
                                                </select>
                                                <select name="estado">
                                                    @foreach (['Activo', 'Suspendido'] as $estado)
                                                        <option value="{{ $estado }}" @selected($usuario->estado === $estado)>{{ $estado }}</option>
                                                    @endforeach
                                                </select>
                                                <button type="submit" class="btn-ok-sm"><i class="fa-solid fa-floppy-disk"></i> Guardar</button>
                                            </form>
                                            <form action="{{ route('admin.usuarios.destroy', $usuario->id_persona) }}" method="POST" class="form-en-linea" data-confirmar="¿Eliminar la cuenta de {{ $usuario->nombre }}?">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="btn-del-sm"><i class="fa-solid fa-trash"></i></button>
                                            </form>
                                        </td>
                                    @endif
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </section>

            <section class="card-panel seccion-panel" id="seccion-torneos">
                <h3><i class="fa-solid fa-trophy"></i> Torneos</h3>
                <div class="tabla-scroll">
                    <table class="tabla-estilo">
                        <thead>
                            <tr>
                                <th>Torneo</th>
                                <th>Organizador</th>
                                <th>Localidad</th>
                                <th>Cancha</th>
                                <th>Premio</th>
                                <th>Inicio</th>
                                <th>Equipos</th>
                                <th>Estado</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse ($torneos as $torneo)
                                <tr>
                                    <td><strong>{{ $torneo->nombre }}</strong><br><small>{{ $torneo->categoria->nombre_categoria }}</small></td>
                                    <td>{{ $torneo->organizador->nombre }}</td>
                                    <td>{{ $torneo->localidad->nombre }}</td>
                                    <td>{{ $torneo->cancha }}</td>
                                    <td>${{ number_format($torneo->premio, 0, ',', '.') }}</td>
                                    <td>{{ $torneo->fecha_inicio->format('d/m/Y') }}</td>
                                    <td>{{ $torneo->inscripciones_count }} / {{ $torneo->cupos_maximos }}</td>
                                    <td>
                                        <form action="{{ route('admin.torneos.update', $torneo->id_torneo) }}" method="POST" class="form-fila">
                                            @csrf
                                            <select name="estado">
                                                @foreach (['Activo', 'Cerrado', 'Cancelado'] as $estado)
                                                    <option value="{{ $estado }}" @selected($torneo->estado === $estado)>{{ $estado }}</option>
                                                @endforeach
                                            </select>
                                            <button type="submit" class="btn-ok-sm"><i class="fa-solid fa-floppy-disk"></i></button>
                                        </form>
                                        <form action="{{ route('admin.torneos.destroy', $torneo->id_torneo) }}" method="POST" class="form-en-linea" data-confirmar="¿Eliminar el torneo {{ $torneo->nombre }}?">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn-del-sm"><i class="fa-solid fa-trash"></i></button>
                                        </form>
                                    </td>
                                </tr>
                            @empty
                                <tr><td colspan="8" class="fila-vacia">No hay torneos registrados.</td></tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </section>

            <section class="card-panel seccion-panel" id="seccion-sueldos">
                <h3><i class="fa-solid fa-money-bill-wave"></i> Sueldos de Árbitros y Entrenadores</h3>
                <div class="tabla-scroll">
                    <table class="tabla-estilo">
                        <thead>
                            <tr>
                                <th>Nombre</th>
                                <th>Correo</th>
                                <th>Rol</th>
                                <th>Sueldo</th>
                                <th>Disponibilidad</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse ($perfiles as $perfil)
                                <tr>
                                    <td>{{ $perfil->primer_nombre }} {{ $perfil->primer_apellido }}</td>
                                    <td>{{ $perfil->correo }}</td>
                                    <td>{{ $roles[$perfil->rol] ?? $perfil->rol }}</td>
                                    <td>{{ $perfil->sueldo ? '$' . number_format($perfil->sueldo, 0, ',', '.') : 'Sin definir' }}</td>
                                    <td>{{ $perfil->disponibilidad }}</td>
                                </tr>
                            @empty
                                <tr><td colspan="5" class="fila-vacia">Aún no hay árbitros ni entrenadores con perfil.</td></tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </section>

            <section class="card-panel seccion-panel" id="seccion-reportes">
                <h3><i class="fa-solid fa-file-export"></i> Reportes exportables</h3>
                <p class="texto-suave">Los reportes se generan al momento con los datos guardados en la base de datos. Los archivos CSV se abren directamente en Excel.</p>
                <div class="lista-reportes">
                    <a class="btn-ok-sm enlace-boton" href="{{ route('admin.reportes.resumen') }}"><i class="fa-solid fa-chart-column"></i> Reporte general (imprimir o PDF)</a>
                    <a class="btn-ok-sm enlace-boton" href="{{ route('admin.reportes.csv', 'usuarios') }}"><i class="fa-solid fa-file-csv"></i> Usuarios (CSV)</a>
                    <a class="btn-ok-sm enlace-boton" href="{{ route('admin.reportes.csv', 'torneos') }}"><i class="fa-solid fa-file-csv"></i> Torneos (CSV)</a>
                    <a class="btn-ok-sm enlace-boton" href="{{ route('admin.reportes.csv', 'inscripciones') }}"><i class="fa-solid fa-file-csv"></i> Inscripciones (CSV)</a>
                    <a class="btn-ok-sm enlace-boton" href="{{ route('admin.reportes.csv', 'sueldos') }}"><i class="fa-solid fa-file-csv"></i> Sueldos (CSV)</a>
                </div>
            </section>
        </main>
    </div>
@endsection
