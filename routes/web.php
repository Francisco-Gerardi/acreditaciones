<?php

use App\Http\Controllers\AsistenteController;
use App\Http\Controllers\AsistenteExportController;
use App\Http\Controllers\AsistenteImportController;
use App\Http\Controllers\CheckInController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\EventoController;
use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return redirect()->route('dashboard');
});

Route::get('/dashboard', DashboardController::class)->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::resource('eventos', EventoController::class);
    Route::get('eventos/{evento}/asistentes', [AsistenteController::class, 'index'])->name('eventos.asistentes.index');
    Route::post('eventos/{evento}/importar-asistentes', [AsistenteImportController::class, 'store'])->name('eventos.asistentes.import');
    Route::get('eventos/{evento}/exportar-asistentes/{tipo?}', AsistenteExportController::class)->name('eventos.asistentes.export');
    Route::get('eventos/{evento}/check-in', [CheckInController::class, 'index'])->name('eventos.check-in.index');
    Route::post('eventos/{evento}/check-in/{asistente}', [CheckInController::class, 'store'])->name('eventos.check-in.store');
    Route::resource('asistentes', AsistenteController::class)->except(['index']);

    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__.'/auth.php';
