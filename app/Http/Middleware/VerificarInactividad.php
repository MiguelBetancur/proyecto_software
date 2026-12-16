<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

class VerificarInactividad
{
    public function handle(
        Request $request,
        Closure $next
    ): Response {

        if (Auth::check()) {

            $ahora = now()->timestamp;

            $ultimaActividad = $request->session()
                ->get('ultima_actividad', $ahora);

            $limite = (int) config('session.lifetime') * 60;

            if (($ahora - $ultimaActividad) >= $limite) {

                Auth::logout();

                $request->session()->invalidate();
                $request->session()->regenerateToken();

                if ($request->expectsJson()) {
                    return response()->json([
                        'message' => 'Sesión expirada.'
                    ], 401);
                }

                return redirect()->route('login')
                    ->with('error', 'Sesión cerrada por inactividad.');
            }

            if (!$request->routeIs(
                'notificaciones.contador',
                'operador.datos'
            )) {

                $request->session()->put(
                    'ultima_actividad',
                    $ahora
                );
            }
        }

        return $next($request);
    }
}