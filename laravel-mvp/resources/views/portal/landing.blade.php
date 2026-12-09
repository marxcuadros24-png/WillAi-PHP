@extends('layouts.app')

@section('title', 'Portal Público y Alerta Temprana')

@push('styles')
<link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" crossorigin="">
@endpush

@section('content')
<section class="hero-portal" aria-labelledby="hero-heading">
    <img
        src="{{ asset('images/hero_andean_landscape.jpg') }}"
        alt="Paisaje altoandino de la provincia de Parinacochas, Ayacucho"
        class="hero-portal-bg"
        width="1600"
        height="900"
        fetchpriority="high"
    >
    <div class="hero-portal-scrim" aria-hidden="true"></div>

    <div class="hero-portal-content">
        <span class="hero-eyebrow">
            <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
                <circle cx="12" cy="12" r="9"/>
                <path d="M12 7v5l3 2"/>
            </svg>
            Parinacochas, Ayacucho · Monitoreo Satelital 24/7
        </span>

        <h1 id="hero-heading" class="hero-title">
            Alerta temprana y predicción inteligente de incendios forestales en los Andes
        </h1>

        <p class="hero-lead">
            WillAI integra detecciones satelitales <strong>NASA FIRMS</strong>, modelos de <strong>Machine Learning</strong> sobre relieve altoandino y reportes comunitarios para proteger vidas, bofedales y pastizales de Coracora, Chumpi, Pullo, Puyusca y Upahuacho.
        </p>

        <div class="row-actions">
            <a href="{{ route('reportes.create') }}" class="btn btn-primary">
                <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true">
                    <path d="M12 9v4"/>
                    <path d="M12 17h.01"/>
                    <path d="M10.29 3.86 1.82 18a2 2 0 0 0 1.71 3h16.94a2 2 0 0 0 1.71-3L13.71 3.86a2 2 0 0 0-3.42 0z"/>
                </svg>
                Reportar Foco de Incendio
            </a>
            <a href="{{ route('dashboard') }}" class="btn btn-ghost-dark">
                Abrir Mapa Táctico
            </a>
            @guest
                <a href="{{ route('login') }}" class="btn btn-ghost-dark">
                    Acceso Operadores COEL
                </a>
            @endguest
        </div>
    </div>
</section>

<section class="kpi-grid" aria-label="Estado actual en Parinacochas">
    <article class="kpi-card">
        <span class="kpi-label">Incidentes Activos</span>
        <span class="kpi-value">{{ $resumen['incidentes_activos'] }}</span>
        <span class="kpi-meta">Focos en seguimiento oficial</span>
    </article>
    <article class="kpi-card">
        <span class="kpi-label">Focos NASA FIRMS</span>
        <span class="kpi-value">{{ $resumen['focos_satelitales'] }}</span>
        <span class="kpi-meta">Detecciones VIIRS / MODIS</span>
    </article>
    <article class="kpi-card">
        <span class="kpi-label">Clima en Coracora</span>
        <span class="kpi-value">{{ number_format($clima['temperatura_c'], 1) }} °C</span>
        <span class="kpi-meta">Humedad {{ number_format($clima['humedad_pct'], 0) }}% · Viento {{ number_format($clima['viento_kmh'], 1) }} km/h</span>
    </article>
    <article class="kpi-card">
        <span class="kpi-label">Comunidades Monitoreadas</span>
        <span class="kpi-value">{{ $resumen['comunidades_monitoreadas'] }}</span>
        <span class="kpi-meta">
            Motor ML: {{ $saludMl['online'] ? 'Python RF en línea' : 'Fallback PHP activo' }}
        </span>
    </article>
</section>

