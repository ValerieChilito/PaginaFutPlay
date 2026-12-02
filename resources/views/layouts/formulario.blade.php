@extends('layouts.publico')

@section('claseBody', 'pagina-formulario')

@push('cabeza')
    @vite([
        'resources/css/componentes/alertas.css',
        'resources/css/auth/formulario.css',
        'resources/css/auth/enlaces.css',
    ])
@endpush

@section('contenido')
    <main class="pagina-formulario">
        <div class="contenedor-formulario">
            <h2>@yield('encabezado')</h2>

            @include('partials.mensajes')

            @yield('formulario')
        </div>
    </main>
@endsection
