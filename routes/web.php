<?php

use App\Http\Controllers\Auth\FacebookController;
// usando el controlador de google proporcionado por laravel socialite
use App\Http\Controllers\Auth\GoogleController;
use App\Http\Controllers\LegalController;
use App\Http\Controllers\MascotaController;
use App\Http\Controllers\PerfilComercialController;
use App\Http\Controllers\PerfilController;
use App\Http\Controllers\ReporteController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
})->name('inicio');

// Rutas de autenticación con prevención de caché
Auth::routes();

// despues de el metodo de autenticacion a vista de prueba home
Route::get('/inicio', function () {
    return view('home');
})->middleware('auth')->name('inicio');

// Rutas Públicas de Reportes (visible para todos)
Route::get('/reportes', [ReporteController::class, 'index'])->name('reportes.index');
Route::get('/reportes/{reporte}', [ReporteController::class, 'show'])->name('reportes.show');

// Google Authentication socialite
Route::get('auth/google', [GoogleController::class, 'redirectToGoogle'])->name('google.iniciar-sesion');
Route::get('auth/google/callback', [GoogleController::class, 'handleGoogleCallback']);

// Facebook Authentication
Route::get('auth/facebook', [FacebookController::class, 'redirectToFacebook'])->name('facebook.iniciar-sesion');
Route::get('auth/facebook/callback', [FacebookController::class, 'handleFacebookCallback']);

// Rutas de Perfil (protegidas, con prevención de caché)
Route::middleware(['auth', 'prevent.back'])->group(function () {
    Route::get('/perfil', [PerfilController::class, 'ver'])->name('perfil.ver');
    Route::get('/perfil/editar', [PerfilController::class, 'editar'])->name('perfil.editar');
    Route::put('/perfil', [PerfilController::class, 'actualizar'])->name('perfil.actualizar');
    Route::post('/perfil/suspender', [PerfilController::class, 'suspender'])->name('perfil.suspender');
    Route::delete('/perfil/eliminar', [PerfilController::class, 'eliminarDefinitivamente'])->name('perfil.eliminar');

    // Rutas de Perfil Comercial
    Route::get('/perfil-comercial/actualizar', [PerfilComercialController::class, 'mostrarActualizacion'])->name('perfil-comercial.actualizar');
    Route::post('/perfil-comercial/procesar', [PerfilComercialController::class, 'procesarActualizacion'])->name('perfil-comercial.procesar');

    // Rutas de Mascotas
    Route::resource('mascotas', MascotaController::class);

    // Ruta para reportar mascota como perdida (GET=formulario, POST=procesar)
    Route::get('/mascotas/{mascota}/reportar-perdida', [MascotaController::class, 'formularioReportePerdida'])
        ->name('mascotas.reportar-perdida');
    Route::post('/mascotas/{mascota}/reportar-perdida', [MascotaController::class, 'procesarReportePerdida'])
        ->name('mascotas.procesar-reporte');

    // Ruta para marcar como recuperada
    Route::post('/mascotas/{mascota}/marcar-recuperada', [MascotaController::class, 'marcarRecuperada'])
        ->name('mascotas.marcar-recuperada');
});

// Rutas Legales (públicas)
Route::prefix('legal')->name('legal.')->group(function () {
    Route::get('/terminos-condiciones', [LegalController::class, 'terminos'])->name('terminos');
    Route::get('/privacidad', [LegalController::class, 'privacidad'])->name('privacidad');
    Route::get('/cookies', [LegalController::class, 'cookies'])->name('cookies');
    Route::get('/aviso-legal', [LegalController::class, 'avisoLegal'])->name('aviso-legal');
});
