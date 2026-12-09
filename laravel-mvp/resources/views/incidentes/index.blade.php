@extends('layouts.app')

@section('title', 'Incidentes de Incendio')

@section('content')
<div class="page-header">
    <div>
        <h1 class="page-title">Gestión de Incidentes Forestales</h1>
        <p class="page-subtitle">Registro, seguimiento operativo y asignación de brigadas en Parinacochas.</p>
    </div>
    <a href="{{ route('incidentes.create') }}" class="btn btn-primary">Nuevo Incidente</a>
</div>

<section class="card" style="margin-block-end: 1rem;">
    <form method="GET" action="{{ route('incidentes.index') }}" class="form-grid">
        <div class="form-group">
            <label for="buscar">Buscar</label>
            <input id="buscar" name="buscar" type="text" value="{{ request('buscar') }}" placeholder="Código, título o distrito">
        </div>
        <div class="form-group">
            <label for="estado">Estado</label>
            <select id="estado" name="estado">
                <option value="">Todos</option>
                @foreach(['activo', 'en_control', 'controlado', 'extinguido'] as $est)
                    <option value="{{ $est }}" @selected(request('estado') === $est)>{{ ucfirst(str_replace('_', ' ', $est)) }}</option>
                @endforeach
            </select>
        </div>
        <div class="form-group">
            <label for="severidad">Severidad</label>
            <select id="severidad" name="severidad">
                <option value="">Todas</option>
                @foreach(['critico', 'alto', 'moderado', 'bajo'] as $sev)
                    <option value="{{ $sev }}" @selected(request('severidad') === $sev)>{{ ucfirst($sev) }}</option>
                @endforeach
            </select>
        </div>
        <div class="form-group" style="justify-content: flex-end;">
            <div class="row-actions">
                <button type="submit" class="btn btn-secondary">Filtrar</button>
                <a href="{{ route('incidentes.index') }}" class="btn btn-secondary">Limpiar</a>
            </div>
        </div>
    </form>
</section>

<section class="card">
    <div tabindex="0" role="region" aria-labelledby="incidentes-caption" class="table-wrapper">
        <table class="data-table">
            <caption id="incidentes-caption">Listado de incidentes forestales registrados ({{ $incidentes->total() }})</caption>
            <thead>
                <tr>
                    <th>Código</th>
                    <th>Incidente</th>
                    <th>Distrito / Comunidad</th>
                    <th>Severidad</th>
                    <th>Estado</th>
                    <th>Área (ha)</th>
                    <th>Brigada</th>
                    <th>Acciones</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($incidentes as $incidente)
                    <tr>
                        <th class="mono">{{ $incidente->codigo }}</th>
                        <td data-label="Incidente">
                            <a href="{{ route('incidentes.show', $incidente) }}" style="font-weight: 600; color: var(--text-primary);">
                                {{ $incidente->titulo }}
                            </a>
                        </td>
                        <td data-label="Ubicación">
                            {{ $incidente->distrito }}
                            @if($incidente->comunidad)
                                <span style="color: var(--text-secondary);">· {{ $incidente->comunidad->nombre }}</span>
                            @endif
                        </td>
                        <td data-label="Severidad"><span class="badge badge-{{ $incidente->severidad }}">{{ $incidente->severidad }}</span></td>
                        <td data-label="Estado"><span class="badge badge-{{ $incidente->estado }}">{{ str_replace('_', ' ', $incidente->estado) }}</span></td>
                        <td data-label="Área (ha)" class="tabular">{{ number_format($incidente->area_afectada_ha, 2) }}</td>
                        <td data-label="Brigada">{{ $incidente->brigada?->nombre ?? 'Sin asignar' }}</td>
                        <td data-label="Acciones">
                            <div class="row-actions">
                                <a href="{{ route('incidentes.show', $incidente) }}" class="btn btn-sm btn-secondary">Ver</a>
                                <a href="{{ route('incidentes.edit', $incidente) }}" class="btn btn-sm btn-secondary">Editar</a>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="8" class="empty-state">No hay incidentes registrados con esos filtros.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
    <div style="margin-block-start: 1rem;">{{ $incidentes->links() }}</div>
</section>
@endsection
