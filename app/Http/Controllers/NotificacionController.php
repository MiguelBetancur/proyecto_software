<?php

namespace App\Http\Controllers;

use App\Models\Notificacion;
use Illuminate\Http\Request;

/**
 * SCRUM-30: centro de notificaciones del usuario.
 */
class NotificacionController extends Controller
{
    public function index(Request $request)
    {
        $notificaciones = $request->user()
            ->notificaciones()
            ->orderByDesc('fecha')
            ->orderByDesc('id')
            ->paginate(15);

        return view('notificaciones.index', compact('notificaciones'));
    }

    /** Contador de no leídas; el panel lo consulta cada 5 segundos. */
    public function contador(Request $request)
    {
        // Esta consulta corre en segundo plano: no debe gastar los mensajes y errores
        // que están esperando a la siguiente página.
        $request->session()->reflash();

        return response()->json([
            'no_leidas' => $request->user()->notificacionesNoLeidas()->count(),
        ]);
    }

    public function marcarLeida(Request $request, Notificacion $notificacion)
    {
        abort_unless($notificacion->user_id === $request->user()->id, 403, 'Acceso denegado.');

        $notificacion->update(['leida' => true]);

        return back()->with('exito', 'Notificación marcada como leída.');
    }

    public function marcarTodas(Request $request)
    {
        $request->user()->notificacionesNoLeidas()->update(['leida' => true]);

        return back()->with('exito', 'Todas las notificaciones quedaron como leídas.');
    }
}
