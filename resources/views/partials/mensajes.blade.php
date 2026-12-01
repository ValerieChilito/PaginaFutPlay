{{-- Mensajes de aviso y de error (antes los armaba el controlador con HTML). Usa las clases de alertas.css --}}
@if (session('mensaje'))
    <div class="alerta-ok">{{ session('mensaje') }}</div>
@endif
@if ($errors->any())
    <div class="alerta-error"><ul>
        @foreach (collect($errors->all())->unique() as $error)
            <li>{{ $error }}</li>
        @endforeach
    </ul></div>
@endif
