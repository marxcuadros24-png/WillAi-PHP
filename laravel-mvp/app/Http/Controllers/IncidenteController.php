<?php

namespace App\Http\Controllers;

use App\Http\Requests\IncidenteRequest;
use App\Models\Brigada;
use App\Models\Comunidad;
use App\Models\Incidente;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class IncidenteController extends Controller
{
    public function index(Request $request): View
    {
        $query = Incidente::with(['comunidad', 'brigada'])->latest('detectado_en');

        if ($request->filled('estado')) {
            $query->where('estado', $request->string('estado'));
        }
        if ($request->filled('severidad')) {
            $query->where('severidad', $request->string('severidad'));
        }
        if ($request->filled('buscar')) {
            $term = '%'.$request->string('buscar').'%';
            $query->where(function ($q) use ($term): void {
                $q->where('titulo', 'like', $term)
                    ->orWhere('codigo', 'like', $term)
                    ->orWhere('distrito', 'like', $term);
            });
        }

        $incidentes = $query->paginate(10)->withQueryString();

        return view('incidentes.index', compact('incidentes'));
    }

    public function create(): View
    {
        $comunidades = Comunidad::orderBy('nombre')->get();
        $brigadas = Brigada::orderBy('nombre')->get();

        return view('incidentes.create', compact('comunidades', 'brigadas'));
    }

    public function store(IncidenteRequest $request): RedirectResponse
    {
        $data = $request->validated();
        $data['codigo'] = 'INC-'.now()->format('Y').'-'.str_pad((string) (Incidente::count() + 1), 3, '0', STR_PAD_LEFT);
        $data['usuario_id'] = $request->user()?->id;
        $data['area_afectada_ha'] = $data['area_afectada_ha'] ?? 0;
        $data['detectado_en'] = now();

        $incidente = Incidente::create($data);

        return redirect()
            ->route('incidentes.show', $incidente)
            ->with('status', "Incidente {$incidente->codigo} registrado correctamente.");
    }

    public function show(Incidente $incidente): View
    {
        $incidente->load(['comunidad', 'brigada', 'alertas', 'reportes', 'predicciones']);

        return view('incidentes.show', compact('incidente'));
    }

    public function edit(Incidente $incidente): View
    {
        $comunidades = Comunidad::orderBy('nombre')->get();
        $brigadas = Brigada::orderBy('nombre')->get();

        return view('incidentes.edit', compact('incidente', 'comunidades', 'brigadas'));
    }

    public function update(IncidenteRequest $request, Incidente $incidente): RedirectResponse
    {
        $incidente->update($request->validated());

        return redirect()
            ->route('incidentes.show', $incidente)
            ->with('status', "Incidente {$incidente->codigo} actualizado.");
    }

    public function destroy(Incidente $incidente): RedirectResponse
    {
        $codigo = $incidente->codigo;
        $incidente->delete();

        return redirect()
            ->route('incidentes.index')
            ->with('status', "Incidente {$codigo} eliminado.");
    }
}
