@extends('layouts.app')

@section('title', 'Registro ciudadano')

@section('content')
<div class="auth-shell">
    <div class="card">
        <div class="card-header">
            <h1 class="card-title">Registro de Cuenta Ciudadana</h1>
        </div>
        <p class="page-subtitle" style="margin-block-end: 1rem;">
            Crea tu cuenta para reportar focos de incendio y consultar alertas en Parinacochas.
        </p>

        <form method="POST" action="{{ route('register.store') }}" class="stack">
            @csrf
            <div class="form-group">
                <label for="name">Nombre completo</label>
                <input id="name" name="name" type="text" value="{{ old('name') }}" required autocomplete="name">
            </div>

            <div class="form-group">
                <label for="email">Correo electrónico</label>
                <input id="email" name="email" type="email" value="{{ old('email') }}" required autocomplete="email">
            </div>

            <div class="form-group">
                <label for="telefono">Teléfono (opcional)</label>
                <input id="telefono" name="telefono" type="text" value="{{ old('telefono') }}" autocomplete="tel">
            </div>

            <div class="form-group">
                <label for="password">Contraseña</label>
                <input id="password" name="password" type="password" required autocomplete="new-password">
            </div>

            <div class="form-group">
                <label for="password_confirmation">Confirmar contraseña</label>
                <input id="password_confirmation" name="password_confirmation" type="password" required autocomplete="new-password">
            </div>

            <button type="submit" class="btn btn-primary">Crear cuenta</button>
        </form>
    </div>
</div>
@endsection
