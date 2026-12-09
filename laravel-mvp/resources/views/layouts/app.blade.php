<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'Centro de Mando') — WillAI Parinacochas</title>
    <link rel="stylesheet" href="{{ asset('css/willai.css') }}">
    @stack('styles')
</head>
<body>
    <header class="site-header">
        <div class="header-inner">
            <a href="{{ route('home') }}" class="brand">
                <span class="brand-mark" aria-hidden="true">
                    <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                        <path d="M12 2c.5 4-2 6.5-2 9.5a4 4 0 0 0 8 0c0-2.5-1.5-4.5-2.5-6-.5 2-1.5 3-2.5 3.5C13 6.5 13 4 12 2z"/>
                        <path d="M6 14a6 6 0 0 0 12 0"/>
                    </svg>
                </span>
                <span>
                    WillAI
                    <span class="brand-sub">Parinacochas · Laravel + ML</span>
                </span>
            </a>

            <nav class="site-nav" aria-label="Navegación principal">
                <a href="{{ route('home') }}" class="nav-link" @if(request()->routeIs('home')) aria-current="page" @endif>
                    Portal Público
                </a>
                <a href="{{ route('dashboard') }}" class="nav-link" @if(request()->routeIs('dashboard')) aria-current="page" @endif>
                    Mapa Táctico
                </a>
                @auth
                    <a href="{{ route('incidentes.index') }}" class="nav-link" @if(request()->routeIs('incidentes.*')) aria-current="page" @endif>
                        Incidentes
                    </a>
                    <a href="{{ route('predicciones.index') }}" class="nav-link" @if(request()->routeIs('predicciones.*')) aria-current="page" @endif>
                        Predicción ML
                    </a>
                    <a href="{{ route('reportes.index') }}" class="nav-link" @if(request()->routeIs('reportes.index')) aria-current="page" @endif>
                        Reportes
                    </a>
                    <a href="{{ route('brigadas.index') }}" class="nav-link" @if(request()->routeIs('brigadas.*')) aria-current="page" @endif>
                        Brigadas
                    </a>
                    <a href="{{ route('alertas.index') }}" class="nav-link" @if(request()->routeIs('alertas.*')) aria-current="page" @endif>
                        Alertas
                    </a>
                @endauth
                <a href="{{ route('reportes.create') }}" class="nav-link" @if(request()->routeIs('reportes.create')) aria-current="page" @endif>
                    Reportar Foco
                </a>
            </nav>

            <div class="header-actions">
                @auth
                    <span class="user-pill">{{ auth()->user()->name }} ({{ auth()->user()->rol }})</span>
                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <button type="submit" class="btn btn-sm btn-ghost-dark">Salir</button>
                    </form>
                @else
                    <a href="{{ route('login') }}" class="btn btn-sm btn-primary">Iniciar sesión</a>
                @endauth
            </div>
        </div>
    </header>

    <main class="main-container">
        @if (session('status'))
            <div class="alert-banner alert-success" role="status">{{ session('status') }}</div>
        @endif

        @if (session('error'))
            <div class="alert-banner alert-error" role="alert">{{ session('error') }}</div>
        @endif

        @if ($errors->any())
            <div class="alert-banner alert-error" role="alert">
                <strong>Revisa los datos ingresados:</strong>
                <ul style="margin: 0.35rem 0 0; padding-inline-start: 1.25rem;">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        @yield('content')
    </main>

    <footer class="site-footer">
        WillAI — Sistema de Alerta Temprana de Incendios Forestales (Parinacochas, Ayacucho) · MVP Académico PHP/Laravel + Microservicio ML Python
    </footer>

    @stack('scripts')
</body>
</html>
