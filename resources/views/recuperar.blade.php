@extends('layouts.formulario')

@section('titulo', 'Recuperar Contraseña - FutPlay')
@section('menuActivo', '')
@section('encabezado', 'Recuperar Contraseña')

@section('formulario')
    <form id="form-recuperar" action="{{ route('recuperar.enviar') }}" method="POST" novalidate>
        @csrf

        <div class="form-group">
            <label for="correo">Correo Electrónico Registrado:</label>
            <input type="email" id="correo" name="correo" value="{{ old('correo') }}" placeholder="ejemplo@gmail.com">
        </div>

        <button type="submit" class="btn-submit">Enviar Enlace</button>

        <p class="form-footer-link">
            <a href="{{ route('login') }}">Volver a Iniciar Sesión</a>
        </p>
    </form>
@endsection

@push('scripts')
    @vite(['resources/js/auth/validacionAuth.js'])
@endpush
