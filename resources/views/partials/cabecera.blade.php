<header class="header-principal">
    <div class="logo-container">
        <a href="{{ route('inicio') }}">
            <img src="{{ Vite::asset('resources/images/LogoFP.png') }}" alt="Logo FutPlay" class="logo-img">
        </a>
    </div>
    <nav class="navegacion">
        <a href="{{ route('inicio') }}" class="nav-btn {{ $activa === 'inicio' ? 'active' : '' }}"><i class="fa-solid fa-house"></i> Inicio</a>
        <a href="{{ route('login') }}" class="nav-btn {{ $activa === 'login' ? 'active' : '' }}"><i class="fa-solid fa-right-to-bracket"></i> Iniciar Sesión</a>
        <a href="{{ route('registro') }}" class="nav-btn btn-highlight {{ $activa === 'registro' ? 'active' : '' }}"><i class="fa-solid fa-user-plus"></i> Registrarse</a>
    </nav>
</header>
