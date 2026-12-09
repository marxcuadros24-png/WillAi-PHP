"""
Microservicio HTTP ligero de Machine Learning y Simulación GIS para WillAI (Laravel MVP).
Expone en puerto 8001:
  - GET  /health
  - POST /predict/ocurrencia  (Random Forest calibrado .joblib + FWI Altoandino)
  - POST /predict/simulacion  (Simulador Elíptico Andino sobre GeoTIFF DEM + Combustible)

Sin dependencias web adicionales (usa http.server de la biblioteca estándar de Python
y el mismo .venv científico del proyecto original).
"""
from __future__ import annotations

import heapq
import json
import math
import os
import sys
from datetime import datetime
from http.server import BaseHTTPRequestHandler, ThreadingHTTPServer
from pathlib import Path

SERVICE_DIR = Path(__file__).resolve().parent
ROOT_DIR = SERVICE_DIR.parent
BACKEND_DIR = ROOT_DIR / "backend"

MODELO_PATH = (
    SERVICE_DIR / "artefactos" / "modelo_ocurrencia_rf.joblib"
    if (SERVICE_DIR / "artefactos" / "modelo_ocurrencia_rf.joblib").exists()
    else BACKEND_DIR / "apps" / "predicciones" / "artefactos" / "modelo_ocurrencia_rf.joblib"
)
DEM_PATH = (
    SERVICE_DIR / "data" / "coracora_dem_utm18s.tif"
    if (SERVICE_DIR / "data" / "coracora_dem_utm18s.tif").exists()
    else BACKEND_DIR / "data" / "coracora_dem_utm18s.tif"
)
COMBUSTIBLE_PATH = (
    SERVICE_DIR / "data" / "coracora_combustible_utm18s.tif"
    if (SERVICE_DIR / "data" / "coracora_combustible_utm18s.tif").exists()
    else BACKEND_DIR / "data" / "coracora_combustible_utm18s.tif"
)

if (SERVICE_DIR / "fwi.py").exists():
    from fwi import calcular_sistema_fwi_completo  # noqa: E402
else:
    if str(BACKEND_DIR) not in sys.path:
        sys.path.insert(0, str(BACKEND_DIR))
    from apps.predicciones.fwi import calcular_sistema_fwi_completo  # noqa: E402

try:
    import joblib
    import numpy as np
except ImportError as exc:
    raise SystemExit(f"Faltan dependencias científicas (numpy/joblib): {exc}")

try:
    import rasterio
    import rasterio.features
    import rasterio.windows
    from affine import Affine
    from rasterio.warp import transform
    import shapely
    from shapely.geometry import Polygon as SPolygon, mapping, shape
    from shapely.ops import unary_union

    GIS_DISPONIBLE = True
except ImportError:
    GIS_DISPONIBLE = False

CORACORA_LAT = -15.0189
CORACORA_LON = -73.7806
MODELO_RF = joblib.load(MODELO_PATH) if MODELO_PATH.exists() else None


def estimar_elevacion_y_pendiente(lat: float, lon: float) -> tuple[float, float]:
    delta_lat = (lat - CORACORA_LAT) * 111.0
    delta_lon = (lon - CORACORA_LON) * 105.0
    elev_base = 3188.0 + (delta_lat * 28.0) - (delta_lon * 18.0) + (abs(delta_lat) * abs(delta_lon) * 0.8)
    elev = max(2200.0, min(4800.0, elev_base))
    pendiente = max(2.0, min(45.0, abs(delta_lat * 1.8) + abs(delta_lon * 1.4) + 6.0))
    return round(elev, 1), round(pendiente, 1)


def clasificar_riesgo(prob: float) -> str:
    if prob >= 0.70:
        return "critico"
    if prob >= 0.45:
        return "alto"
    if prob >= 0.20:
        return "moderado"
    return "bajo"


