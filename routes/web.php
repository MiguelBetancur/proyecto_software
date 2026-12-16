<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\HistorialEstadoController;
use App\Http\Controllers\MandadoController;
use App\Http\Controllers\NotificacionController;

Route::get('/', function () {
    return view('inicio');
})->name('inicio');

Route::middleware('guest')->group(function () {

    Route::get('/login', [AuthController::class, 'mostrarLogin'])
        ->name('login');

    Route::post('/login', [AuthController::class, 'iniciarSesion'])
        ->middleware('throttle:10,1')
        ->name('login.post');

    Route::get('/registro', [AuthController::class, 'mostrarRegistro'])
        ->name('registro');

    Route::post('/registro', [AuthController::class, 'registrar'])
        ->middleware('throttle:5,1')
        ->name('registro.post');
});

Route::middleware('auth')->group(function () {

    Route::get('/dashboard', [DashboardController::class, 'index'])
        ->name('dashboard');

    // SCRUM-21 a SCRUM-24: solicitar, listar, ver y cancelar mandados
    Route::get('/mandados', [MandadoController::class, 'index'])
        ->name('mandados.index');

    Route::post('/mandados', [MandadoController::class, 'store'])
        ->name('mandados.store');

    Route::get('/mandados/nuevo', [MandadoController::class, 'create'])
        ->name('mandados.create');

    Route::post('/mandados/confirmar', [MandadoController::class, 'confirmar'])
        ->name('mandados.confirmar');

    // Debe ir después de /mandados/nuevo para que "nuevo" no se tome como un id.
    Route::get('/mandados/{mandado}', [MandadoController::class, 'show'])
        ->name('mandados.show');

    Route::post('/mandados/{mandado}/cancelar', [MandadoController::class, 'cancelar'])
        ->name('mandados.cancelar');

    // SCRUM-30: notificaciones
    Route::get('/notificaciones', [NotificacionController::class, 'index'])
        ->name('notificaciones.index');

    Route::get('/notificaciones/contador', [NotificacionController::class, 'contador'])
        ->name('notificaciones.contador');

    Route::post('/notificaciones/leer-todas', [NotificacionController::class, 'marcarTodas'])
        ->name('notificaciones.leerTodas');

    Route::post('/notificaciones/{notificacion}/leida', [NotificacionController::class, 'marcarLeida'])
        ->name('notificaciones.leer');

    // SCRUM-29: historial de estados de un mandado
    Route::get('/mandados/{mandado}/historial', [HistorialEstadoController::class, 'show'])
        ->name('mandados.historial');

    Route::post('/logout', [AuthController::class, 'cerrarSesion'])
        ->name('logout');
});