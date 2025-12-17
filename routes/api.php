<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\CrtInstrumentacionDidacticaController;

/*
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
| Todas las rutas aquí definidas usan automáticamente el prefijo /api
| y NO requieren token CSRF.
|--------------------------------------------------------------------------
*/

Route::apiResource(
    'instrumentacion',
    CrtInstrumentacionDidacticaController::class
);
