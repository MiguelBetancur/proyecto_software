<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;

use App\Http\Controllers\DashboardController;
Route::get('/', function () {
    return view('inicio');
})->name('inicio');

Route::middleware('guest')->group(function () {

    Route::get('/login', [
        AuthController::class,
        'mostrarLogin'
    ])->name('login');

    Route::post('/login', [
        AuthController::class,
        'iniciarSesion'
    ])->middleware('throttle:10,1')->name('login.post');

    Route::get('/registro', [
        AuthController::class,
        'mostrarRegistro'
    ])->name('registro');

    Route::post('/registro', [
        AuthController::class,
        'registrar'
    ])->middleware('throttle:5,1')->name('registro.post');

});

Route::middleware('auth')->group(function () {

    Route::get('/dashboard', function () {
        return view('dashboard');
    })->name('dashboard');

    Route::post('/logout', [
        AuthController::class,
        'cerrarSesion'
    ])->name('logout');

});