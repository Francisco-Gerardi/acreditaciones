<?php

namespace App\Http\Controllers;

use App\Models\Asistente;
use App\Models\Evento;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function __invoke(): View
    {
        $totalAsistentes = Asistente::count();
        $totalAcreditados = Asistente::where('acreditado', true)->count();
        $pendientes = max($totalAsistentes - $totalAcreditados, 0);
        $porcentaje = $totalAsistentes > 0 ? round(($totalAcreditados / $totalAsistentes) * 100, 1) : 0;

        $eventos = Evento::withCount([
            'asistentes',
            'asistentes as acreditados_count' => fn ($query) => $query->where('acreditado', true),
        ])->orderByDesc('fecha_inicio')->limit(8)->get();

        $porCategoria = Asistente::selectRaw("COALESCE(categoria, 'Sin categoria') as etiqueta, COUNT(*) as total")
            ->groupBy('etiqueta')
            ->orderByDesc('total')
            ->limit(8)
            ->get();

        $porPago = Asistente::selectRaw('estado_pago as etiqueta, COUNT(*) as total')
            ->groupBy('estado_pago')
            ->orderBy('estado_pago')
            ->get();

        return view('dashboard', compact(
            'totalAsistentes',
            'totalAcreditados',
            'pendientes',
            'porcentaje',
            'eventos',
            'porCategoria',
            'porPago',
        ));
    }
}
