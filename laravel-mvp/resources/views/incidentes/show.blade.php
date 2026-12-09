@extends('layouts.app')

@section('title', $incidente->codigo)

@section('content')
<div class="page-header">
    <div>
        <h1 class="page-title">{{ $incidente->codigo }} — {{ $incidente->titulo }}</h1>
        <p class="page-subtitle">Distrito {{ $incidente->distrito }} · Detectado {{ $incidente->detectado_en?->diffForHumans() ?? 'recientemente' }}</p>
    </div>
    <div class="row-actions">
        <a href="{{ route('incidentes.edit', $incidente) }}" class="btn btn-secondary">Editar</a>
        <form method="POST" action="{{ route('incidentes.destroy', $incidente) }}" onsubmit="return confirm('¿Eliminar este incidente?');">
            @csrf
            @method('DELETE')
            <button type="submit" class="btn btn-danger">Eliminar</button>
        </form>
        <a href="{{ route('incidentes.index') }}" class="btn btn-secondary">Volver</a>
    </div>
</div>

<div class="two-col-grid">
    <section class="card stack">
        <h2 class="card-title">Resumen Operativo</h2>
        <div style="display:flex; gap:0.5rem; flex-wrap:wrap;">
            <span class="badge badge-{{ $incidente->severidad }}">Severidad: {{ $incidente->severidad }}</span>
            <span class="badge badge-{{ $incidente->estado }}">Estado: {{ str_replace('_', ' ', $incidente->estado) }}</span>
            <span class="badge badge-neutral">Origen: {{ $incidente->origen }}</span>
        </div>
        <p style="margin: 0.25rem 0;">{{ $incidente->descripcion ?: 'Sin descripción detallada.' }}</p>
        <dl style="display:grid; grid-template-columns: max-content 1fr; gap: 0.4rem 1rem; margin: 0; font-size: 0.88rem;">
            <dt style="color:var(--text-secondary);">Coordenadas</dt>
            <dd class="mono" style="margin:0;">{{ $incidente->latitud }}, {{ $incidente->longitud }}</dd>
            <dt style="color:var(--text-secondary);">Área afectada</dt>
            <dd class="tabular" style="margin:0;"><strong>{{ number_format($incidente->area_afectada_ha, 2) }} ha</strong></dd>
            <dt style="color:var(--text-secondary);">Comunidad cercana</dt>
            <dd style="margin:0;">{{ $incidente->comunidad?->nombre ?? 'No asociada' }}</dd>
            <dt style="color:var(--text-secondary);">Brigada asignada</dt>
            <dd style="margin:0;">{{ $incidente->brigada?->nombre ?? 'Sin asignar' }}</dd>
        </dl>
    </section>

    <section class="card stack">
        <h2 class="card-title">Alertas y Reportes Vinculados</h2>
        <div>
            <strong>Alertas emitidas ({{ $incidente->alertas->count() }})</strong>
            @forelse($incidente->alertas as $alerta)
                <p style="margin:0.35rem 0; font-size:0.86rem;">
                    <span class="badge badge-{{ $alerta->nivel }}">{{ $alerta->nivel }}</span>
                    {{ $alerta->titulo }}
                </p>
            @empty
                <p style="color:var(--text-secondary); font-size:0.85rem;">Sin alertas vinculadas.</p>
            @endforelse
        </div>
        <div>
            <strong>Reportes ciudadanos ({{ $incidente->reportes->count() }})</strong>
            @forelse($incidente->reportes as $rep)
                <p style="margin:0.35rem 0; font-size:0.86rem;">{{ $rep->nombre_reportante }}: {{ $rep->descripcion }}</p>
            @empty
                <p style="color:var(--text-secondary); font-size:0.85rem;">Sin reportes ciudadanos vinculados.</p>
            @endforelse
        </div>
    </section>
</div>
@endsection
