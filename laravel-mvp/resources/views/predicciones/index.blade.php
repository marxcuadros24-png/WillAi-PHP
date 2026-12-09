@extends('layouts.app')

@section('title', 'Predicción ML y Simulación')

@push('styles')
<link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" crossorigin="">
@endpush

@section('content')
<div class="page-header">
    <div>
        <h1 class="page-title">Motor Predictivo ML + Simulador Elíptico</h1>
        <p class="page-subtitle">Conexión híbrida Laravel → Microservicio Python (Random Forest .joblib + GeoTIFF DEM 30m).</p>
    </div>
    <div>
        @if($saludMl['online'])
            <span class="badge badge-online">Python ML Online ({{ $saludMl['data']['model_loaded'] ? 'RF cargado' : 'FWI' }})</span>
        @else
            <span class="badge badge-moderado">Python ML Offline — Usando Fallback PHP</span>
        @endif
    </div>
</div>

<div class="split-grid" style="margin-block-end: 1.25rem;">
    <section class="card">
        <div class="card-header">
            <h2 class="card-title">Visualización de Isócronas (1h · 3h · 6h)</h2>
            <span style="font-size:0.8rem; color:var(--text-secondary);">Haz clic en el mapa para seleccionar el punto de ignición</span>
        </div>
        <div id="sim-map" class="tactical-map" aria-label="Mapa de simulación de propagación de incendios"></div>
    </section>

    <section class="card">
        <h2 class="card-title" style="margin-block-end: 0.85rem;">Ejecutar Nueva Simulación</h2>
        <form method="POST" action="{{ route('predicciones.store') }}" class="form-grid">
            @csrf
            <div class="form-group full">
                <label for="incidente_id">Vincular a incidente (opcional)</label>
                <select id="incidente_id" name="incidente_id">
                    <option value="">Simulación libre</option>
                    @foreach($incidentes as $inc)
                        <option value="{{ $inc->id }}" data-lat="{{ $inc->latitud }}" data-lon="{{ $inc->longitud }}">
                            {{ $inc->codigo }} — {{ $inc->titulo }}
                        </option>
                    @endforeach
                </select>
            </div>
            <div class="form-group">
                <label for="latitud">Latitud</label>
                <input id="latitud" name="latitud" type="number" step="0.000001" value="{{ old('latitud', $seleccionada?->latitud ?? -15.0385) }}" required>
            </div>
            <div class="form-group">
                <label for="longitud">Longitud</label>
                <input id="longitud" name="longitud" type="number" step="0.000001" value="{{ old('longitud', $seleccionada?->longitud ?? -73.7412) }}" required>
            </div>
            <div class="form-group">
                <label for="temperatura_c">Temperatura (°C)</label>
                <input id="temperatura_c" name="temperatura_c" type="number" step="0.1" value="{{ old('temperatura_c', $clima['temperatura_c']) }}" required>
            </div>
            <div class="form-group">
                <label for="humedad_pct">Humedad (%)</label>
                <input id="humedad_pct" name="humedad_pct" type="number" step="0.1" value="{{ old('humedad_pct', $clima['humedad_pct']) }}" required>
            </div>
            <div class="form-group">
                <label for="viento_kmh">Viento (km/h)</label>
                <input id="viento_kmh" name="viento_kmh" type="number" step="0.1" value="{{ old('viento_kmh', $clima['viento_kmh']) }}" required>
            </div>
            <div class="form-group">
                <label for="dir_viento_grados">Dirección viento (°)</label>
                <input id="dir_viento_grados" name="dir_viento_grados" type="number" step="1" min="0" max="360" value="{{ old('dir_viento_grados', $clima['dir_viento_grados']) }}" required>
            </div>
            <div class="form-group full">
                <button type="submit" class="btn btn-primary">Calcular Riesgo ML y Propagación</button>
            </div>
        </form>
    </section>
</div>

