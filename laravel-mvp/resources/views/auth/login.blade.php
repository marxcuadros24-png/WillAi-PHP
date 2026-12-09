@extends('layouts.app')

@section('title', 'Iniciar sesión')

@section('content')
<div class="auth-shell">
    <div class="card">
        <div class="card-header">
            <h1 class="card-title">Acceso al Centro de Mando</h1>
        </div>
        <p class="page-subtitle" style="margin-block-end: 1rem;">
            Ingresa con tu cuenta de operador COEP/COEL o brigadista.
        </p>

        <form method="POST" action="{{ route('login.attempt') }}" class="stack">
            @csrf
            <div class="form-group">
                <label for="email">Correo electrónico</label>
                <input id="email" name="email" type="email" value="{{ old('email', 'admin@willai.pe') }}" required autocomplete="email">
            </div>

            <div class="form-group">
                <label for="password">Contraseña</label>
                <input id="password" name="password" type="password" required autocomplete="current-password">
            </div>

            <label style="display: inline-flex; align-items: center; gap: 0.45rem; font-weight: 500;">
                <input type="checkbox" name="remember" value="1">
                Mantener sesión iniciada
            </label>

            <button type="submit" class="btn btn-primary">Ingresar</button>
        </form>

        <div style="margin-block-start: 1rem; padding-block-start: 0.85rem; border-block-start: 1px solid var(--border-subtle); font-size: 0.85rem; color: var(--text-secondary);">
            <div><strong>Demo Admin:</strong> <span class="mono">admin@willai.pe</span> / <span class="mono">admin12345</span></div>
            <div style="margin-block-start: 0.4rem;">¿Eres poblador nuevo? <a href="{{ route('register') }}">Crear cuenta ciudadana</a></div>
        </div>
    </div>
</div>
@endsection
