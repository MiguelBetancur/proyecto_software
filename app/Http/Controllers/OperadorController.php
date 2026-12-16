<?php

namespace App\Http\Controllers;

use App\Models\Mandado;
use App\Models\TipoMandado;
use Illuminate\Http\Request;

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

                return [
                    'id' => $mandado->id,
                    'cliente' => $mandado->user?->name,
                    'tipo' => $mandado->tipo?->nombre,
                    'estado' => $mandado->estado,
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
            ],

            'mandados' => $mandados,
        ]);
    }
}