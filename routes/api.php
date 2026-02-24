<?php

use App\Http\Controllers\Api\AvistamientoApiController;
use App\Http\Controllers\Api\ReporteApiController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
|
| Rutas de API para la aplicación móvil de Patitas Perdidas.
| Estas rutas están prefijadas automáticamente con /api
|
*/

// API de Reportes de Mascotas Perdidas
Route::prefix('reportes')->group(function () {
    // Listar reportes activos con filtros (búsqueda, ubicación, tipo)
    Route::get('/', [ReporteApiController::class, 'index']);

    // Detalle completo de un reporte específico
    Route::get('/{id}', [ReporteApiController::class, 'show']);
});

// API de Avistamientos
Route::prefix('avistamientos')->group(function () {
    // Registrar un nuevo avistamiento de mascota perdida
    Route::post('/', [AvistamientoApiController::class, 'store']);

    // Listar avistamientos de un reporte específico
    Route::get('/reporte/{reporteId}', [AvistamientoApiController::class, 'byReporte']);
});
