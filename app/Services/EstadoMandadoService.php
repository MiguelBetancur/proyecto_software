<?php

namespace App\Services;

use App\Exceptions\TransicionInvalidaException;
use App\Models\HistorialEstado;
use App\Models\Mandado;
use App\Models\Notificacion;
use App\Models\User;
use Illuminate\Support\Facades\DB;

/**
 * Único punto para cambiar el estado de un mandado.
 * Valida la transición, guarda el historial y notifica al cliente.
 *
 * Uso:
 *   app(EstadoMandadoService::class)->cambiarEstado($mandado, 'CANCELADO', auth()->user(), 'Ya no lo necesito');
 */
class EstadoMandadoService
{
    /** Estados a los que se puede pasar desde cada estado. */
    public const TRANSICIONES = [
        'SOLICITADO'   => ['ASIGNADO', 'CANCELADO', 'RECHAZADO'],
        'ASIGNADO'     => ['EN_CAMINO', 'CANCELADO', 'RECHAZADO'],
        'EN_CAMINO'    => ['EN_EJECUCION', 'RECHAZADO'],
        'EN_EJECUCION' => ['COMPLETADO', 'RECHAZADO'],
        'COMPLETADO'   => [],
        'CANCELADO'    => [],
        'RECHAZADO'    => [],
    ];

    public const FINALES = ['COMPLETADO', 'CANCELADO', 'RECHAZADO'];

    public const NOMBRES = [
        'SOLICITADO'   => 'Solicitado',
        'ASIGNADO'     => 'Asignado',
        'EN_CAMINO'    => 'En camino',
        'EN_EJECUCION' => 'En ejecución',
        'COMPLETADO'   => 'Completado',
        'CANCELADO'    => 'Cancelado',
        'RECHAZADO'    => 'Rechazado',
    ];

    public static function nombre(?string $estado): string
    {
        return self::NOMBRES[$estado] ?? (string) $estado;
    }

    /** Estados válidos a los que puede pasar el mandado ahora. */
    public function siguientes(Mandado $mandado): array
    {
        return self::TRANSICIONES[$mandado->estado] ?? [];
    }

    public function puedeCambiar(Mandado $mandado, string $nuevo): bool
    {
        return in_array($nuevo, $this->siguientes($mandado), true);
    }

    /**
     * Cambia el estado, registra el historial y notifica al cliente.
     * $usuario = null significa que el cambio lo hizo el sistema.
     *
     * @throws TransicionInvalidaException
     */
    public function cambiarEstado(
        Mandado $mandado,
        string $nuevo,
        ?User $usuario = null,
        ?string $observacion = null
    ): Mandado {
        if (!$this->puedeCambiar($mandado, $nuevo)) {
            throw new TransicionInvalidaException(sprintf(
                'No se puede pasar de %s a %s.',
                self::nombre($mandado->estado),
                self::nombre($nuevo)
            ));
        }

        return DB::transaction(function () use ($mandado, $nuevo, $usuario, $observacion) {
            $anterior = $mandado->estado;

            $mandado->estado = $nuevo;
            if (in_array($nuevo, self::FINALES, true)) {
                $mandado->finalizado_en = now();
            }
            $mandado->save();

            $this->registrarHistorial($mandado, $anterior, $nuevo, $usuario, $observacion);

            Notificacion::create([
                'user_id'    => $mandado->user_id,
                'mandado_id' => $mandado->id,
                'titulo'     => "Mandado #{$mandado->id}: " . self::nombre($nuevo),
                'mensaje'    => "Tu mandado #{$mandado->id} cambió de "
                    . self::nombre($anterior) . ' a ' . self::nombre($nuevo) . '.'
                    . ($observacion ? " Motivo: {$observacion}" : ''),
                'leida'      => false,
                'fecha'      => now(),
            ]);

            // Al terminar, el robot queda libre para otra solicitud.
            if (in_array($nuevo, self::FINALES, true)) {
                app(AsignacionRobotService::class)->liberar($mandado);
            }

            return $mandado;
        });
    }

    /**
     * Registra en el historial la creación del mandado (estado inicial SOLICITADO).
     * Llamarlo justo después de crear el mandado.
     */
    public function registrarCreacion(Mandado $mandado, ?User $usuario = null): void
    {
        // Tras Mandado::create() el estado por defecto de la BD aún no está cargado en el modelo.
        if ($mandado->estado === null) {
            $mandado->refresh();
        }

        $this->registrarHistorial($mandado, null, $mandado->estado, $usuario, 'Solicitud creada');
    }

    private function registrarHistorial(
        Mandado $mandado,
        ?string $anterior,
        string $nuevo,
        ?User $usuario,
        ?string $observacion
    ): void {
        HistorialEstado::create([
            'mandado_id'      => $mandado->id,
            'user_id'         => $usuario?->id,
            'estado_anterior' => $anterior,
            'estado_nuevo'    => $nuevo,
            'observacion'     => $observacion,
            'fecha'           => now(),
        ]);
    }
}
