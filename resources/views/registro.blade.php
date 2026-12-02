@extends('layouts.formulario')

@section('titulo', 'Registro - FutPlay')
@section('menuActivo', 'registro')
@section('encabezado', 'Registro de Usuario')

@section('formulario')
    <form id="form-registro" action="{{ route('registro.enviar') }}" method="POST" novalidate>
        @csrf

        <label for="tipo_documento">Tipo de documento:</label>
        <select id="tipo_documento" name="tipo_documento" required>
            <option value="">Selecciona...</option>
            <option value="CC" @selected(old('tipo_documento') === 'CC')>Cédula de ciudadanía</option>
            <option value="TI" @selected(old('tipo_documento') === 'TI')>Tarjeta de identidad</option>
            <option value="CE" @selected(old('tipo_documento') === 'CE')>Cédula de extranjería</option>
            <option value="Pasaporte" @selected(old('tipo_documento') === 'Pasaporte')>Pasaporte</option>
        </select>

        <label for="num_documento">Número de documento (mínimo 10 dígitos):</label>
        <input type="text" id="num_documento" name="num_documento" value="{{ old('num_documento') }}" inputmode="numeric" maxlength="20" data-solo-numeros required>

        <label for="primer_nombre">Primer nombre:</label>
        <input type="text" id="primer_nombre" name="primer_nombre" value="{{ old('primer_nombre') }}" maxlength="25" data-solo-letras required>

        <label for="segundo_nombre">Segundo nombre (opcional):</label>
        <input type="text" id="segundo_nombre" name="segundo_nombre" value="{{ old('segundo_nombre') }}" maxlength="25" data-solo-letras>

        <label for="primer_apellido">Primer apellido:</label>
        <input type="text" id="primer_apellido" name="primer_apellido" value="{{ old('primer_apellido') }}" maxlength="25" data-solo-letras required>

        <label for="segundo_apellido">Segundo apellido (opcional):</label>
        <input type="text" id="segundo_apellido" name="segundo_apellido" value="{{ old('segundo_apellido') }}" maxlength="25" data-solo-letras>

        <label for="correo">Correo Electrónico:</label>
        <input type="email" id="correo" name="correo" value="{{ old('correo') }}" placeholder="ejemplo@gmail.com" maxlength="100" required>

        <label for="telefono">Teléfono / Celular (mínimo 10 dígitos):</label>
        <input type="tel" id="telefono" name="telefono" value="{{ old('telefono') }}" placeholder="3001234567" inputmode="numeric" maxlength="15" data-solo-numeros required>

        <label for="password">Contraseña:</label>
        <input type="password" id="password" name="password" placeholder="Mín. 8 caracteres" autocomplete="new-password" required>

        <label for="confirmar">Confirmar Contraseña:</label>
        <input type="password" id="confirmar" name="confirmar" placeholder="Repite la contraseña" autocomplete="new-password" required>

        <label for="rol">Tipo de Usuario / Rol:</label>
        <select id="rol" name="rol" required>
            <option value="">Selecciona un rol...</option>
            <option value="jugador" @selected(old('rol') === 'jugador')>Jugador</option>
            <option value="organizador" @selected(old('rol') === 'organizador')>Organizador de Torneos</option>
            <option value="arbitro" @selected(old('rol') === 'arbitro')>Árbitro</option>
            <option value="entrenador" @selected(old('rol') === 'entrenador')>Entrenador</option>
            <option value="administrador" @selected(old('rol') === 'administrador')>Administrador</option>
        </select>

        <div id="campo-codigo-admin" class="campo-oculto">
            <label for="codigo_admin">Código de autorización de administrador:</label>
            <input type="password" id="codigo_admin" name="codigo_admin" maxlength="100" autocomplete="off" placeholder="Código entregado por el equipo FutPlay">
        </div>

        <button type="submit" class="btn-submit">Crear Cuenta</button>

        <p class="login-link">¿Ya tienes cuenta? <a href="{{ route('login') }}">Inicia sesión aquí</a></p>
    </form>
@endsection

@push('scripts')
    @vite([
        'resources/js/componentes/verPassword.js',
        'resources/js/componentes/bloqueoEntradas.js',
        'resources/js/auth/validacionAuth.js',
        'resources/js/auth/codigoAdmin.js',
    ])
@endpush
