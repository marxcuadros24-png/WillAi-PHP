@extends('layouts.app')

@section('title', 'Alertas Tempranas')

@section('content')
<div class="page-header">
    <div>
        <h1 class="page-title">Alertas Tempranas Bilingües (Español / Quechua)</h1>
        <p class="page-subtitle">Emisión de alertas preventivas y críticas para comunidades de Parinacochas.</p>
    </div>
</div>

<div class="split-grid">
    <section class="card stack">
        <h2 class="card-title">Historial de Alertas ({{ $alertas->total() }})</h2>
        @forelse ($alertas as $alerta)
            <article style="padding: 0.9rem; border: 1px solid var(--border-subtle); border-radius: var(--radius-sm);">
                <div style="display:flex; justify-content:space-between; align-items:center; gap:0.5rem; flex-wrap:wrap;">
                    <strong>{{ $alerta->titulo }}</strong>
                    <div class="row-actions">
                        <span class="badge badge-{{ $alerta->nivel }}">{{ $alerta->nivel }}</span>
                        <span class="badge badge-{{ $alerta->estado }}">{{ $alerta->estado }}</span>
                    </div>
                </div>
                <p style="margin: 0.45rem 0 0; font-size: 0.88rem;">{{ $alerta->mensaje }}</p>
                @if ($alerta->mensaje_quechua)
                    <div class="quechua-box"><strong>Quechua:</strong> {{ $alerta->mensaje_quechua }}</div>
                @endif
                <div style="margin-block-start: 0.65rem; display:flex; justify-content:space-between; align-items:center; font-size:0.8rem; color:var(--text-secondary); flex-wrap:wrap; gap:0.5rem;">
                    <span>
                        {{ $alerta->comunidad?->nombre ?? 'Toda la provincia' }}
                        @if($alerta->incidente) · {{ $alerta->incidente->codigo }} @endif
                        · {{ $alerta->emitida_en?->diffForHumans() }}
                    </span>
                    @if ($alerta->estado === 'activa')
                        <form method="POST" action="{{ route('alertas.resolver', $alerta) }}">
                            @csrf
                            @method('PATCH')
                            <button type="submit" class="btn btn-sm btn-secondary">Marcar resuelta</button>
                        </form>
                    @endif
                </div>
            </article>
        @empty
            <p class="empty-state">No hay alertas emitidas.</p>
        @endforelse
        <div>{{ $alertas->links() }}</div>
    </section>

    <section class="card">
        <h2 class="card-title" style="margin-block-end: 0.85rem;">Emitir Nueva Alerta</h2>
        <form method="POST" action="{{ route('alertas.store') }}" class="stack">
            @csrf
            <div class="form-group">
                <label for="titulo">Título de la alerta</label>
                <input id="titulo" name="titulo" type="text" required placeholder="Alerta preventiva en quebrada...">
            </div>
            <div class="form-group">
                <label for="nivel">Nivel de severidad</label>
                <select id="nivel" name="nivel" required>
                    <option value="critica">Crítica (Roja)</option>
                    <option value="preventiva" selected>Preventiva (Naranja)</option>
                    <option value="informativa">Informativa</option>
                </select>
            </div>
            <div class="form-group">
                <label for="comunidad_id">Comunidad destinataria</label>
                <select id="comunidad_id" name="comunidad_id">
                    <option value="">Toda la provincia</option>
                    @foreach($comunidades as $com)
                        <option value="{{ $com->id }}">{{ $com->nombre }} ({{ $com->distrito }})</option>
                    @endforeach
                </select>
            </div>
            <div class="form-group">
                <label for="incidente_id">Incidente asociado (opcional)</label>
                <select id="incidente_id" name="incidente_id">
                    <option value="">Ninguno</option>
                    @foreach($incidentes as $inc)
                        <option value="{{ $inc->id }}">{{ $inc->codigo }} — {{ $inc->titulo }}</option>
                    @endforeach
                </select>
            </div>
            <div class="form-group">
                <label for="mensaje">Mensaje en Español</label>
                <textarea id="mensaje" name="mensaje" required></textarea>
            </div>
            <div class="form-group">
                <label for="mensaje_quechua">Mensaje en Quechua (opcional)</label>
                <textarea id="mensaje_quechua" name="mensaje_quechua" placeholder="Qata wichayman amapuni asuykuychu..."></textarea>
            </div>
            <button type="submit" class="btn btn-primary">Emitir Alerta Temprana</button>
        </form>
    </section>
</div>
@endsection
