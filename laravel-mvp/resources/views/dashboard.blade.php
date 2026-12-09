@extends('layouts.app')

@section('title', 'Mapa Táctico')

@push('styles')
<link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" crossorigin="">
@endpush

@section('content')
<div class="page-header">
    <div>
        <h1 class="page-title">Centro de Mando Táctico — Parinacochas</h1>
        <p class="page-subtitle">Monitoreo satelital NASA FIRMS, reportes ciudadanos y simulación predictiva en tiempo real.</p>
    </div>
    <div class="row-actions">
        @if($saludMl['online'])
            <span class="badge badge-online">Microservicio Python ML: En línea</span>
        @else
            <span class="badge badge-moderado">Microservicio ML offline (Fallback PHP activo)</span>
        @endif

        @auth
            <form method="POST" action="{{ route('firms.sync') }}">
                @csrf
                <button type="submit" class="btn btn-secondary">Sincronizar NASA FIRMS</button>
            </form>
            <a href="{{ route('predicciones.index') }}" class="btn btn-primary">Ejecutar Predicción ML</a>
        @else
            <a href="{{ route('reportes.create') }}" class="btn btn-primary">Reportar Incendio</a>
        @endauth
    </div>
</div>

<section class="kpi-grid" aria-label="Indicadores operativos">
    <article class="kpi-card">
        <span class="kpi-label">Incidentes Activos</span>
        <span class="kpi-value">{{ $kpis['incidentes_activos'] }}</span>
        <span class="kpi-meta">En atención o control</span>
    </article>
    <article class="kpi-card">
        <span class="kpi-label">Área Afectada</span>
        <span class="kpi-value">{{ number_format($kpis['area_afectada_ha'], 2) }} ha</span>
        <span class="kpi-meta">Acumulado registrado</span>
    </article>
    <article class="kpi-card">
        <span class="kpi-label">Focos Satelitales</span>
        <span class="kpi-value">{{ $kpis['focos_firms'] }}</span>
        <span class="kpi-meta">VIIRS / MODIS Parinacochas</span>
    </article>
    <article class="kpi-card">
        <span class="kpi-label">Clima Coracora</span>
        <span class="kpi-value">{{ number_format($clima['temperatura_c'], 1) }} °C</span>
        <span class="kpi-meta">HR {{ number_format($clima['humedad_pct'], 0) }}% · Viento {{ number_format($clima['viento_kmh'], 1) }} km/h</span>
    </article>
    <article class="kpi-card">
        <span class="kpi-label">Brigadas Operativas</span>
        <span class="kpi-value">{{ $kpis['brigadas_activas'] }}</span>
        <span class="kpi-meta">Disponibles o desplegadas</span>
    </article>
    <article class="kpi-card">
        <span class="kpi-label">Reportes Pendientes</span>
        <span class="kpi-value">{{ $kpis['reportes_pendientes'] }}</span>
        <span class="kpi-meta">Por validar en COEL</span>
    </article>
</section>

<div class="split-grid">
    <section class="card">
        <div class="card-header">
            <h2 class="card-title">Mapa Geoespacial de Parinacochas</h2>
            <span class="mono" style="font-size: 0.78rem; color: var(--text-secondary);">WGS84 · Coracora (-15.0189, -73.7806)</span>
        </div>
        <div id="tactical-map" class="tactical-map" aria-label="Mapa interactivo de incendios forestales en Parinacochas"></div>
        <div class="map-legend">
            <span class="legend-item"><span class="legend-dot" style="background:#dc2626;"></span>Incidente activo</span>
            <span class="legend-item"><span class="legend-dot" style="background:#f97316;"></span>Foco satelital FIRMS</span>
            <span class="legend-item"><span class="legend-dot" style="background:#2563eb;"></span>Comunidad andina</span>
            <span class="legend-item"><span class="legend-dot" style="background:#16a34a;"></span>Brigada</span>
            <span class="legend-item"><span class="legend-dot" style="background:#7c3aed;"></span>Propagación simulada (1h/3h/6h)</span>
        </div>
    </section>

    <aside class="stack">
        <section class="card">
            <div class="card-header">
                <h2 class="card-title">Alertas Tempranas Activas</h2>
                @auth
                    <a href="{{ route('alertas.index') }}" class="btn btn-sm btn-secondary">Gestionar</a>
                @endauth
            </div>
            @forelse ($alertasActivas as $alerta)
                <article style="padding-block: 0.65rem; border-block-end: 1px solid var(--border-subtle);">
                    <div style="display:flex; justify-content:space-between; gap:0.5rem; align-items:center;">
                        <strong style="font-size: 0.9rem;">{{ $alerta->titulo }}</strong>
                        <span class="badge badge-{{ $alerta->nivel }}">{{ $alerta->nivel }}</span>
                    </div>
                    <p style="margin: 0.35rem 0 0; font-size: 0.84rem; color: var(--text-secondary);">{{ $alerta->mensaje }}</p>
                    @if ($alerta->mensaje_quechua)
                        <div class="quechua-box"><strong>Quechua:</strong> {{ $alerta->mensaje_quechua }}</div>
                    @endif
                </article>
            @empty
                <p class="empty-state">No hay alertas activas en este momento.</p>
            @endforelse
        </section>

        <section class="card">
            <div class="card-header">
                <h2 class="card-title">Última Simulación ML</h2>
                @auth
                    <a href="{{ route('predicciones.index') }}" class="btn btn-sm btn-secondary">Simular</a>
                @endauth
            </div>
            @if ($ultimaPrediccion)
                <div class="stack" style="font-size: 0.875rem;">
                    <div style="display:flex; justify-content:space-between;">
                        <span>Probabilidad de ocurrencia</span>
                        <strong class="tabular">{{ number_format($ultimaPrediccion->probabilidad_ocurrencia * 100, 1) }}%</strong>
                    </div>
                    <div style="display:flex; justify-content:space-between;">
                        <span>Índice FWI / FFMC</span>
                        <strong class="tabular">{{ $ultimaPrediccion->fwi }} / {{ $ultimaPrediccion->ffmc }}</strong>
                    </div>
                    <div style="display:flex; justify-content:space-between;">
                        <span>Área estimada (6h)</span>
                        <strong class="tabular">{{ number_format($ultimaPrediccion->area_estimada_ha, 2) }} ha</strong>
                    </div>
                    <div style="display:flex; justify-content:space-between;">
                        <span>Motor utilizado</span>
                        <span class="badge badge-neutral">{{ $ultimaPrediccion->fuente_motor }}</span>
                    </div>
                </div>
            @else
                <p class="empty-state" style="padding: 1rem;">Aún no se han ejecutado simulaciones. Ejecuta una desde <strong>Predicción ML</strong>.</p>
            @endif
        </section>
    </aside>
