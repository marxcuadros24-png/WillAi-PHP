# WillAI — PHP / Laravel 13 + Microservicio Python ML + Docker

Sistema de Alerta Temprana y Predicción de Incendios Forestales para **Parinacochas, Ayacucho (Perú)**.

## Arquitectura

- **`laravel-mvp/`**: Aplicación monolítica en **PHP 8.3 + Laravel 13 + Blade + Leaflet + MySQL**:
  - Portal Público y Landing Page (`/`) con mapa interactivo y boletín de alertas bilingüe (Español / Quechua).
  - Centro de Mando Táctico (`/mapa`) con capas GeoJSON de Parinacochas, incidentes, brigadas y focos satelitales NASA FIRMS.
  - Módulos CRUD completos: Incidentes, Reportes Ciudadanos (con evidencia fotográfica), Brigadas, Alertas Tempranas y Predicciones ML.
  - Consumo de **NASA FIRMS** (`php artisan firms:sync`) y **Open-Meteo**, con fallback automático en PHP puro si el microservicio Python está apagado.
- **`ml-service/`**: Microservicio HTTP ligero en **Python 3.12** (puerto `8001`) que carga el modelo **Random Forest** entrenado (`modelo_ocurrencia_rf.joblib`), el índice **FWI altoandino** y los rasters GeoTIFF DEM/combustible de Coracora (`coracora_dem_utm18s.tif`, `coracora_combustible_utm18s.tif`).
- **`compose.yaml`**: Orquestación Docker multi-stage solo para `laravel` y `ml-service` (conectándose a MySQL de XAMPP en el host mediante `host.docker.internal`).

---

## Puesta en marcha rápida con Docker

1. Copia el archivo de entorno y genera `APP_KEY`:
   ```powershell
   copy laravel-mvp\.env.example laravel-mvp\.env
   ```
   *(Edita `laravel-mvp/.env` si necesitas configurar `APP_KEY`, credenciales MySQL o `NASA_FIRMS_MAP_KEY`.)*

2. Enciende **MySQL en XAMPP** y crea la base de datos:
   ```sql
   CREATE DATABASE willai_laravel CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
   ```

3. Levanta los contenedores:
   ```powershell
   docker compose up -d --build
   ```

4. Ejecuta migraciones, genera clave (si estaba vacía) y carga datos de demostración:
   ```powershell
   docker compose exec laravel php artisan key:generate
   docker compose exec laravel php artisan migrate --seed
   ```

## Accesos Demo

- **Portal Público:** `http://localhost:8000/`
- **Mapa Táctico:** `http://localhost:8000/mapa`
- **Salud Microservicio ML:** `http://localhost:8001/health`
- **Admin:** `admin@willai.pe` / `admin12345`
- **Operador:** `operador@willai.pe` / `operador123`
- **Ciudadano:** `ciudadano@willai.pe` / `ciudadano123`
