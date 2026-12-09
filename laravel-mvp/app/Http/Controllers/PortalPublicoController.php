<?php

namespace App\Http\Controllers;

use App\Models\Alerta;
use App\Models\Comunidad;
use App\Models\DeteccionFirms;
use App\Models\Incidente;
use App\Services\MlPredictionService;
use App\Services\OpenMeteoService;
use Illuminate\View\View;

class PortalPublicoController extends Controller
{
    public function index(OpenMeteoService $meteoService, MlPredictionService $mlService): View
    {
        $incidentesActivos = Incidente::with('comunidad')
            ->whereIn('estado', ['activo', 'en_control'])
            ->latest('detectado_en')
            ->get();

        $alertasActivas = Alerta::with(['comunidad', 'incidente'])
            ->where('estado', 'activa')
            ->latest('emitida_en')
            ->limit(6)
            ->get();

        $comunidades = Comunidad::orderBy('nombre')->get();
        $clima = $meteoService->obtenerClimaActual();
        $saludMl = $mlService->verificarSalud();

        $resumen = [
            'incidentes_activos' => $incidentesActivos->count(),
            'area_afectada_ha' => round((float) Incidente::sum('area_afectada_ha'), 1),
            'focos_satelitales' => DeteccionFirms::count(),
            'comunidades_monitoreadas' => $comunidades->count(),
        ];

        return view('portal.landing', compact(
            'incidentesActivos',
            'alertasActivas',
            'comunidades',
            'clima',
            'saludMl',
            'resumen'
        ));
    }
}
