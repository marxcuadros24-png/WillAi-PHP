<?php

namespace App\Services;

use App\Models\DeteccionFirms;
use Carbon\Carbon;
use Illuminate\Support\Facades\Http;
use Throwable;

class NasaFirmsService
{
    private const BBOX_PARINACOCHAS = '-74.30,-15.65,-72.85,-14.50';

    public function sincronizar(int $dias = 2): array
    {
        $mapKey = (string) config('services.nasa_firms.map_key', '');

        if ($mapKey === '') {
            return $this->sincronizarDemo();
        }

        try {
            $url = sprintf(
                '%s/%s/VIIRS_SNPP_NRT/%s/%d',
                rtrim((string) config('services.nasa_firms.base_url'), '/'),
                $mapKey,
                self::BBOX_PARINACOCHAS,
                max(1, min(5, $dias))
            );

            $response = Http::timeout(12)->get($url);

            if (! $response->successful()) {
                return ['ok' => false, 'insertados' => 0, 'fuente' => 'nasa_firms', 'mensaje' => 'NASA FIRMS respondió con HTTP '.$response->status()];
            }

            $lines = preg_split('/\r\n|\r|\n/', trim($response->body())) ?: [];
            if (count($lines) <= 1) {
                return ['ok' => true, 'insertados' => 0, 'fuente' => 'nasa_firms', 'mensaje' => 'Sin focos activos nuevos en Parinacochas.'];
            }

            $headers = str_getcsv(array_shift($lines));
            $insertados = 0;

            foreach ($lines as $line) {
                if (trim($line) === '') {
                    continue;
                }
                $row = array_combine($headers, str_getcsv($line));
                if (! is_array($row) || ! isset($row['latitude'], $row['longitude'])) {
                    continue;
                }

                $acqDate = ($row['acq_date'] ?? now()->format('Y-m-d')).' '.str_pad((string) ($row['acq_time'] ?? '1200'), 4, '0', STR_PAD_LEFT);
                $fecha = Carbon::createFromFormat('Y-m-d Hi', $acqDate, 'UTC')->setTimezone('America/Lima');

                DeteccionFirms::firstOrCreate(
                    [
                        'latitud' => round((float) $row['latitude'], 5),
                        'longitud' => round((float) $row['longitude'], 5),
                        'fecha_adquisicion' => $fecha,
                    ],
                    [
                        'satelite' => (string) ($row['satellite'] ?? 'VIIRS_SNPP'),
                        'frp' => (float) ($row['frp'] ?? 0),
                        'brillo' => (float) ($row['bright_ti4'] ?? 0),
                        'confianza' => (string) ($row['confidence'] ?? 'nominal'),
                        'fuente' => 'nasa_firms',
                    ]
                );
                $insertados++;
            }

            return ['ok' => true, 'insertados' => $insertados, 'fuente' => 'nasa_firms', 'mensaje' => "Sincronización NASA FIRMS completada ({$insertados} registros)."];
        } catch (Throwable $e) {
            return ['ok' => false, 'insertados' => 0, 'fuente' => 'nasa_firms', 'mensaje' => 'Error de conexión con NASA FIRMS: '.$e->getMessage()];
        }
    }

    private function sincronizarDemo(): array
    {
        $deteccion = DeteccionFirms::create([
            'satelite' => 'VIIRS_SNPP',
            'latitud' => round(-15.0250 + (mt_rand(-40, 40) / 1000), 5),
            'longitud' => round(-73.7600 + (mt_rand(-40, 40) / 1000), 5),
            'frp' => round(mt_rand(120, 420) / 10, 2),
            'brillo' => round(mt_rand(3150, 3550) / 10, 2),
            'confianza' => 'high',
            'fecha_adquisicion' => now(),
            'fuente' => 'simulado',
        ]);

        return [
            'ok' => true,
            'insertados' => 1,
            'fuente' => 'simulado',
            'mensaje' => "Modo demo (sin NASA_FIRMS_MAP_KEY): foco registrado #{$deteccion->id}.",
        ];
    }
}
