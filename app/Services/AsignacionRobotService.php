<?php

namespace App\Services;

use App\Models\Mandado;
use App\Models\Robot;
use App\Models\Simulacion;
use Illuminate\Support\Facades\DB;

/**
 * SCRUM-26: asigna automáticamente un robot disponible a un mandado.
 *
 * Uso (justo después de crear el mandado):
 *   $robot = app(AsignacionRobotService::class)->asignar($mandado);
 *   if (!$robot) { // no hay robots: el mandado queda SOLICITADO en espera }
 */
class AsignacionRobotService
{
    public const MENSAJE_ESPERA = 'En este momento no hay robots disponibles. '
        . 'Tu solicitud quedó en espera y se asignará automáticamente cuando se libere uno.';

    public function __construct(private EstadoMandadoService $estados)
    {
    }

    /**
     * Intenta asignar un robot. Devuelve el robot asignado o null si no hay disponibles.
     */
    public function asignar(Mandado $mandado): ?Robot
    {
        if ($mandado->estado === null) {
            $mandado->refresh();
        }

        if ($mandado->estado !== 'SOLICITADO') {
            return null;
        }

        return DB::transaction(function () use ($mandado) {
            $robots = Robot::where('estado', 'DISPONIBLE')
                ->orderByDesc('bateria')
                ->orderBy('id')
                ->get();

            foreach ($robots as $robot) {
                // reservar() solo funciona si sigue DISPONIBLE (evita asignar el mismo robot dos veces)
                if (!$robot->reservar()) {
                    continue;
                }

                Simulacion::create([
                    'robot_id'   => $robot->id,
                    'mandado_id' => $mandado->id,
                    'progreso'   => 0,
                    'inicio'     => now(),
                ]);

                $this->estados->cambiarEstado(
                    $mandado,
                    'ASIGNADO',
                    null,
                    "Robot {$robot->nombre} asignado automáticamente"
                );

                return $robot;
            }

            return null;
        });
    }

    /**
     * Cierra la simulación activa del mandado y deja libre su robot.
     * Luego intenta atender la solicitud en espera más antigua.
     */
    public function liberar(Mandado $mandado): void
    {
        $simulacion = $mandado->simulacionActiva()->first();

        if (!$simulacion) {
            return;
        }

        $simulacion->update([
            'fin'      => now(),
            'progreso' => $mandado->estado === 'COMPLETADO' ? 100 : $simulacion->progreso,
        ]);

        $simulacion->robot?->liberar();

        $this->asignarPendientes();
    }

    /** Asigna robots libres a las solicitudes en espera, de la más antigua a la más nueva. */
    public function asignarPendientes(): int
    {
        $asignados = 0;

        $pendientes = Mandado::where('estado', 'SOLICITADO')
            ->orderBy('created_at')
            ->orderBy('id')
            ->get();

        foreach ($pendientes as $mandado) {
            if (!$this->asignar($mandado)) {
                break; // ya no quedan robots
            }
            $asignados++;
        }

        return $asignados;
    }
}
