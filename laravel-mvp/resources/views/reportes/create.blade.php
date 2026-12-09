@extends('layouts.app')

@section('title', 'Reportar Foco de Incendio')

@section('content')
<div class="page-header">
    <div>
        <h1 class="page-title">Reporte Ciudadano de Incendio</h1>
        <p class="page-subtitle">Formulario abierto para pobladores de Parinacochas. Permite adjuntar foto de evidencia.</p>
    </div>
    <a href="{{ route('dashboard') }}" class="btn btn-secondary">Volver al mapa</a>
</div>

<section class="card" style="max-inline-size: 760px;">
    <form method="POST" action="{{ route('reportes.store') }}" enctype="multipart/form-data" class="form-grid">
        @csrf
        <div class="form-group">
            <label for="nombre_reportante">Tu nombre</label>
            <input id="nombre_reportante" name="nombre_reportante" type="text" value="{{ old('nombre_reportante', auth()->user()?->name) }}" required>
        </div>

        <div class="form-group">
            <label for="telefono">Teléfono de contacto</label>
            <input id="telefono" name="telefono" type="text" value="{{ old('telefono', auth()->user()?->telefono) }}" placeholder="966 000 000">
        </div>

        <div class="form-group">
            <label for="distrito">Distrito</label>
            <select id="distrito" name="distrito" required>
                @foreach(['Coracora', 'Chumpi', 'Pullo', 'Puyusca', 'Upahuacho', 'Coronel Castañeda', 'Pacapausa', 'San Francisco de Ravacayco'] as $dist)
                    <option value="{{ $dist }}" @selected(old('distrito') === $dist)>{{ $dist }}</option>
                @endforeach
            </select>
        </div>

        <div class="form-group">
            <label for="evidencia">Foto de evidencia (opcional, máx. 5 MB)</label>
            <input id="evidencia" name="evidencia" type="file" accept="image/*">
        </div>

        <div class="form-group">
            <label for="latitud">Latitud</label>
            <input id="latitud" name="latitud" type="number" step="0.000001" value="{{ old('latitud', '-15.0189') }}" required>
        </div>

        <div class="form-group">
            <label for="longitud">Longitud</label>
            <input id="longitud" name="longitud" type="number" step="0.000001" value="{{ old('longitud', '-73.7806') }}" required>
        </div>

        <div class="form-group full">
            <label for="descripcion">Descripción de lo observado</label>
            <textarea id="descripcion" name="descripcion" required placeholder="Indica sector, dirección del humo/viento y si hay viviendas o ganado cerca.">{{ old('descripcion') }}</textarea>
        </div>

        <div class="form-group full">
            <button type="submit" class="btn btn-primary">Enviar Reporte al COEL</button>
        </div>
    </form>
</section>
@endsection
