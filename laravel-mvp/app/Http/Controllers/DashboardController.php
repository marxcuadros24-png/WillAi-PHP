<?php

namespace App\Http\Controllers;

use App\Models\Alerta;
use App\Models\Brigada;
use App\Models\Comunidad;
use App\Models\DeteccionFirms;
use App\Models\Incidente;
use App\Models\Prediccion;
use App\Models\ReporteCiudadano;
use App\Services\MlPredictionService;
use App\Services\NasaFirmsService;
use App\Services\OpenMeteoService;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function index(OpenMeteoService $meteoService, MlPredictionService $mlService): View
    {
        $incidentes = Incidente::with(['comunidad', 'brigada'])
            ->latest('detectado_en')
            ->get();

        $comunidades = Comunidad::orderBy('nombre')->get();
        $brigadas = Brigada::orderBy('nombre')->get();
        $detecciones = DeteccionFirms::latest('fecha_adquisicion')->limit(30)->get();
        $alertasActivas = Alerta::with(['comunidad', 'incidente'])
            ->where('estado', 'activa')
            ->latest('emitida_en')
            ->limit(5)
            ->get();

        $ultimaPrediccion = Prediccion::latest()->first();
        $clima = $meteoService->obtenerClimaActual();
        $saludMl = $mlService->verificarSalud();

        $kpis = [
            'incidentes_activos' => $incidentes->whereIn('estado', ['activo', 'en_control'])->count(),
            'area_afectada_ha' => round((float) $incidentes->sum('area_afectada_ha'), 2),
            'brigadas_activas' => $brigadas->whereIn('estado', ['disponible', 'desplegada', 'en_ruta'])->count(),
            'alertas_activas' => $alertasActivas->count(),
            'reportes_pendientes' => ReporteCiudadano::where('estado', 'pendiente')->count(),
            'focos_firms' => $detecciones->count(),
        ];

        return view('dashboard', compact(
            'kpis',
            'incidentes',
            'comunidades',
            'brigadas',
            'detecciones',
            'alertasActivas',
            'ultimaPrediccion',
            'clima',
            'saludMl'
        ));
    }

    public function syncFirms(NasaFirmsService $firmsService): RedirectResponse
    {
        $res = $firmsService->sincronizar();

        return back()->with($res['ok'] ? 'status' : 'error', $res['mensaje']);
    }
}