</div>
@endsection

@push('scripts')
<script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js" crossorigin=""></script>
<script>
document.addEventListener('DOMContentLoaded', () => {
    const map = L.map('tactical-map').setView([-15.05, -73.76], 10);

    L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
        maxZoom: 18,
        attribution: '&copy; OpenStreetMap contributors'
    }).addTo(map);

    fetch('{{ asset('data/limite_parinacochas.geojson') }}')
        .then(r => r.ok ? r.json() : null)
        .then(data => {
            if (data) {
                L.geoJSON(data, { style: { color: '#334155', weight: 2, fillOpacity: 0.04 } }).addTo(map);
            }
        }).catch(() => {});

    const incidentes = @json($incidentes);
    const detecciones = @json($detecciones);
    const comunidades = @json($comunidades);
    const brigadas = @json($brigadas);
    const ultimaPrediccion = @json($ultimaPrediccion);

    incidentes.forEach(inc => {
        const color = inc.estado === 'activo' ? '#dc2626' : (inc.estado === 'en_control' ? '#ea580c' : '#16a34a');
        L.circleMarker([inc.latitud, inc.longitud], {
            radius: 9, color: '#ffffff', weight: 2, fillColor: color, fillOpacity: 0.9
        }).addTo(map).bindPopup(
            `<strong>${inc.codigo}: ${inc.titulo}</strong><br>Distrito: ${inc.distrito}<br>Severidad: ${inc.severidad} · Estado: ${inc.estado}<br>Área: ${inc.area_afectada_ha} ha`
        );
    });

    detecciones.forEach(det => {
        L.circleMarker([det.latitud, det.longitud], {
            radius: 5, color: '#9a3412', weight: 1, fillColor: '#f97316', fillOpacity: 0.85
        }).addTo(map).bindPopup(
            `<strong>Foco Satelital ${det.satelite}</strong><br>FRP: ${det.frp} MW · Confianza: ${det.confianza}`
        );
    });

    comunidades.forEach(com => {
        L.circleMarker([com.latitud, com.longitud], {
            radius: 6, color: '#1e3a8a', weight: 1.5, fillColor: '#2563eb', fillOpacity: 0.8
        }).addTo(map).bindPopup(
            `<strong>Comunidad ${com.nombre}</strong><br>Distrito: ${com.distrito}<br>Altitud: ${com.altitud_msnm} msnm · Pob.: ${com.poblacion_estimada}`
        );
    });

    brigadas.forEach(br => {
        if (br.latitud && br.longitud) {
            L.circleMarker([br.latitud, br.longitud], {
                radius: 6, color: '#14532d', weight: 1.5, fillColor: '#16a34a', fillOpacity: 0.9
            }).addTo(map).bindPopup(
                `<strong>${br.nombre}</strong><br>Líder: ${br.lider}<br>Estado: ${br.estado} (${br.integrantes} integrantes)`
            );
        }
    });

    if (ultimaPrediccion && ultimaPrediccion.geojson_propagacion) {
        L.geoJSON(ultimaPrediccion.geojson_propagacion, {
            style: feature => {
                const h = feature.properties?.hora || 6;
                return {
                    color: h === 1 ? '#dc2626' : (h === 3 ? '#ea580c' : '#7c3aed'),
                    weight: 2,
                    fillOpacity: h === 1 ? 0.35 : (h === 3 ? 0.22 : 0.14)
                };
            },
            onEachFeature: (feature, layer) => {
                layer.bindPopup(`Isócrona +${feature.properties?.hora}h · Área: ${feature.properties?.area_ha} ha`);
            }
        }).addTo(map);
    }
});
</script>
@endpush
