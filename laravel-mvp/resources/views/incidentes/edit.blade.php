@extends('layouts.app')

@section('title', 'Editar ' . $incidente->codigo)

@section('content')
<div class="page-header">
    <div>
        <h1 class="page-title">Editar Incidente {{ $incidente->codigo }}</h1>
        <p class="page-subtitle">Actualiza el estado operativo, brigada o área afectada.</p>
    </div>
    <a href="{{ route('incidentes.show', $incidente) }}" class="btn btn-secondary">Volver al detalle</a>
</div>

<section class="card">
    <form method="POST" action="{{ route('incidentes.update', $incidente) }}" class="form-grid">
        @csrf
        @method('PUT')

        <div class="form-group full">
            <label for="titulo">Título del incidente</label>
            <input id="titulo" name="titulo" type="text" value="{{ old('titulo', $incidente->titulo) }}" required>
        </div>

        <div class="form-group">
            <label for="distrito">Distrito</label>
            <input id="distrito" name="distrito" type="text" value="{{ old('distrito', $incidente->distrito) }}" required>
        </div>

        <div class="form-group">
            <label for="comunidad_id">Comunidad cercana</label>
            <select id="comunidad_id" name="comunidad_id">
                <option value="">— Seleccionar —</option>
                @foreach($comunidades as $com)
                    <option value="{{ $com->id }}" @selected(old('comunidad_id', $incidente->comunidad_id) == $com->id)>{{ $com->nombre }} ({{ $com->distrito }})</option>
                @endforeach
            </select>
        </div>

        <div class="form-group">
            <label for="brigada_id">Brigada asignada</label>
            <select id="brigada_id" name="brigada_id">
                <option value="">— Sin asignar —</option>
                @foreach($brigadas as $brig)
                    <option value="{{ $brig->id }}" @selected(old('brigada_id', $incidente->brigada_id) == $brig->id)>{{ $brig->nombre }}</option>
                @endforeach
            </select>
        </div>

        <div class="form-group">
            <label for="latitud">Latitud</label>
            <input id="latitud" name="latitud" type="number" step="0.000001" value="{{ old('latitud', $incidente->latitud) }}" required>
        </div>

        <div class="form-group">
            <label for="longitud">Longitud</label>
            <input id="longitud" name="longitud" type="number" step="0.000001" value="{{ old('longitud', $incidente->longitud) }}" required>
        </div>

        <div class="form-group">
            <label for="severidad">Severidad</label>
            <select id="severidad" name="severidad" required>
                @foreach(['bajo', 'moderado', 'alto', 'critico'] as $sev)
                    <option value="{{ $sev }}" @selected(old('severidad', $incidente->severidad) === $sev)>{{ ucfirst($sev) }}</option>
                @endforeach
            </select>
        </div>

        <div class="form-group">
            <label for="estado">Estado</label>
            <select id="estado" name="estado" required>
                @foreach(['activo', 'en_control', 'controlado', 'extinguido'] as $est)
                    <option value="{{ $est }}" @selected(old('estado', $incidente->estado) === $est)>{{ ucfirst(str_replace('_', ' ', $est)) }}</option>
                @endforeach
            </select>
        </div>

        <div class="form-group">
            <label for="origen">Origen</label>
            <select id="origen" name="origen" required>
                @foreach(['satelital', 'ciudadano', 'mixto'] as $ori)
                    <option value="{{ $ori }}" @selected(old('origen', $incidente->origen) === $ori)>{{ ucfirst($ori) }}</option>
                @endforeach
            </select>
        </div>

        <div class="form-group">
            <label for="area_afectada_ha">Área afectada (ha)</label>
            <input id="area_afectada_ha" name="area_afectada_ha" type="number" step="0.01" min="0" value="{{ old('area_afectada_ha', $incidente->area_afectada_ha) }}">
        </div>

        <div class="form-group full">
            <label for="descripcion">Descripción operativa</label>
            <textarea id="descripcion" name="descripcion">{{ old('descripcion', $incidente->descripcion) }}</textarea>
        </div>

        <div class="form-group full">
            <div class="row-actions">
                <button type="submit" class="btn btn-primary">Actualizar Incidente</button>
                <a href="{{ route('incidentes.show', $incidente) }}" class="btn btn-secondary">Cancelar</a>
            </div>
        </div>
    </form>
</section>
@endsection
