@extends('layouts.app')

@section('title', 'Nuevo Incidente')

@section('content')
<div class="page-header">
    <div>
        <h1 class="page-title">Registrar Nuevo Incidente</h1>
        <p class="page-subtitle">Ingresa la ubicación geográfica y los parámetros operativos iniciales.</p>
    </div>
    <a href="{{ route('incidentes.index') }}" class="btn btn-secondary">Volver al listado</a>
</div>

<section class="card">
    <form method="POST" action="{{ route('incidentes.store') }}" class="form-grid">
        @csrf
        <div class="form-group full">
            <label for="titulo">Título del incidente</label>
            <input id="titulo" name="titulo" type="text" value="{{ old('titulo') }}" required placeholder="Ej. Foco activo en ladera norte de Chumpi">
        </div>

        <div class="form-group">
            <label for="distrito">Distrito</label>
            <input id="distrito" name="distrito" type="text" value="{{ old('distrito', 'Coracora') }}" required>
        </div>

        <div class="form-group">
            <label for="comunidad_id">Comunidad cercana</label>
            <select id="comunidad_id" name="comunidad_id">
                <option value="">— Seleccionar —</option>
                @foreach($comunidades as $com)
                    <option value="{{ $com->id }}" @selected(old('comunidad_id') == $com->id)>{{ $com->nombre }} ({{ $com->distrito }})</option>
                @endforeach
            </select>
        </div>

        <div class="form-group">
            <label for="brigada_id">Brigada asignada</label>
            <select id="brigada_id" name="brigada_id">
                <option value="">— Sin asignar —</option>
                @foreach($brigadas as $brig)
                    <option value="{{ $brig->id }}" @selected(old('brigada_id') == $brig->id)>{{ $brig->nombre }} ({{ $brig->estado }})</option>
                @endforeach
            </select>
        </div>

        <div class="form-group">
            <label for="latitud">Latitud</label>
            <input id="latitud" name="latitud" type="number" step="0.000001" value="{{ old('latitud', '-15.0189') }}" required>
        </div>

        <div class="form-group">
            <label for="longitud">Longitud</label>
            <input id="longitud" name="longitud" type="number" step="0.000001" value="{{ old('longitud', '-73.7806') }}" required>
        </div>

        <div class="form-group">
            <label for="severidad">Severidad</label>
            <select id="severidad" name="severidad" required>
                @foreach(['bajo', 'moderado', 'alto', 'critico'] as $sev)
                    <option value="{{ $sev }}" @selected(old('severidad', 'alto') === $sev)>{{ ucfirst($sev) }}</option>
                @endforeach
            </select>
        </div>

        <div class="form-group">
            <label for="estado">Estado</label>
            <select id="estado" name="estado" required>
                @foreach(['activo', 'en_control', 'controlado', 'extinguido'] as $est)
                    <option value="{{ $est }}" @selected(old('estado', 'activo') === $est)>{{ ucfirst(str_replace('_', ' ', $est)) }}</option>
                @endforeach
            </select>
        </div>

        <div class="form-group">
            <label for="origen">Origen de detección</label>
            <select id="origen" name="origen" required>
                @foreach(['satelital', 'ciudadano', 'mixto'] as $ori)
                    <option value="{{ $ori }}" @selected(old('origen', 'satelital') === $ori)>{{ ucfirst($ori) }}</option>
                @endforeach
            </select>
        </div>

        <div class="form-group">
            <label for="area_afectada_ha">Área estimada (ha)</label>
            <input id="area_afectada_ha" name="area_afectada_ha" type="number" step="0.01" min="0" value="{{ old('area_afectada_ha', '0') }}">
        </div>

        <div class="form-group full">
            <label for="descripcion">Descripción operativa</label>
            <textarea id="descripcion" name="descripcion">{{ old('descripcion') }}</textarea>
        </div>

        <div class="form-group full">
            <div class="row-actions">
                <button type="submit" class="btn btn-primary">Guardar Incidente</button>
                <a href="{{ route('incidentes.index') }}" class="btn btn-secondary">Cancelar</a>
            </div>
        </div>
    </form>
</section>
@endsection
