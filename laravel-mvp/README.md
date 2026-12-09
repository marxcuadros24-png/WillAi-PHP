# WillAI — MVP PHP / Laravel + Microservicio ML Python

Versión académica de **WillAI** (Sistema de Alerta Temprana de Incendios Forestales para Parinacochas, Ayacucho) construida en **PHP 8.3 + Laravel 13 + Blade + Leaflet + MySQL (XAMPP)** conectada a un microservicio Python ligero (`../ml-service/server.py`) que ejecuta el modelo Random Forest entrenado (`modelo_ocurrencia_rf.joblib`) y el simulador elíptico sobre GeoTIFF DEM 30m.

## Pasos para ejecutar cuando enciendas MySQL en XAMPP

1. Abre **XAMPP Control Panel** e inicia **MySQL**.
2. Crea la base de datos `willai_laravel` en phpMyAdmin (`http://localhost/phpmyadmin`) o por consola:
   ```sql
   CREATE DATABASE willai_laravel CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
   ```
3. Ejecuta migraciones, datos iniciales y enlace de evidencias:
   ```powershell
   cd b:\ESTOFANY\mvp_produccion\laravel-mvp
   php artisan migrate --seed
   php artisan storage:link
   ```
4. Inicia ambos servicios con 1 clic:
   ```powershell
   cd b:\ESTOFANY\mvp_produccion
   powershell -ExecutionPolicy Bypass -File .\iniciar_laravel_mvp.ps1
   ```

## Accesos Demo
- **Web Laravel:** `http://127.0.0.1:8000`
- **Microservicio ML:** `http://127.0.0.1:8001/health`
- **Administrador:** `admin@willai.pe` / `admin12345`
- **Operador:** `operador@willai.pe` / `operador123`
- **Ciudadano:** `ciudadano@willai.pe` / `ciudadano123`

> Si el microservicio Python está apagado, Laravel activa automáticamente un **fallback matemático en PHP puro** (cálculo FWI + isócronas elípticas GeoJSON) para que la demostración nunca falle.

## Ejecución con Docker (solo Laravel + ML Service)

El archivo `../compose.yaml` empaqueta únicamente `laravel` y `ml-service`, conectándose a tu MySQL de XAMPP en el host mediante `host.docker.internal`:

```powershell
cd b:\ESTOFANY\mvp_produccion
docker compose up -d --build
```

Una vez encendido MySQL en XAMPP y creada la base `willai_laravel`, ejecuta las migraciones dentro del contenedor:

```powershell
docker compose exec laravel php artisan migrate --seed
```

Para detener los contenedores:

```powershell
docker compose down
```
