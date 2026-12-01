<h1>FutPlay</h1>

<h2>Reporte de usuarios registrados</h2>

<table border="1" width="100%">
    <thead>
        <tr>
            <th>Nombre</th>
            <th>Correo</th>
            <th>Teléfono</th>
            <th>Rol</th>
        </tr>
    </thead>

    <tbody>
        @foreach($usuarios as $usuario)
        <tr>
            <td>{{ $usuario->nombre }}</td>
            <td>{{ $usuario->correo }}</td>
            <td>{{ $usuario->telefono }}</td>
            <td>{{ $usuario->rol }}</td>
        </tr>
        @endforeach
    </tbody>
</table>