def predecir_ocurrencia(payload: dict) -> dict:
    lat = float(payload.get("lat", CORACORA_LAT))
    lon = float(payload.get("lon", CORACORA_LON))
    temp_max = float(payload.get("temp_max", 19.5))
    humidity_mean = float(payload.get("humidity_mean", 32.0))
    wind_max = float(payload.get("wind_max", 18.0))
    rain_sum = float(payload.get("rain_sum", 0.0))
    rain_prev_3d = float(payload.get("rain_prev_3d", 0.0))
    mes = int(payload.get("mes", datetime.now().month))
    distancia_comunidad_km = float(payload.get("distancia_comunidad_km", 2.5))

    fwi_data = calcular_sistema_fwi_completo(
        temp=temp_max,
        rh=humidity_mean,
        wind=wind_max,
        rain=rain_sum,
        month=mes,
        lat=lat,
    )
    elevacion_m, pendiente_deg = estimar_elevacion_y_pendiente(lat, lon)

    features = np.array([[
        temp_max,
        humidity_mean,
        wind_max,
        rain_sum,
        rain_prev_3d,
        float(fwi_data["fwi"]),
        float(fwi_data["isi"]),
        elevacion_m,
        pendiente_deg,
        distancia_comunidad_km,
        mes,
    ]], dtype=float)

    if MODELO_RF is not None:
        prob = float(MODELO_RF.predict_proba(features)[0][1])
        motor = "python_ml"
    else:
        prob = min(0.98, max(0.02, float(fwi_data["fwi"]) / 45.0))
        motor = "python_fwi"

    return {
        "lat": lat,
        "lon": lon,
        "probabilidad_ocurrencia": round(prob, 4),
        "nivel_riesgo": clasificar_riesgo(prob),
        "fwi": round(float(fwi_data["fwi"]), 2),
        "ffmc": round(float(fwi_data["ffmc"]), 2),
        "isi": round(float(fwi_data["isi"]), 2),
        "elevacion_m": elevacion_m,
        "pendiente_deg": pendiente_deg,
        "fuente_motor": motor,
        "modelo_archivo": MODELO_PATH.name if MODELO_RF is not None else None,
    }


def _cargar_ventana_raster(path: Path, x_min: float, y_max: float, grid_size: int, res_m: float, default_val: float) -> np.ndarray:
    grid = np.full((grid_size, grid_size), default_val, dtype=np.float32)
    if not GIS_DISPONIBLE or not path.exists():
        return grid
    try:
        with rasterio.open(path) as src:
            x_max = x_min + grid_size * res_m
            y_min = y_max - grid_size * res_m
            win = rasterio.windows.from_bounds(x_min, y_min, x_max, y_max, src.transform)
            data = src.read(
                1,
                window=win,
                out_shape=(grid_size, grid_size),
                boundless=True,
                fill_value=default_val,
            )
            data = np.where(np.isfinite(data) & (data > -1000), data, default_val)
            return data.astype(np.float32)
    except Exception:
        return grid


