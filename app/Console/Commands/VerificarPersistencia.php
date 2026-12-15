<?php

namespace App\Console\Commands;

use App\Models\Mandado;
use App\Models\User;
use App\Services\AsignacionRobotService;
use App\Services\EstadoMandadoService;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;

/**
 * SCRUM-50: "No perder mis solicitudes si el sistema se reinicia".
 *
 *   php artisan mandabot:persistencia crear      -> crea 20 solicitudes y guarda una "foto" de ellas
 *   (detener el servidor / reiniciar el equipo)
 *   php artisan mandabot:persistencia verificar  -> compara la BD con la foto y revisa referencias huérfanas
 */
class VerificarPersistencia extends Command
{
    protected $signature = 'mandabot:persistencia {accion : crear | verificar} {--cantidad=20}';

    protected $description = 'SCRUM-50: verifica que las solicitudes y su historial sobreviven a un reinicio';

    private const ARCHIVO = 'persistencia-scrum50.json';

    public function handle(EstadoMandadoService $estados, AsignacionRobotService $asignacion): int
    {
        return match ($this->argument('accion')) {
            'crear'     => $this->crear($estados, $asignacion),
            'verificar' => $this->verificar(),
            default     => $this->fallar('Acción no válida. Usa: crear | verificar'),
        };
    }

    private function crear(EstadoMandadoService $estados, AsignacionRobotService $asignacion): int
    {
        $cliente = User::where('email', 'cliente@mandabot.com')->first();
        if (!$cliente) {
            return $this->fallar('No existe cliente@mandabot.com. Corre primero: php artisan migrate --seed');
        }

        $cantidad = (int) $this->option('cantidad');
        $foto = [];

        for ($i = 1; $i <= $cantidad; $i++) {
            $mandado = Mandado::create([
                'user_id'         => $cliente->id,
                'tipo_mandado_id' => 1,
                'origen_id'       => 1,
                'destino_id'      => 2,
                'descripcion'     => "Solicitud de prueba SCRUM-50 número {$i}",
                'confirmado_en'   => now(),
            ]);
            $estados->registrarCreacion($mandado, $cliente);
            $asignacion->asignar($mandado);
        }

        foreach (Mandado::latest('id')->take($cantidad)->get()->sortBy('id') as $mandado) {
            $foto[$mandado->id] = $this->huella($mandado);
        }

        Storage::put(self::ARCHIVO, json_encode([
            'creado_en' => now()->toDateTimeString(),
            'mandados'  => $foto,
        ], JSON_PRETTY_PRINT));

        $this->info("Se crearon {$cantidad} solicitudes y se guardó la foto en " . Storage::path(self::ARCHIVO));
        $this->line('Ahora detén el servidor (o reinicia el equipo) y luego corre:');
        $this->line('  php artisan mandabot:persistencia verificar');

        return self::SUCCESS;
    }

    private function verificar(): int
    {
        if (!Storage::exists(self::ARCHIVO)) {
            return $this->fallar('No hay foto guardada. Corre primero: php artisan mandabot:persistencia crear');
        }

        $foto = json_decode(Storage::get(self::ARCHIVO), true);
        $filas = [];
        $iguales = 0;

        foreach ($foto['mandados'] as $id => $esperado) {
            $mandado = Mandado::find($id);
            $actual = $mandado ? $this->huella($mandado) : null;
            $ok = $actual === $esperado;
            $iguales += $ok ? 1 : 0;

            $filas[] = [
                "#{$id}",
                $esperado['estado'],
                $actual['estado'] ?? 'NO EXISTE',
                $esperado['cambios_historial'] . ' / ' . ($actual['cambios_historial'] ?? 0),
                $ok ? 'OK' : 'DIFERENTE',
            ];
        }

        $this->info('Foto tomada el ' . $foto['creado_en'] . ' · verificación: ' . now()->toDateTimeString());
        $this->table(['Mandado', 'Estado antes', 'Estado ahora', 'Historial antes / ahora', 'Resultado'], $filas);

        $huerfanos = DB::select('PRAGMA foreign_key_check');
        $total = count($foto['mandados']);

        $this->line("Solicitudes iguales: {$iguales} de {$total}");
        $this->line('Referencias huérfanas (PRAGMA foreign_key_check): ' . count($huerfanos));

        if ($iguales === $total && count($huerfanos) === 0) {
            $this->info('RESULTADO: CUMPLE SCRUM-50. No se perdió ninguna solicitud ni su historial.');
            return self::SUCCESS;
        }

        return $this->fallar('RESULTADO: NO CUMPLE SCRUM-50.');
    }

    /** Datos que deben seguir idénticos después del reinicio. */
    private function huella(Mandado $mandado): array
    {
        return [
            'user_id'           => $mandado->user_id,
            'descripcion'       => $mandado->descripcion,
            'estado'            => $mandado->estado,
            'cambios_historial' => $mandado->historialEstados()->count(),
            'notificaciones'    => $mandado->notificaciones()->count(),
        ];
    }

    private function fallar(string $mensaje): int
    {
        $this->error($mensaje);
        return self::FAILURE;
    }
}
