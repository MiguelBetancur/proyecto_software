<?php

namespace App\Http\Controllers;

use App\Models\Mandado;
use App\Models\TipoMandado;
use Illuminate\Http\Request;
use App\Services\EstadoMandadoService;
use App\Services\AsignacionRobotService;
use App\Exceptions\TransicionInvalidaException;
use Illuminate\Support\Facades\DB;
use App\Models\Robot;

class OperadorController extends Controller
{
    private const ESTADOS_ACTIVOS = [
        'SOLICITADO',
        'ASIGNADO',
        'EN_CAMINO',
        'EN_EJECUCION',
    ];

    public function index(Request $request)
    {
        return view('operador.solicitudes', [
            'tipos' => TipoMandado::orderBy('nombre')->get(),
            'estados' => [
                ...self::ESTADOS_ACTIVOS,
                'COMPLETADO',
                'CANCELADO',
                'RECHAZADO',
            ],
        ]);
    }

    public function datos(Request $request)
    {
        $request->validate([
            'estado' => 'nullable|in:ACTIVOS,TODOS,SOLICITADO,ASIGNADO,EN_CAMINO,EN_EJECUCION,COMPLETADO,CANCELADO,RECHAZADO',
            'tipo' => 'nullable|integer|exists:tipos_mandado,id',
        ]);

        $consulta = Mandado::with([
            'user',
            'tipo',
            'simulacionActiva.robot',
        ]);

        $estado = $request->input('estado', 'ACTIVOS');

        if ($estado === 'ACTIVOS') {
            $consulta->whereIn('estado', self::ESTADOS_ACTIVOS);
        } elseif ($estado !== 'TODOS') {
            $consulta->where('estado', $estado);
        }

        if ($request->filled('tipo')) {
            $consulta->where(
                'tipo_mandado_id',
                $request->tipo
            );
        }

        $mandados = $consulta
            ->latest('confirmado_en')
            ->get()
           ->map(function ($mandado) {

    $inicio = $mandado->confirmado_en;

    $fin = $mandado->finalizado_en ?? now();

    $duracion = $inicio
        ? max(0, (int) $inicio->diffInSeconds($fin))
        : 0;

    return [
        'duracion' => $duracion,
                    'id' => $mandado->id,
                    'cliente' => $mandado->user?->name,
                    'tipo' => $mandado->tipo?->nombre,
                    'estado' => $mandado->estado,
                    'estado_nombre' => EstadoMandadoService::nombre(
    $mandado->estado
),

'nombres_estados' => EstadoMandadoService::NOMBRES,
                  'transiciones' => array_values(array_diff(
    app(EstadoMandadoService::class)->siguientes($mandado),
    ['CANCELADO']
)),

                    'url_cambiar_estado' => route(
                        'operador.cambiarEstado',
                        $mandado
                    ),
                    'robot' => $mandado->simulacionActiva?->robot?->nombre,
                    'fecha' => $mandado->confirmado_en?->format('d/m/Y H:i'),
                    'historial' => route(
                        'mandados.historial',
                        $mandado
                    ),
                ];
            });

        return response()->json([
            'estadisticas' => [
                'activas' => Mandado::whereIn(
                    'estado',
                    self::ESTADOS_ACTIVOS
                )->count(),

                'asignadas' => Mandado::where(
                    'estado',
                    'ASIGNADO'
                )->count(),

                'en_ejecucion' => Mandado::where(
                    'estado',
                    'EN_EJECUCION'
                )->count(),

                'completadas' => Mandado::where(
                    'estado',
                    'COMPLETADO'
                )->count(),
                'robots_disponibles' => Robot::where(
                    'estado',
                    'DISPONIBLE'
                )->count(),

                'robots_totales' => Robot::count(),
            ],

            'mandados' => $mandados,
            'distribucion' => Mandado::selectRaw(
    'estado, COUNT(*) as total'
)
    ->groupBy('estado')
    ->pluck('total', 'estado'),
            'ultimas_solicitudes' => Mandado::with(['user', 'tipo'])
    ->orderByDesc('id')
    ->limit(20)
    ->get()
    ->map(function ($mandado) {
        return [
            'id' => $mandado->id,
            'cliente' => $mandado->user?->name,
            'tipo' => $mandado->tipo?->nombre,
        ];
    }),
            'robots' => Robot::orderBy('nombre')
    ->get(['id', 'nombre', 'estado', 'bateria']),
        ]);
    }
    public function cambiarEstado(
    Request $request,
    Mandado $mandado,
    EstadoMandadoService $estados,
    AsignacionRobotService $asignacion
) {
    $datos = $request->validate([
'estado' => 'required|string|in:ASIGNADO,EN_CAMINO,EN_EJECUCION,COMPLETADO,RECHAZADO',        'observacion' => 'nullable|string|max:500',
    ]);

    try {

        DB::transaction(function () use (
            $request,
            $mandado,
            $datos,
            $estados,
            $asignacion
        ) {

            $mandado = Mandado::query()
                ->lockForUpdate()
                ->findOrFail($mandado->id);

            $nuevoEstado = $datos['estado'];

            if (!$estados->puedeCambiar($mandado, $nuevoEstado)) {
                throw new TransicionInvalidaException(
                    'La transición seleccionada no está permitida.'
                );
            }

            if ($nuevoEstado === 'ASIGNADO') {

                $robot = $asignacion->asignar($mandado);

                if (!$robot) {
                    throw new TransicionInvalidaException(
                        'No hay robots disponibles.'
                    );
                }

                $mandado->historialEstados()
                    ->where('estado_nuevo', 'ASIGNADO')
                    ->latest('id')
                    ->firstOrFail()
                    ->update([
                        'user_id' => $request->user()->id,
                        'observacion' =>
                            "Robot {$robot->nombre} asignado por el operador. "
                            . ($datos['observacion'] ?? ''),
                    ]);

            } else {

                $estados->cambiarEstado(
                    $mandado,
                    $nuevoEstado,
                    $request->user(),
                    $datos['observacion'] ?? null
                );

            }

        });

        return response()->json([
            'message' => 'Estado actualizado correctamente.',
        ]);

    } catch (TransicionInvalidaException $e) {

        return response()->json([
            'message' => $e->getMessage(),
        ], 422);

    }
}
}