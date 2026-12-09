# WillAI Laravel MVP — Design System

## 1. Dominio y Referentes (Fase 0)
- **Sistema:** Centro de Mando Táctico y Alerta Temprana de Incendios Forestales para Parinacochas, Ayacucho (Perú).
- **Usuarios:** Operadores de emergencia (COEP/COEL), brigadistas forestales y ciudadanos/autoridades comunales.
- **Referentes:** NASA FIRMS Fire Map (mapa a pantalla completa con capas conmutables y leyenda de severidad), Copernicus EFFIS (KPIs numéricos tabulares de riesgo FWI), CAL FIRE Incident Hub (listado limpio de incidentes con estado y nivel de contención).

## 2. Paleta Semántica (Fase 1)
- **Superficies:**
  - `--bg-canvas`: `#f4f5f7` (fondo general de trabajo, reduce fatiga visual)
  - `--bg-surface`: `#ffffff` (tarjetas, paneles y tablas)
  - `--bg-header`: `#111827` (barra de mando táctica de alto contraste)
  - `--border-subtle`: `#e2e8f0` (bordes `1px` sin sombras pesadas)
- **Texto (WCAG AA+):**
  - `--text-primary`: `#0f172a`
  - `--text-secondary`: `#475569`
  - `--text-inverse`: `#f8fafc`
- **Acentos y Severidad:**
  - `--accent-primary`: `#c2410c` (naranja brasa andino, CTA principal)
  - `--accent-hover`: `#9a3412`
  - `--status-critico`: `#b91c1c` / fondo `#fef2f2`
  - `--status-alto`: `#c2410c` / fondo `#fff7ed`
  - `--status-moderado`: `#a16207` / fondo `#fefce8`
  - `--status-bajo`: `#15803d` / fondo `#f0fdf4`

## 3. Tipografía, Densidad y Ergonomía
- **Tipografía:** `Inter` / `system-ui` para UI y `JetBrains Mono` / `ui-monospace` con `font-variant-numeric: tabular-nums` en coordenadas, FRP, FWI y KPIs.
- **Radios:** `6px` en controles e inputs, `10px` en tarjetas.
- **Iconografía:** SVGs inline limpios con `stroke-width="1.75"` (cero emojis en UI).
- **Accesibilidad:** Tablas responsivas con `@container` queries y `aria-labelledby`, navegación con `aria-current="page"`, targets táctiles >= `44px`, inputs >= `16px` en móvil.
