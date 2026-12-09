<?php

namespace App\Http\Controllers;

use App\Models\Incidente;
use App\Models\Prediccion;
use App\Services\MlPredictionService;
use App\Services\OpenMeteoService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class PrediccionController extends Controller
{
    public function index(OpenMeteoService $meteoService, MlPredictionService $mlService): View
    {
        $predicciones = Prediccion::with('incidente')->latest()->paginate(8);
        $incidentes = Incidente::orderByDesc('detectado_en')->get();
        $clima = $meteoService->obtenerClimaActual();
        $saludMl = $mlService->verificarSalud();
        $seleccionada = $predicciones->first();

        return view('predicciones.index', compact('predicciones', 'incidentes', 'clima', 'saludMl', 'seleccionada'));
    }

    public function store(Request $request, MlPredictionService $mlService): RedirectResponse
    {
        $data = $request->validate([
            'incidente_id' => ['nullable', 'exists:incidentes,id'],
            'latitud' => ['required', 'numeric', 'between:-18.5,-0.01'],
            'longitud' => ['required', 'numeric', 'between:-81.5,-68.5'],
            'temperatura_c' => ['required', 'numeric', 'between:-10,48'],
            'humedad_pct' => ['required', 'numeric', 'between:5,100'],
            'viento_kmh' => ['required', 'numeric', 'between:0,120'],
            'dir_viento_grados' => ['required', 'numeric', 'between:0,360'],
            'precipitacion_mm' => ['nullable', 'numeric', 'between:0,200'],
        ]);

        $resultado = $mlService->ejecutarPrediccionCompleta([
            'lat' => $data['latitud'],
            'lon' => $data['longitud'],
            'temperatura_c' => $data['temperatura_c'],
            'humedad_pct' => $data['humedad_pct'],
            'viento_kmh' => $data['viento_kmh'],
            'dir_viento_grados' => $data['dir_viento_grados'],
            'precipitacion_mm' => $data['precipitacion_mm'] ?? 0.0,
        ]);

        $prediccion = Prediccion::create([
            'incidente_id' => $data['incidente_id'] ?? null,
            'usuario_id' => $request->user()?->id,
            'latitud' => $data['latitud'],
            'longitud' => $data['longitud'],
            'temperatura_c' => $data['temperatura_c'],
            'humedad_pct' => $data['humedad_pct'],
            'viento_kmh' => $data['viento_kmh'],
            'dir_viento_grados' => $data['dir_viento_grados'],
            ...$resultado,
        ]);

        $motorLabel = $prediccion->fuente_motor === 'python_ml'
            ? 'Microservicio Python (Random Forest + GeoTIFF DEM)'
            : 'Motor Fallback PHP (FWI + Elipse)';

        return redirect()
            ->route('predicciones.index')
            ->with('status', "Predicción #{$prediccion->id} calculada con {$motorLabel}. Riesgo: ".strtoupper($prediccion->nivel_riesgo).'.');
    }
}