<section class="card">
    <div tabindex="0" role="region" aria-labelledby="predicciones-caption" class="table-wrapper">
        <table class="data-table">
            <caption id="predicciones-caption">Historial de predicciones ejecutadas ({{ $predicciones->total() }})</caption>
            <thead>
                <tr>
                    <th>#</th>
                    <th>Coordenadas</th>
                    <th>Probabilidad</th>
                    <th>Nivel Riesgo</th>
                    <th>FWI / FFMC / ISI</th>
                    <th>Área 6h (ha)</th>
                    <th>Motor</th>
                    <th>Fecha</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($predicciones as $pred)
                    <tr>
                        <th class="mono">#{{ $pred->id }}</th>
                        <td data-label="Coordenadas" class="mono">{{ $pred->latitud }}, {{ $pred->longitud }}</td>
                        <td data-label="Probabilidad" class="tabular"><strong>{{ number_format($pred->probabilidad_ocurrencia * 100, 1) }}%</strong></td>
                        <td data-label="Nivel"><span class="badge badge-{{ $pred->nivel_riesgo }}">{{ $pred->nivel_riesgo }}</span></td>
                        <td data-label="FWI/FFMC/ISI" class="tabular">{{ $pred->fwi }} / {{ $pred->ffmc }} / {{ $pred->isi }}</td>
                        <td data-label="Área 6h" class="tabular">{{ number_format($pred->area_estimada_ha, 2) }} ha</td>
                        <td data-label="Motor"><span class="badge badge-neutral">{{ $pred->fuente_motor }}</span></td>
                        <td data-label="Fecha">{{ $pred->created_at?->format('d/m/Y H:i') }}</td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="8" class="empty-state">Ejecuta tu primera simulación usando el formulario superior.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
    <div style="margin-block-start: 1rem;">{{ $predicciones->links() }}</div>
</section>
@endsection

@push('scripts')
<script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js" crossorigin=""></script>
<script>
document.addEventListener('DOMContentLoaded', () => {
    const latInput = document.getElementById('latitud');
    const lonInput = document.getElementById('longitud');
    const incSelect = document.getElementById('incidente_id');

    const initLat = parseFloat(latInput.value) || -15.0385;
    const initLon = parseFloat(lonInput.value) || -73.7412;

    const map = L.map('sim-map').setView([initLat, initLon], 12);
    L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
        maxZoom: 18,
        attribution: '&copy; OpenStreetMap contributors'
    }).addTo(map);

    let marker = L.marker([initLat, initLon]).addTo(map).bindPopup('Punto de ignición seleccionado');

    map.on('click', (e) => {
        const lat = e.latlng.lat.toFixed(6);
        const lon = e.latlng.lng.toFixed(6);
        latInput.value = lat;
        lonInput.value = lon;
        marker.setLatLng(e.latlng);
    });

    incSelect.addEventListener('change', () => {
        const opt = incSelect.selectedOptions[0];
        if (opt && opt.dataset.lat && opt.dataset.lon) {
            latInput.value = opt.dataset.lat;
            lonInput.value = opt.dataset.lon;
            const pos = [parseFloat(opt.dataset.lat), parseFloat(opt.dataset.lon)];
            marker.setLatLng(pos);
            map.setView(pos, 13);
        }
    });

    const seleccionada = @json($seleccionada);
    if (seleccionada && seleccionada.geojson_propagacion) {
        const layer = L.geoJSON(seleccionada.geojson_propagacion, {
            style: feature => {
                const h = feature.properties?.hora || 6;
                return {
                    color: h === 1 ? '#dc2626' : (h === 3 ? '#ea580c' : '#7c3aed'),
                    weight: 2,
                    fillOpacity: h === 1 ? 0.35 : (h === 3 ? 0.22 : 0.14)
                };
            },
            onEachFeature: (feature, lyr) => {
                lyr.bindPopup(`Horizonte +${feature.properties?.hora}h · Área: ${feature.properties?.area_ha} ha`);
            }
        }).addTo(map);
        try { map.fitBounds(layer.getBounds(), { padding: [30, 30] }); } catch (e) {}
    }
});
</script>
@endpush
