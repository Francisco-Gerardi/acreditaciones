<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreEventoRequest;
use App\Http\Requests\UpdateEventoRequest;
use App\Models\Evento;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class EventoController extends Controller
{
    public function index(): View
    {
        $eventos = Evento::withCount([
            'asistentes',
            'asistentes as acreditados_count' => fn ($query) => $query->where('acreditado', true),
        ])->latest('fecha_inicio')->paginate(12);

        return view('eventos.index', compact('eventos'));
    }

    public function create(): View
    {
        return view('eventos.create', ['evento' => new Evento(['estado' => 'activo'])]);
    }

    public function store(StoreEventoRequest $request): RedirectResponse
    {
        $evento = Evento::create($request->validated());

        return redirect()
            ->route('eventos.show', $evento)
            ->with('success', 'Evento creado correctamente.');
    }

    public function show(Evento $evento): View
    {
        $evento->loadCount([
            'asistentes',
            'asistentes as acreditados_count' => fn ($query) => $query->where('acreditado', true),
            'asistentes as pendientes_count' => fn ($query) => $query->where('acreditado', false),
        ]);

        $porCategoria = $evento->asistentes()
            ->selectRaw("COALESCE(categoria, 'Sin categoria') as etiqueta, COUNT(*) as total")
            ->groupBy('etiqueta')
            ->orderByDesc('total')
            ->get();

        $porPago = $evento->asistentes()
            ->selectRaw('estado_pago as etiqueta, COUNT(*) as total')
            ->groupBy('estado_pago')
            ->orderBy('estado_pago')
            ->get();

        return view('eventos.show', compact('evento', 'porCategoria', 'porPago'));
    }

    public function edit(Evento $evento): View
    {
        return view('eventos.edit', compact('evento'));
    }

    public function update(UpdateEventoRequest $request, Evento $evento): RedirectResponse
    {
        $evento->update($request->validated());

        return redirect()
            ->route('eventos.show', $evento)
            ->with('success', 'Evento actualizado correctamente.');
    }

    public function destroy(Evento $evento): RedirectResponse
    {
        $evento->delete();

        return redirect()
            ->route('eventos.index')
            ->with('success', 'Evento eliminado correctamente.');
    }
}
