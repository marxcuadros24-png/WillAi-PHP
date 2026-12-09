<?php

namespace App\Http\Controllers;

use App\Models\Incidente;
use App\Models\ReporteCiudadano;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ReporteCiudadanoController extends Controller
{
    public function index(): View
    {
        $reportes = ReporteCiudadano::with('incidente')->latest()->paginate(10);

        return view('reportes.index', compact('reportes'));
    }

    public function create(): View
    {
        return view('reportes.create');
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'nombre_reportante' => ['required', 'string', 'max:120'],
            'telefono' => ['nullable', 'string', 'max:30'],
            'distrito' => ['required', 'string', 'max:100'],
            'descripcion' => ['required', 'string', 'max:1500'],
            'latitud' => ['required', 'numeric', 'between:-18.5,-0.01'],
            'longitud' => ['required', 'numeric', 'between:-81.5,-68.5'],
            'evidencia' => ['nullable', 'image', 'max:5120'],
        ]);

        $path = null;
        if ($request->hasFile('evidencia')) {
            $path = $request->file('evidencia')->store('evidencias', 'public');
        }

        ReporteCiudadano::create([
            'usuario_id' => $request->user()?->id,
            'nombre_reportante' => $data['nombre_reportante'],
            'telefono' => $data['telefono'] ?? null,
            'distrito' => $data['distrito'],
            'descripcion' => $data['descripcion'],
            'latitud' => $data['latitud'],
            'longitud' => $data['longitud'],
            'evidencia_path' => $path,
            'estado' => 'pendiente',
        ]);

        return redirect()
            ->route('reportes.index')
            ->with('status', 'Reporte ciudadano registrado. Será verificado por el COEL.');
    }

    public function cambiarEstado(Request $request, ReporteCiudadano $reporte): RedirectResponse
    {
        $data = $request->validate([
            'estado' => ['required', 'in:pendiente,verificado,descartado'],
            'crear_incidente' => ['nullable', 'boolean'],
        ]);

        $reporte->estado = $data['estado'];

        if ($data['estado'] === 'verificado' && $request->boolean('crear_incidente') && ! $reporte->incidente_id) {
            $incidente = Incidente::create([
                'codigo' => 'INC-'.now()->format('Y').'-'.str_pad((string) (Incidente::count() + 1), 3, '0', STR_PAD_LEFT),
                'titulo' => 'Reporte verificado en '.$reporte->distrito,
                'descripcion' => $reporte->descripcion,
                'distrito' => $reporte->distrito,
                'usuario_id' => $request->user()?->id,
                'latitud' => $reporte->latitud,
                'longitud' => $reporte->longitud,
                'severidad' => 'alto',
                'estado' => 'activo',
                'area_afectada_ha' => 1.0,
                'origen' => 'ciudadano',
                'detectado_en' => now(),
            ]);
            $reporte->incidente_id = $incidente->id;
        }

        $reporte->save();

        return back()->with('status', "Estado del reporte #{$reporte->id} actualizado a {$reporte->estado}.");
    }
}
