<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\HistorialEstadoController;
use App\Http\Controllers\MandadoController;
use App\Http\Controllers\NotificacionController;
use App\Http\Controllers\OperadorController;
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

Route::middleware(['auth', 'inactividad'])->group(function () {

    Route::get('/dashboard', [DashboardController::class, 'index'])
        ->name('dashboard');

    // RUTAS EXCLUSIVAS DEL CLIENTE

    Route::middleware('rol:CLIENTE')->group(function () {

        Route::get('/mandados', [MandadoController::class, 'index'])
            ->name('mandados.index');

        Route::post('/mandados', [MandadoController::class, 'store'])
            ->name('mandados.store');

        Route::get('/mandados/nuevo', [MandadoController::class, 'create'])
            ->name('mandados.create');

        Route::post('/mandados/confirmar', [MandadoController::class, 'confirmar'])
            ->name('mandados.confirmar');

        Route::get('/mandados/{mandado}', [MandadoController::class, 'show'])
            ->name('mandados.show');

        Route::post('/mandados/{mandado}/cancelar', [MandadoController::class, 'cancelar'])
            ->name('mandados.cancelar');
    });

    // SCRUM-35: PANEL DEL OPERADOR

    Route::prefix('operador')
        ->name('operador.')
        ->middleware('rol:OPERADOR,ADMINISTRADOR')
        ->group(function () {

            Route::get('/solicitudes', [
                OperadorController::class,
                'index'
            ])->name('solicitudes');

            Route::get('/solicitudes/datos', [
                OperadorController::class,
                'datos'
            ])->name('datos');
            Route::post('/solicitudes/{mandado}/estado', [
                OperadorController::class,
                'cambiarEstado'
            ])->name('cambiarEstado');

        });

    // SCRUM-30: NOTIFICACIONES

    Route::get('/notificaciones', [NotificacionController::class, 'index'])
        ->name('notificaciones.index');

    Route::get('/notificaciones/contador', [NotificacionController::class, 'contador'])
        ->name('notificaciones.contador');

    Route::post('/notificaciones/leer-todas', [NotificacionController::class, 'marcarTodas'])
        ->name('notificaciones.leerTodas');

    Route::post('/notificaciones/{notificacion}/leida', [NotificacionController::class, 'marcarLeida'])
        ->name('notificaciones.leer');

    // SCRUM-29: HISTORIAL DE ESTADOS

    Route::get('/mandados/{mandado}/historial', [HistorialEstadoController::class, 'show'])
        ->middleware('rol:CLIENTE,OPERADOR,ADMINISTRADOR')
        ->name('mandados.historial');

    Route::post('/logout', [AuthController::class, 'cerrarSesion'])
        ->name('logout');
}); 