<?php

namespace App\Http\Controllers;

use App\Models\Alerta;
use App\Models\Comunidad;
use App\Models\Incidente;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class AlertaController extends Controller
{
    public function index(): View
    {
        $alertas = Alerta::with(['comunidad', 'incidente'])->latest('emitida_en')->paginate(10);
        $comunidades = Comunidad::orderBy('nombre')->get();
        $incidentes = Incidente::whereIn('estado', ['activo', 'en_control'])->orderBy('codigo')->get();

        return view('alertas.index', compact('alertas', 'comunidades', 'incidentes'));
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'titulo' => ['required', 'string', 'max:180'],
            'mensaje' => ['required', 'string', 'max:1500'],
            'mensaje_quechua' => ['nullable', 'string', 'max:1500'],
            'nivel' => ['required', 'in:informativa,preventiva,critica'],
            'comunidad_id' => ['nullable', 'exists:comunidades,id'],
            'incidente_id' => ['nullable', 'exists:incidentes,id'],
        ]);

        Alerta::create([
            ...$data,
            'usuario_id' => $request->user()?->id,
            'estado' => 'activa',
            'emitida_en' => now(),
        ]);

        return back()->with('status', 'Alerta temprana emitida.');
    }

    public function resolver(Alerta $alerta): RedirectResponse
    {
        $alerta->update(['estado' => 'resuelta']);

        return back()->with('status', 'Alerta marcada como resuelta.');
    }
}
