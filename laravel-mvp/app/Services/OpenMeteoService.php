<?php

namespace App\Services;

use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Http;
use Throwable;

class OpenMeteoService
{
    public function obtenerClimaActual(float $lat = -15.0189, float $lon = -73.7806): array
    {
        $cacheKey = sprintf('open_meteo_%s_%s', round($lat, 3), round($lon, 3));

        return Cache::remember($cacheKey, now()->addMinutes(15), function () use ($lat, $lon): array {
            try {
                $response = Http::timeout(6)->get(config('services.open_meteo.url'), [
                    'latitude' => $lat,
                    'longitude' => $lon,
                    'current' => 'temperature_2m,relative_humidity_2m,precipitation,wind_speed_10m,wind_direction_10m',
                    'timezone' => 'America/Lima',
                ]);

                if ($response->successful()) {
                    $current = $response->json('current', []);

                    return [
                        'temperatura_c' => (float) ($current['temperature_2m'] ?? 18.5),
                        'humedad_pct' => (float) ($current['relative_humidity_2m'] ?? 34.0),
                        'viento_kmh' => (float) ($current['wind_speed_10m'] ?? 16.0),
                        'dir_viento_grados' => (float) ($current['wind_direction_10m'] ?? 255.0),
                        'precipitacion_mm' => (float) ($current['precipitation'] ?? 0.0),
                        'fuente' => 'open_meteo',
                        'actualizado_en' => $current['time'] ?? now()->toIso8601String(),
                    ];
                }
            } catch (Throwable) {
                // Fallback seguro cuando no hay conexión externa
            }

            return [
                'temperatura_c' => 19.2,
                'humedad_pct' => 31.0,
                'viento_kmh' => 18.5,
                'dir_viento_grados' => 255.0,
                'precipitacion_mm' => 0.0,
                'fuente' => 'fallback_andino',
                'actualizado_en' => now()->toIso8601String(),
            ];
        });
    }
}
