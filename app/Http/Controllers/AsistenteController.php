<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreAsistenteRequest;
use App\Http\Requests\UpdateAsistenteRequest;
use App\Models\Asistente;
use App\Models\Evento;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class AsistenteController extends Controller
{
    public function index(Request $request, ?Evento $evento = null): View
    {
        $eventos = Evento::orderByDesc('fecha_inicio')->get();
        $eventoFiltro = $evento?->id ?: $request->integer('evento_id');

        $asistentes = Asistente::with('evento')
            ->when($eventoFiltro, fn ($query) => $query->where('evento_id', $eventoFiltro))
            ->when($request->filled('q'), function ($query) use ($request) {
                $term = '%'.$request->string('q')->trim().'%';
                $query->where(function ($subquery) use ($term) {
                    $subquery->where('nombre', 'like', $term)
                        ->orWhere('apellido', 'like', $term)
                        ->orWhere('dni', 'like', $term)
                        ->orWhere('email', 'like', $term);
                });
            })
            ->orderBy('apellido')
            ->orderBy('nombre')
            ->paginate(20)
            ->withQueryString();

        return view('asistentes.index', compact('asistentes', 'eventos', 'evento'));
    }

    public function create(Request $request): View
    {
        $eventos = Evento::orderByDesc('fecha_inicio')->get();
        $asistente = new Asistente([
            'evento_id' => $request->integer('evento_id') ?: null,
            'estado_pago' => 'pendiente',
        ]);

        return view('asistentes.create', compact('asistente', 'eventos'));
    }

    public function store(StoreAsistenteRequest $request): RedirectResponse
    {
        $asistente = Asistente::create($request->validated());

        return redirect()
            ->route('eventos.asistentes.index', $asistente->evento)
            ->with('success', 'Asistente creado correctamente.');
    }

    public function show(Asistente $asistente): View
    {
        $asistente->load('evento');

        return view('asistentes.show', compact('asistente'));
    }

    public function edit(Asistente $asistente): View
    {
        $eventos = Evento::orderByDesc('fecha_inicio')->get();

        return view('asistentes.edit', compact('asistente', 'eventos'));
    }

    public function update(UpdateAsistenteRequest $request, Asistente $asistente): RedirectResponse
    {
        $asistente->update($request->validated());

        return redirect()
            ->route('asistentes.show', $asistente)
            ->with('success', 'Asistente actualizado correctamente.');
    }

    public function destroy(Asistente $asistente): RedirectResponse
    {
        $evento = $asistente->evento;
        $asistente->delete();

        return redirect()
            ->route('eventos.asistentes.index', $evento)
            ->with('success', 'Asistente eliminado correctamente.');
    }
}