<section class="portal-section">
    <div class="split-grid">
        <article class="card">
            <div class="card-header">
                <div>
                    <h2 class="card-title">Mapa Público de Incidentes y Comunidades</h2>
                    <p class="page-subtitle">Consulta en tiempo real los focos activos y las zonas priorizadas en Parinacochas.</p>
                </div>
                <a href="{{ route('dashboard') }}" class="btn btn-sm btn-secondary">Ver mapa completo</a>
            </div>
            <div id="public-map" class="tactical-map" aria-label="Mapa público de alertas e incidentes en Parinacochas"></div>
            <div class="map-legend">
                <span class="legend-item"><span class="legend-dot" style="background:#dc2626;"></span>Incidente activo</span>
                <span class="legend-item"><span class="legend-dot" style="background:#ea580c;"></span>En control</span>
                <span class="legend-item"><span class="legend-dot" style="background:#2563eb;"></span>Comunidad monitoreada</span>
            </div>
        </article>

        <aside class="card stack">
            <div class="card-header" style="margin-block-end: 0.25rem;">
                <h2 class="card-title">Boletín de Alertas Vigentes</h2>
                <span class="badge badge-critica">{{ $alertasActivas->count() }} activas</span>
            </div>
            <p class="page-subtitle" style="margin-top:0;">Recomendaciones oficiales en Español y Quechua para la población.</p>

            @forelse ($alertasActivas as $alerta)
                <article style="padding: 0.8rem; border: 1px solid var(--border-subtle); border-radius: var(--radius-sm); background: var(--bg-surface-muted);">
                    <div style="display:flex; justify-content:space-between; gap:0.5rem; align-items:flex-start;">
                        <strong style="font-size: 0.9rem;">{{ $alerta->titulo }}</strong>
                        <span class="badge badge-{{ $alerta->nivel }}">{{ $alerta->nivel }}</span>
                    </div>
                    <p style="margin: 0.4rem 0 0; font-size: 0.84rem; color: var(--text-secondary);">{{ $alerta->mensaje }}</p>
                    @if ($alerta->mensaje_quechua)
                        <div class="quechua-box"><strong>Quechua:</strong> {{ $alerta->mensaje_quechua }}</div>
                    @endif
                    <div style="margin-block-start: 0.45rem; font-size: 0.76rem; color: var(--text-secondary);">
                        {{ $alerta->comunidad?->nombre ?? 'Provincia de Parinacochas' }} · {{ $alerta->emitida_en?->diffForHumans() }}
                    </div>
                </article>
            @empty
                <div class="empty-state">
                    No existen alertas críticas vigentes en este momento.
                </div>
            @endforelse
        </aside>
    </div>
</section>

<section class="portal-section" aria-labelledby="pilares-heading">
    <h2 id="pilares-heading" class="section-heading">Cómo protege WillAI a las comunidades altoandinas</h2>
    <p class="section-desc">Arquitectura híbrida que combina gestión operativa en PHP/Laravel con ciencia de datos geoespacial en Python.</p>

    <div class="pillars-grid">
        <article class="pillar-card">
            <span class="pillar-icon" aria-hidden="true">
                <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8">
                    <circle cx="12" cy="12" r="3"/>
                    <path d="M19.4 15a8 8 0 1 0-14.8 0"/>
                    <path d="M22 12a10 10 0 1 0-20 0"/>
                </svg>
            </span>
            <h3 style="margin:0; font-size:1rem;">1. Detección Satelital NASA FIRMS</h3>
            <p style="margin:0; font-size:0.88rem; color:var(--text-secondary);">
                Sincronización de anomalías térmicas VIIRS (375 m) y MODIS (1 km) junto con meteorología en vivo de Open-Meteo sobre el polígono de Parinacochas.
            </p>
        </article>

        <article class="pillar-card">
            <span class="pillar-icon" aria-hidden="true">
                <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8">
                    <path d="M3 17l6-6 4 4 8-8"/>
                    <path d="M14 7h7v7"/>
                </svg>
            </span>
            <h3 style="margin:0; font-size:1rem;">2. Machine Learning y Simulador DEM</h3>
            <p style="margin:0; font-size:0.88rem; color:var(--text-secondary);">
                Modelo Random Forest calibrado y cálculo FWI altoandino conectados por microservicio Python para proyectar isócronas de avance a 1h, 3h y 6h sobre terreno real.
            </p>
        </article>

        <article class="pillar-card">
            <span class="pillar-icon" aria-hidden="true">
                <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8">
                    <path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"/>
                    <circle cx="9" cy="7" r="4"/>
                    <path d="M23 21v-2a4 4 0 0 0-3-3.87"/>
                    <path d="M16 3.13a4 4 0 0 1 0 7.75"/>
                </svg>
            </span>
            <h3 style="margin:0; font-size:1rem;">3. Prevención Comunitaria Bilingüe</h3>
            <p style="margin:0; font-size:0.88rem; color:var(--text-secondary);">
                Alertas tempranas en Español y Quechua para evitar accidentes en combate manual de ladera y resguardar bofedales comunales y ganado.
            </p>
        </article>
    </div>
