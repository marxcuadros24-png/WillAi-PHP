<?php

namespace App\Http\Controllers;

use App\Models\Brigada;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class BrigadaController extends Controller
{
    public function index(): View
    {
        $brigadas = Brigada::withCount('incidentes')->orderBy('nombre')->get();

        return view('brigadas.index', compact('brigadas'));
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'codigo' => ['required', 'string', 'max:30', 'unique:brigadas,codigo'],
            'nombre' => ['required', 'string', 'max:120'],
            'distrito' => ['required', 'string', 'max:100'],
            'lider' => ['required', 'string', 'max:120'],
            'telefono' => ['nullable', 'string', 'max:30'],
            'integrantes' => ['required', 'integer', 'min:1', 'max:200'],
            'estado' => ['required', 'in:disponible,desplegada,en_ruta,inactiva'],
        ]);

        Brigada::create($data);

        return back()->with('status', "Brigada {$data['codigo']} registrada.");
    }

    public function update(Request $request, Brigada $brigada): RedirectResponse
    {
        $data = $request->validate([
            'estado' => ['required', 'in:disponible,desplegada,en_ruta,inactiva'],
            'integrantes' => ['nullable', 'integer', 'min:1', 'max:200'],
        ]);

        $brigada->update(array_filter($data, fn ($v) => $v !== null));

        return back()->with('status', "Estado de {$brigada->nombre} actualizado.");
    }

    public function destroy(Brigada $brigada): RedirectResponse
    {
        $brigada->delete();

        return back()->with('status', 'Brigada eliminada.');
    }
}
