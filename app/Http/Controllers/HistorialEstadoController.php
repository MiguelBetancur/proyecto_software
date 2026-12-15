<?php

namespace App\Http\Controllers;

use App\Models\Mandado;
use App\Services\EstadoMandadoService;
use Illuminate\Http\Request;

/**
 * SCRUM-29: historial de cambios de estado de un mandado (solo lectura).
 * Lo ven el dueño del mandado, el operador y el administrador.
 */
class HistorialEstadoController extends Controller
{
    public function show(Request $request, Mandado $mandado, EstadoMandadoService $estados)
    {
        $usuario = $request->user();

        $puedeVer = $mandado->user_id === $usuario->id
            || $usuario->esOperador()
            || $usuario->esAdministrador();

        abort_unless($puedeVer, 403, 'Acceso denegado.');

        $mandado->load(['tipo', 'user']);

        $cambios = $mandado->historialEstados()->with('usuario')->get();

        // Robot trabajando ahora; si ya terminó, el último que lo atendió.
        $robot = $mandado->robotAsignado()
            ?? $mandado->simulaciones()->latest('id')->first()?->robot;

        $robotActivo = $mandado->simulacionActiva()->exists();

        return view('mandados.historial', compact('mandado', 'cambios', 'robot', 'robotActivo'));
    }
}