</section>

<section class="portal-section" aria-labelledby="app-movil-heading">
    <div class="card app-video-showcase">
        <div class="app-video-copy">
            <span class="badge badge-alto" style="align-self: flex-start;">Aplicativo Móvil</span>
            <h2 id="app-movil-heading" class="section-heading" style="margin-block-start: 0.35rem;">
                WillAI en tu celular para reportes en campo
            </h2>
            <p class="section-desc" style="margin-block-end: 0.75rem;">
                Mira cómo funciona la aplicación móvil de WillAI para que vigías comunitarios y brigadas reciban alertas tempranas, consulten el riesgo en Parinacochas y envíen reportes georreferenciados desde cualquier comunidad.
            </p>
            <ul class="app-video-list">
                <li>Registro rápido de focos de humo o fuego con ubicación GPS.</li>
                <li>Alertas tempranas bilingües (Español y Quechua) en tiempo real.</li>
                <li>Integración directa con el Centro de Mando COEL y el mapa táctico.</li>
            </ul>
            <div class="row-actions" style="margin-block-start: 0.5rem;">
                <a href="{{ route('reportes.create') }}" class="btn btn-primary">Reportar desde la Web</a>
                <a href="{{ route('dashboard') }}" class="btn btn-secondary">Ver Mapa Táctico</a>
            </div>
        </div>

        <div class="app-video-frame">
            <video
                class="app-video-player"
                controls
                playsinline
                preload="metadata"
                poster="{{ asset('images/hero_andean_landscape.jpg') }}"
                aria-label="Video demostrativo del aplicativo móvil WillAI"
            >
                <source src="{{ asset('images/videodeaplicativomovil.mp4') }}" type="video/mp4">
                Tu navegador no soporta la reproducción de video HTML5.
                <a href="{{ asset('images/videodeaplicativomovil.mp4') }}">Descargar video</a>.
            </video>
        </div>
    </div>
</section>

<section class="cta-strip" aria-label="Participación ciudadana">
    <div>
        <h2 style="margin:0; font-size:1.2rem;">¿Observas humo o fuego en tu comunidad?</h2>
        <p style="margin:0.3rem 0 0; color:#cbd5e1; font-size:0.9rem;">
            Envía un reporte ciudadano con coordenadas y foto de evidencia en menos de un minuto. No necesitas cuenta.
        </p>
    </div>
    <div class="row-actions">
        <a href="{{ route('reportes.create') }}" class="btn btn-primary">Enviar Reporte Ahora</a>
        <a href="{{ route('register') }}" class="btn btn-ghost-dark">Registrarme como Vigía</a>
    </div>
</section>
@endsection

@push('scripts')
<script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js" crossorigin=""></script>
<script>
document.addEventListener('DOMContentLoaded', () => {
    const map = L.map('public-map').setView([-15.05, -73.76], 10);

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

    const incidentes = @json($incidentesActivos);
    const comunidades = @json($comunidades);

    incidentes.forEach(inc => {
        const color = inc.estado === 'activo' ? '#dc2626' : '#ea580c';
        L.circleMarker([inc.latitud, inc.longitud], {
            radius: 9, color: '#ffffff', weight: 2, fillColor: color, fillOpacity: 0.92
        }).addTo(map).bindPopup(
            `<strong>${inc.codigo}: ${inc.titulo}</strong><br>Distrito: ${inc.distrito}<br>Estado: ${inc.estado} · Área: ${inc.area_afectada_ha} ha`
        );
    });

    comunidades.forEach(com => {
        L.circleMarker([com.latitud, com.longitud], {
            radius: 5.5, color: '#1e3a8a', weight: 1.5, fillColor: '#2563eb', fillOpacity: 0.85
        }).addTo(map).bindPopup(
            `<strong>Comunidad ${com.nombre}</strong><br>Distrito: ${com.distrito} · ${com.altitud_msnm} msnm`
        );
    });
});
</script>
@endpush
