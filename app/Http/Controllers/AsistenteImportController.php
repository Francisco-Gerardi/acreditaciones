<?php

namespace App\Http\Controllers;

use App\Imports\AsistentesImport;
use App\Models\Evento;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Maatwebsite\Excel\Facades\Excel;

class AsistenteImportController extends Controller
{
    public function store(Request $request, Evento $evento): RedirectResponse
    {
        $validated = $request->validate([
            'archivo' => ['required', 'file', 'mimes:xlsx,xls,csv,txt', 'max:10240'],
        ]);

        $import = new AsistentesImport($evento);
        Excel::import($import, $validated['archivo']);

        return back()->with('import_summary', $import->summary());
    }
}
