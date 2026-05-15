<?php

namespace App\Http\Controllers;

use App\Exports\AsistentesExport;
use App\Models\Evento;
use Maatwebsite\Excel\Facades\Excel;
use Symfony\Component\HttpFoundation\BinaryFileResponse;

class AsistenteExportController extends Controller
{
    public function __invoke(Evento $evento, string $tipo = 'todos'): BinaryFileResponse
    {
        abort_unless(in_array($tipo, ['todos', 'acreditados', 'no-acreditados'], true), 404);

        $filename = str($evento->nombre)
            ->slug()
            ->append("-asistentes-{$tipo}.xlsx")
            ->toString();

        return Excel::download(new AsistentesExport($evento, $tipo), $filename);
    }
}
