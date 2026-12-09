@extends('layouts.app')

@section('title', 'Reportes Ciudadanos')

@section('content')
<div class="page-header">
    <div>
        <h1 class="page-title">Verificación de Reportes Ciudadanos</h1>
        <p class="page-subtitle">Valida alertas enviadas por pobladores y conviértelas en incidentes oficiales con un clic.</p>
    </div>
    <a href="{{ route('reportes.create') }}" class="btn btn-primary">Nuevo Reporte</a>
</div>

<section class="card">
    <div tabindex="0" role="region" aria-labelledby="reportes-caption" class="table-wrapper">
        <table class="data-table">
            <caption id="reportes-caption">Reportes ciudadanos recibidos ({{ $reportes->total() }})</caption>
            <thead>
                <tr>
                    <th>#</th>
                    <th>Reportante</th>
                    <th>Distrito</th>
                    <th>Descripción</th>
                    <th>Coordenadas</th>
                    <th>Estado</th>
                    <th>Acciones</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($reportes as $rep)
                    <tr>
                        <th class="mono">#{{ $rep->id }}</th>
                        <td data-label="Reportante">
                            <strong>{{ $rep->nombre_reportante }}</strong>
                            @if($rep->telefono)
                                <div class="mono" style="font-size:0.78rem; color:var(--text-secondary);">{{ $rep->telefono }}</div>
                            @endif
                        </td>
                        <td data-label="Distrito">{{ $rep->distrito }}</td>
                        <td data-label="Descripción">
                            {{ $rep->descripcion }}
                            @if($rep->evidencia_path)
                                <div style="margin-block-start:0.35rem;">
                                    <a href="{{ asset('storage/'.$rep->evidencia_path) }}" target="_blank" rel="noopener">Ver evidencia adjunta</a>
                                </div>
                            @endif
                        </td>
                        <td data-label="Coordenadas" class="mono">{{ $rep->latitud }}, {{ $rep->longitud }}</td>
                        <td data-label="Estado"><span class="badge badge-{{ $rep->estado }}">{{ $rep->estado }}</span></td>
                        <td data-label="Acciones">
                            @if($rep->estado === 'pendiente')
                                <div class="row-actions">
                                    <form method="POST" action="{{ route('reportes.estado', $rep) }}">
                                        @csrf
                                        @method('PATCH')
                                        <input type="hidden" name="estado" value="verificado">
                                        <input type="hidden" name="crear_incidente" value="1">
                                        <button type="submit" class="btn btn-sm btn-primary">Verificar + Incidente</button>
                                    </form>
                                    <form method="POST" action="{{ route('reportes.estado', $rep) }}">
                                        @csrf
                                        @method('PATCH')
                                        <input type="hidden" name="estado" value="descartado">
                                        <button type="submit" class="btn btn-sm btn-secondary">Descartar</button>
                                    </form>
                                </div>
                            @elseif($rep->incidente)
                                <a href="{{ route('incidentes.show', $rep->incidente) }}" class="btn btn-sm btn-secondary">Ver {{ $rep->incidente->codigo }}</a>
                            @else
                                <span style="color:var(--text-secondary); font-size:0.82rem;">Procesado</span>
                            @endif
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="7" class="empty-state">No hay reportes ciudadanos registrados.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
    <div style="margin-block-start: 1rem;">{{ $reportes->links() }}</div>
</section>
@endsection
