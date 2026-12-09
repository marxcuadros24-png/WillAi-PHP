@extends('layouts.app')

@section('title', 'Brigadas de Respuesta')

@section('content')
<div class="page-header">
    <div>
        <h1 class="page-title">Brigadas Forestales y Comunitarias</h1>
        <p class="page-subtitle">Control de disponibilidad, despliegue y número de integrantes en campo.</p>
    </div>
</div>

<div class="split-grid">
    <section class="card">
        <div tabindex="0" role="region" aria-labelledby="brigadas-caption" class="table-wrapper">
            <table class="data-table">
                <caption id="brigadas-caption">Brigadas registradas ({{ $brigadas->count() }})</caption>
                <thead>
                    <tr>
                        <th>Código</th>
                        <th>Brigada / Líder</th>
                        <th>Distrito</th>
                        <th>Integrantes</th>
                        <th>Estado</th>
                        <th>Actualizar</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($brigadas as $brigada)
                        <tr>
                            <th class="mono">{{ $brigada->codigo }}</th>
                            <td data-label="Brigada">
                                <strong>{{ $brigada->nombre }}</strong>
                                <div style="font-size:0.8rem; color:var(--text-secondary);">{{ $brigada->lider }} · {{ $brigada->telefono }}</div>
                            </td>
                            <td data-label="Distrito">{{ $brigada->distrito }}</td>
                            <td data-label="Integrantes" class="tabular">{{ $brigada->integrantes }}</td>
                            <td data-label="Estado"><span class="badge badge-{{ $brigada->estado }}">{{ str_replace('_', ' ', $brigada->estado) }}</span></td>
                            <td data-label="Actualizar">
                                <form method="POST" action="{{ route('brigadas.update', $brigada) }}" class="row-actions">
                                    @csrf
                                    @method('PATCH')
                                    <select name="estado" aria-label="Estado de {{ $brigada->nombre }}" style="min-block-size:36px; width:auto; font-size:0.82rem;">
                                        @foreach(['disponible', 'desplegada', 'en_ruta', 'inactiva'] as $est)
                                            <option value="{{ $est }}" @selected($brigada->estado === $est)>{{ ucfirst(str_replace('_', ' ', $est)) }}</option>
                                        @endforeach
                                    </select>
                                    <button type="submit" class="btn btn-sm btn-secondary">Guardar</button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="empty-state">No hay brigadas registradas.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </section>

    <section class="card">
        <h2 class="card-title" style="margin-block-end: 0.85rem;">Registrar Nueva Brigada</h2>
        <form method="POST" action="{{ route('brigadas.store') }}" class="stack">
            @csrf
            <div class="form-group">
                <label for="codigo">Código</label>
                <input id="codigo" name="codigo" type="text" required placeholder="BRIG-UPA-04">
            </div>
            <div class="form-group">
                <label for="nombre">Nombre de brigada</label>
                <input id="nombre" name="nombre" type="text" required placeholder="Brigada Comunal Upahuacho">
            </div>
            <div class="form-group">
                <label for="distrito">Distrito</label>
                <input id="distrito" name="distrito" type="text" required value="Coracora">
            </div>
            <div class="form-group">
                <label for="lider">Líder / Comandante</label>
                <input id="lider" name="lider" type="text" required>
            </div>
            <div class="form-group">
                <label for="telefono">Teléfono</label>
                <input id="telefono" name="telefono" type="text">
            </div>
            <div class="form-group">
                <label for="integrantes">Integrantes</label>
                <input id="integrantes" name="integrantes" type="number" min="1" max="200" value="8" required>
            </div>
            <div class="form-group">
                <label for="estado">Estado inicial</label>
                <select id="estado" name="estado">
                    <option value="disponible">Disponible</option>
                    <option value="desplegada">Desplegada</option>
                    <option value="en_ruta">En ruta</option>
                </select>
            </div>
            <button type="submit" class="btn btn-primary">Crear Brigada</button>
        </form>
    </section>
</div>
@endsection
