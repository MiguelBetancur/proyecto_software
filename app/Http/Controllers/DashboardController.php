<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index(Request $request)
    {
        $usuario = $request->user();

        abort_unless($usuario->activo, 403);

        if (
            $usuario->esOperador() &&
            \Illuminate\Support\Facades\Route::has('operador.solicitudes')
        ) {
            return redirect()->route('operador.solicitudes');
        }

        if ($usuario->rol !== 'CLIENTE') {
            return view('dashboard-rol', compact('usuario'));
        }

        $totalMandados = $usuario->mandados()->count();

        $mandadosEnProceso = $usuario->mandados()
            ->whereIn('estado', [
                'SOLICITADO',
                'ASIGNADO',
                'EN_CAMINO',
                'EN_EJECUCION'
            ])->count();

        $mandadosCompletados = $usuario->mandados()
            ->where('estado', 'COMPLETADO')
            ->count();

        $mandadosCancelados = $usuario->mandados()
            ->where('estado', 'CANCELADO')
            ->count();

        $notificacionesPendientes = $usuario
            ->notificacionesNoLeidas()
            ->count();

        $ultimosMandados = $usuario->mandados()
            ->with(['tipo', 'origen', 'destino'])
            ->latest()
            ->limit(5)
            ->get();

        return view('dashboard', compact(
            'usuario',
            'totalMandados',
            'mandadosEnProceso',
            'mandadosCompletados',
            'mandadosCancelados',
            'notificacionesPendientes',
            'ultimosMandados'
        ));
    }
}