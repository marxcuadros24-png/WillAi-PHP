<?php

namespace App\Services;

use Illuminate\Support\Facades\Http;
use Throwable;

class MlPredictionService
{
    public function verificarSalud(): array
    {
        try {
            $response = Http::timeout(3)->get(config('services.ml_service.url').'/health');
            if ($response->successful()) {
                return ['online' => true, 'data' => $response->json()];
            }
        } catch (Throwable) {
            // Servicio ML offline
        }

        return ['online' => false, 'data' => null];
    }

    public function ejecutarPrediccionCompleta(array $params): array
    {
        $lat = (float) ($params['lat'] ?? -15.0189);
        $lon = (float) ($params['lon'] ?? -73.7806);
        $temp = (float) ($params['temperatura_c'] ?? 19.5);
        $humedad = (float) ($params['humedad_pct'] ?? 32.0);
        $viento = (float) ($params['viento_kmh'] ?? 18.0);
        $dirViento = (float) ($params['dir_viento_grados'] ?? 255.0);
        $lluvia = (float) ($params['precipitacion_mm'] ?? 0.0);

        $baseUrl = (string) config('services.ml_service.url');
        $timeout = (int) config('services.ml_service.timeout', 15);

        try {
            $respOcurrencia = Http::timeout($timeout)->post($baseUrl.'/predict/ocurrencia', [
                'lat' => $lat,
                'lon' => $lon,
                'temp_max' => $temp,
                'humidity_mean' => $humedad,
                'wind_max' => $viento,
                'rain_sum' => $lluvia,
                'rain_prev_3d' => 0.0,
                'mes' => now()->month,
            ]);

            if ($respOcurrencia->successful()) {
                $ocurrencia = $respOcurrencia->json();

                $respSim = Http::timeout($timeout)->post($baseUrl.'/predict/simulacion', [
                    'lat' => $lat,
                    'lon' => $lon,
                    'viento_kmh' => $viento,
                    'dir_viento_grados' => $dirViento,
                    'ffmc' => (float) ($ocurrencia['ffmc'] ?? 86.0),
                    'horizontes' => [1, 3, 6],
                ]);

                $simulacion = $respSim->successful() ? $respSim->json() : $this->generarElipsesFallback($lat, $lon, $viento, $dirViento);

                return [
                    'probabilidad_ocurrencia' => (float) ($ocurrencia['probabilidad_ocurrencia'] ?? 0.5),
                    'nivel_riesgo' => (string) ($ocurrencia['nivel_riesgo'] ?? 'alto'),
                    'fwi' => (float) ($ocurrencia['fwi'] ?? 18.0),
                    'ffmc' => (float) ($ocurrencia['ffmc'] ?? 86.0),
                    'isi' => (float) ($ocurrencia['isi'] ?? 6.5),
                    'area_estimada_ha' => (float) ($simulacion['area_estimada_ha'] ?? 0.0),
                    'geojson_propagacion' => $simulacion['geojson'] ?? null,
                    'fuente_motor' => (string) ($ocurrencia['fuente_motor'] ?? 'python_ml'),
                    'metadatos' => [
                        'elevacion_m' => $ocurrencia['elevacion_m'] ?? null,
                        'pendiente_deg' => $ocurrencia['pendiente_deg'] ?? null,
                        'modelo' => $ocurrencia['modelo_archivo'] ?? 'modelo_ocurrencia_rf.joblib',
                        'simulacion' => $simulacion['metadatos'] ?? [],
                    ],
                ];
            }
        } catch (Throwable) {
            // Fallback matemático en PHP puro si el microservicio Python no está activo
        }

        return $this->fallbackPhp($lat, $lon, $temp, $humedad, $viento, $dirViento, $lluvia);
    }

    private function fallbackPhp(float $lat, float $lon, float $temp, float $humedad, float $viento, float $dirViento, float $lluvia): array
    {
        $ffmc = max(40.0, min(98.0, 88.0 + ($temp - 18.0) * 0.45 - ($humedad - 30.0) * 0.35 - $lluvia * 4.0));
        $isi = max(0.5, round(0.208 * exp(0.05039 * $viento) * (($ffmc / 100.0) ** 3) * 18.0, 2));
        $fwi = round(max(1.0, min(60.0, $isi * 2.15)), 2);
        $prob = round(max(0.05, min(0.95, ($fwi / 38.0) * (1.0 - $lluvia * 0.08))), 4);

        $nivel = match (true) {
            $prob >= 0.70 => 'critico',
            $prob >= 0.45 => 'alto',
            $prob >= 0.20 => 'moderado',
            default => 'bajo',
        };

        $sim = $this->generarElipsesFallback($lat, $lon, $viento, $dirViento);

        return [
            'probabilidad_ocurrencia' => $prob,
            'nivel_riesgo' => $nivel,
            'fwi' => $fwi,
            'ffmc' => round($ffmc, 2),
            'isi' => $isi,
            'area_estimada_ha' => $sim['area_estimada_ha'],
            'geojson_propagacion' => $sim['geojson'],
            'fuente_motor' => 'fallback_php',
            'metadatos' => [
                'nota' => 'Microservicio Python offline; cálculo ejecutado con modelo FWI + elipse en PHP.',
            ],
        ];
    }

    private function generarElipsesFallback(float $lat, float $lon, float $vientoKmh, float $dirVientoGrados): array
    {
        $dirRad = deg2rad(fmod($dirVientoGrados + 180.0, 360.0));
        $features = [];
        $areaMax = 0.0;

        foreach ([1, 3, 6] as $hora) {
            $aKm = (0.28 + $vientoKmh * 0.018) * $hora;
            $bKm = $aKm * 0.58;
            $areaHa = round(M_PI * $aKm * $bKm * 100.0, 2);
            $areaMax = max($areaMax, $areaHa);

            $ring = [];
            for ($i = 0; $i <= 36; $i++) {
                $theta = ($i / 36) * 2 * M_PI;
                $xLocal = $aKm * cos($theta) + ($aKm * 0.35);
                $yLocal = $bKm * sin($theta);

                $eastKm = $xLocal * sin($dirRad) + $yLocal * cos($dirRad);
                $northKm = $xLocal * cos($dirRad) - $yLocal * sin($dirRad);

                $pLat = $lat + ($northKm / 111.32);
                $pLon = $lon + ($eastKm / (111.32 * cos(deg2rad($lat))));
                $ring[] = [round($pLon, 6), round($pLat, 6)];
            }

            $features[] = [
                'type' => 'Feature',
                'properties' => ['hora' => $hora, 'area_ha' => $areaHa],
                'geometry' => [
                    'type' => 'Polygon',
                    'coordinates' => [$ring],
                ],
            ];
        }

        return [
            'area_estimada_ha' => $areaMax,
            'geojson' => ['type' => 'FeatureCollection', 'features' => $features],
            'metadatos' => ['horizontes' => [1, 3, 6]],
        ];
    }
}
