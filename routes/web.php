<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\CrtInstrumentacionDidacticaController;

// Página principal opcional
Route::get('/', function () {
    return redirect()->route('instrumentacion.index');
});

// Rutas de Instrumentación Didáctica
Route::prefix('instrumentacion')->name('instrumentacion.')->group(function () {

    Route::get('/', [CrtInstrumentacionDidacticaController::class, 'index'])
        ->name('index');

    Route::get('/create', [CrtInstrumentacionDidacticaController::class, 'create'])
        ->name('create');

    Route::post('/', [CrtInstrumentacionDidacticaController::class, 'store'])
        ->name('store');

    Route::get('/{id}', [CrtInstrumentacionDidacticaController::class, 'show'])
        ->name('show');

    Route::get('/{id}/edit', [CrtInstrumentacionDidacticaController::class, 'edit'])
        ->name('edit');

    Route::put('/{id}', [CrtInstrumentacionDidacticaController::class, 'update'])
        ->name('update');

    Route::delete('/{id}', [CrtInstrumentacionDidacticaController::class, 'destroy'])
        ->name('destroy');
});