def simular_propagacion(payload: dict) -> dict:
    lat = float(payload.get("lat", CORACORA_LAT))
    lon = float(payload.get("lon", CORACORA_LON))
    viento_kmh = max(0.0, float(payload.get("viento_kmh", 18.0)))
    dir_viento = float(payload.get("dir_viento_grados", 250.0)) % 360.0
    ffmc = max(10.0, min(101.0, float(payload.get("ffmc", 86.0))))
    horizontes = sorted(int(h) for h in payload.get("horizontes", [1, 3, 6]))

    if not GIS_DISPONIBLE:
        raise RuntimeError("Librerías GIS (rasterio/shapely) no disponibles en este entorno Python.")

    grid_size = 140
    res_m = 30.0
    xs, ys = transform("EPSG:4326", "EPSG:32718", [lon], [lat])
    x0, y0 = xs[0], ys[0]
    r0 = grid_size // 2
    c0 = grid_size // 2
    x_min = x0 - c0 * res_m
    y_max = y0 + r0 * res_m
    affine_tf = Affine.translation(x_min, y_max) * Affine.scale(res_m, -res_m)

    dem = _cargar_ventana_raster(DEM_PATH, x_min, y_max, grid_size, res_m, 3300.0)
    combustible = _cargar_ventana_raster(COMBUSTIBLE_PATH, x_min, y_max, grid_size, res_m, 0.65)
    combustible = np.clip(combustible, 0.05, 1.5)
    combustible[r0, c0] = max(float(combustible[r0, c0]), 0.65)

    # Dirección hacia donde empuja el viento (grados desde el Norte)
    dir_propagacion_rad = math.radians((dir_viento + 180.0) % 360.0)
    wx = math.sin(dir_propagacion_rad)
    wy = math.cos(dir_propagacion_rad)

    factor_ffmc = max(0.25, (ffmc - 50.0) / 40.0)
    base_ros = 2.8 * factor_ffmc
    max_min = max(horizontes) * 60.0

    tiempo = np.full((grid_size, grid_size), np.inf, dtype=np.float32)
    tiempo[r0, c0] = 0.0
    pq: list[tuple[float, int, int]] = [(0.0, r0, c0)]

    vecinos = [
        (-1, 0, res_m, 0.0, 1.0),
        (1, 0, res_m, 0.0, -1.0),
        (0, 1, res_m, 1.0, 0.0),
        (0, -1, res_m, -1.0, 0.0),
        (-1, 1, res_m * math.sqrt(2), 0.7071, 0.7071),
        (-1, -1, res_m * math.sqrt(2), -0.7071, 0.7071),
        (1, 1, res_m * math.sqrt(2), 0.7071, -0.7071),
        (1, -1, res_m * math.sqrt(2), -0.7071, -0.7071),
    ]

    while pq:
        t_act, r, c = heapq.heappop(pq)
        if t_act > tiempo[r, c] or t_act > max_min:
            continue
        elev_act = float(dem[r, c])
        for dr, dc, dist_m, ux, uy in vecinos:
            nr, nc = r + dr, c + dc
            if not (0 <= nr < grid_size and 0 <= nc < grid_size):
                continue
            pendiente_rad = math.atan2(float(dem[nr, nc]) - elev_act, dist_m)
            factor_pendiente = math.exp(2.2 * max(-0.35, min(0.65, math.tan(pendiente_rad))))
            cos_viento = ux * wx + uy * wy
            factor_viento = 1.0 + 0.055 * viento_kmh * max(-0.4, cos_viento)
            ros_m_min = max(0.2, base_ros * float(combustible[nr, nc]) * factor_pendiente * factor_viento)
            t_nuevo = t_act + (dist_m / ros_m_min)
            if t_nuevo < tiempo[nr, nc] and t_nuevo <= max_min:
                tiempo[nr, nc] = t_nuevo
                heapq.heappush(pq, (t_nuevo, nr, nc))

    def to_wgs84_coords(coords):
        lons, lats = transform("EPSG:32718", "EPSG:4326", coords[:, 0], coords[:, 1])
        return np.column_stack([lons, lats])

    features = []
    area_max_ha = 0.0
    for h in horizontes:
        mask = (tiempo <= h * 60.0).astype(np.uint8)
        polys = [shape(g) for g, _ in rasterio.features.shapes(mask, mask=(mask == 1), transform=affine_tf)]
        if polys:
            union_poly = unary_union(polys)
            if not union_poly.is_valid:
                union_poly = union_poly.buffer(0)
        else:
            union_poly = SPolygon([(x0 - 20, y0 - 20), (x0 + 20, y0 - 20), (x0 + 20, y0 + 20), (x0 - 20, y0 + 20)])

        area_ha = round(float(union_poly.area) / 10000.0, 2)
        area_max_ha = max(area_max_ha, area_ha)
        geom_wgs = shapely.transform(union_poly, to_wgs84_coords)
        features.append({
            "type": "Feature",
            "properties": {"hora": h, "area_ha": area_ha},
            "geometry": mapping(geom_wgs),
        })

    return {
        "area_estimada_ha": area_max_ha,
        "geojson": {"type": "FeatureCollection", "features": features},
        "fuente_motor": "python_ml",
        "metadatos": {
            "dem_usado": DEM_PATH.exists(),
            "combustible_usado": COMBUSTIBLE_PATH.exists(),
            "resolucion_m": res_m,
            "horizontes": horizontes,
        },
    }


class MlRequestHandler(BaseHTTPRequestHandler):
    def _send_json(self, status: int, data: dict) -> None:
        body = json.dumps(data).encode("utf-8")
        self.send_response(status)
        self.send_header("Content-Type", "application/json; charset=utf-8")
        self.send_header("Content-Length", str(len(body)))
        self.end_headers()
        self.wfile.write(body)

    def do_GET(self) -> None:  # noqa: N802
        if self.path == "/health":
            self._send_json(200, {
                "status": "ok",
                "service": "willai-ml-service",
                "model_loaded": MODELO_RF is not None,
                "gis_available": GIS_DISPONIBLE,
                "dem_available": DEM_PATH.exists(),
            })
            return
        self._send_json(404, {"error": "Endpoint no encontrado"})

    def do_POST(self) -> None:  # noqa: N802
        length = int(self.headers.get("Content-Length", "0"))
        raw = self.rfile.read(length) if length > 0 else b"{}"
        try:
            payload = json.loads(raw.decode("utf-8"))
        except json.JSONDecodeError:
            self._send_json(400, {"error": "JSON inválido"})
            return

        try:
            if self.path == "/predict/ocurrencia":
                self._send_json(200, predecir_ocurrencia(payload))
            elif self.path == "/predict/simulacion":
                self._send_json(200, simular_propagacion(payload))
            else:
                self._send_json(404, {"error": "Endpoint no encontrado"})
        except Exception as exc:
            self._send_json(500, {"error": str(exc)})


if __name__ == "__main__":
    host = os.environ.get("ML_SERVICE_HOST", "0.0.0.0")
    port = int(os.environ.get("ML_SERVICE_PORT", "8001"))
    server = ThreadingHTTPServer((host, port), MlRequestHandler)
    print(f"[WillAI ML Service] Escuchando en http://{host}:{port} (RF cargado: {MODELO_RF is not None}, GIS: {GIS_DISPONIBLE})", flush=True)
    server.serve_forever()
