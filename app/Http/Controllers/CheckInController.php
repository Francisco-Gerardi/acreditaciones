<?php

namespace App\Http\Controllers;

use App\Models\Asistente;
use App\Models\Evento;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class CheckInController extends Controller
{
    public function index(Request $request, Evento $evento): View
    {
        $busqueda = trim((string) $request->query('q'));

        $asistentes = $evento->asistentes()
            ->when($busqueda !== '', function ($query) use ($busqueda) {
                $term = '%'.$busqueda.'%';
                $query->where(function ($subquery) use ($term) {
                    $subquery->where('dni', 'like', $term)
                        ->orWhere('apellido', 'like', $term)
                        ->orWhere('nombre', 'like', $term)
                        ->orWhere('email', 'like', $term)
                        ->orWhere('codigo_unico', 'like', $term);
                });
            })
            ->orderBy('acreditado')
            ->orderBy('apellido')
            ->orderBy('nombre')
            ->limit(30)
            ->get();

        return view('check-in.index', compact('evento', 'asistentes', 'busqueda'));
    }

    public function store(Evento $evento, Asistente $asistente): RedirectResponse
    {
        abort_unless($asistente->evento_id === $evento->id, 404);

        if ($asistente->acreditado) {
            return back()->with('warning', 'Este asistente ya estaba acreditado.');
        }

        $asistente->forceFill([
            'acreditado' => true,
            'fecha_acreditacion' => now(),
        ])->save();

        return back()->with('success', 'Asistente acreditado correctamente.');
    }
}
