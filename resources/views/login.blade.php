@extends('layouts.formulario')

@section('titulo', 'Iniciar Sesión - FutPlay')
@section('menuActivo', 'login')
@section('encabezado', 'Ingreso a FutPlay')

@section('formulario')
    <form id="form-login" action="{{ route('login.enviar') }}" method="POST" novalidate>
        @csrf

        <div class="form-group">
            <label for="correo">Correo Electrónico:</label>
            <input type="email" id="correo" name="correo" value="{{ old('correo') }}" placeholder="ejemplo@gmail.com">
        </div>

        <div class="form-group">
            <label for="contrasena">Contraseña:</label>
            <input type="password" id="contrasena" name="contrasena" autocomplete="current-password" placeholder="••••••••">
        </div>

        <button type="submit" class="btn-submit">Iniciar Sesión</button>

        <p class="form-footer-link">
            <a href="{{ route('recuperar') }}">¿Olvidaste tu contraseña?</a>
        </p>
    </form>
@endsection

@push('scripts')
    @vite(['resources/js/componentes/verPassword.js', 'resources/js/auth/validacionAuth.js'])
@endpush
