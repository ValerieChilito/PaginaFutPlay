<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>FutPlay - Reporte general</title>
    @vite(['resources/js/app.js', 'resources/css/reportes/reporte.css', 'resources/js/reportes/reporte.js'])
</head>
<body class="pagina-reporte">
    <main class="reporte">
        <header class="reporte-cabecera">
            <div>
                <h1>FutPlay - Reporte general</h1>
                <p>Generado el {{ $generado }} a partir de la base de datos.</p>
            </div>
            <div class="reporte-acciones">
                <button type="button" class="reporte-boton" data-imprimir>Imprimir o guardar como PDF</button>
                <a class="reporte-boton reporte-boton-claro" href="{{ route('panel.administrador') }}">Volver al panel</a>
            </div>
        </header>

        <section>
            <h2>Usuarios por rol</h2>
            <table class="reporte-tabla">
                <thead><tr><th>Rol</th><th>Total</th></tr></thead>
                <tbody>
                    @forelse ($porRol as $fila)
                        <tr><td>{{ ucfirst($fila->rol) }}</td><td>{{ $fila->total }}</td></tr>
                    @empty
                        <tr><td colspan="2">Sin datos.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </section>

        <section>
            <h2>Torneos por estado</h2>
            <table class="reporte-tabla">
                <thead><tr><th>Estado</th><th>Torneos</th><th>Premios acumulados</th></tr></thead>
                <tbody>
                    @forelse ($porEstado as $fila)
                        <tr><td>{{ $fila->estado }}</td><td>{{ $fila->total }}</td><td>${{ number_format($fila->premios, 0, ',', '.') }}</td></tr>
                    @empty
                        <tr><td colspan="3">Sin datos.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </section>

        <section>
            <h2>Detalle de torneos y participación</h2>
            <table class="reporte-tabla">
                <thead><tr><th>Torneo</th><th>Localidad</th><th>Categoría</th><th>Premio</th><th>Inicio</th><th>Inscritos / Cupos</th><th>Estado</th></tr></thead>
                <tbody>
                    @forelse ($torneos as $torneo)
                        <tr>
                            <td>{{ $torneo->nombre }}</td>
                            <td>{{ $torneo->localidad->nombre }}</td>
                            <td>{{ $torneo->categoria->nombre_categoria }}</td>
                            <td>${{ number_format($torneo->premio, 0, ',', '.') }}</td>
                            <td>{{ $torneo->fecha_inicio->format('d/m/Y') }}</td>
                            <td>{{ $torneo->inscripciones_count }} / {{ $torneo->cupos_maximos }}</td>
                            <td>{{ $torneo->estado }}</td>
                        </tr>
                    @empty
                        <tr><td colspan="7">No hay torneos registrados.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </section>

        <section>
            <h2>Sueldos de árbitros y entrenadores</h2>
            <table class="reporte-tabla">
                <thead><tr><th>Rol</th><th>Perfiles</th><th>Promedio</th><th>Mínimo</th><th>Máximo</th></tr></thead>
                <tbody>
                    @forelse ($sueldos as $fila)
                        <tr>
                            <td>{{ ucfirst($fila->rol) }}</td>
                            <td>{{ $fila->total }}</td>
                            <td>{{ $fila->promedio ? '$' . number_format($fila->promedio, 0, ',', '.') : '-' }}</td>
                            <td>{{ $fila->minimo ? '$' . number_format($fila->minimo, 0, ',', '.') : '-' }}</td>
                            <td>{{ $fila->maximo ? '$' . number_format($fila->maximo, 0, ',', '.') : '-' }}</td>
                        </tr>
                    @empty
                        <tr><td colspan="5">Sin perfiles registrados.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </section>
    </main>
</body>
</html>
