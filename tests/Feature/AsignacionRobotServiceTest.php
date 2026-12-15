<?php

namespace Tests\Feature;

use App\Models\Mandado;
use App\Models\Robot;
use App\Models\User;
use App\Services\AsignacionRobotService;
use App\Services\EstadoMandadoService;
use Database\Seeders\DatabaseSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AsignacionRobotServiceTest extends TestCase
{
    use RefreshDatabase;

    private AsignacionRobotService $asignacion;
    private EstadoMandadoService $estados;
    private User $cliente;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(DatabaseSeeder::class);
        $this->asignacion = app(AsignacionRobotService::class);
        $this->estados = app(EstadoMandadoService::class);
        $this->cliente = User::where('email', 'cliente@mandabot.com')->first();
    }

    private function crearMandado(): Mandado
    {
        $mandado = Mandado::create([
            'user_id'         => $this->cliente->id,
            'tipo_mandado_id' => 1,
            'origen_id'       => 1,
            'destino_id'      => 2,
            'descripcion'     => 'Mandado de prueba',
            'confirmado_en'   => now(),
        ]);
        $this->estados->registrarCreacion($mandado, $this->cliente);

        return $mandado->refresh();
    }

    public function test_asigna_un_robot_disponible_y_pasa_a_asignado(): void
    {
        $mandado = $this->crearMandado();

        $robot = $this->asignacion->asignar($mandado);

        $this->assertNotNull($robot);
        $this->assertSame('ASIGNADO', $mandado->fresh()->estado);
        $this->assertSame('OCUPADO', $robot->fresh()->estado);
        $this->assertSame($robot->id, $mandado->fresh()->robotAsignado()->id);
    }

    public function test_sin_robots_disponibles_queda_en_solicitado(): void
    {
        Robot::query()->update(['estado' => 'OCUPADO']);
        $mandado = $this->crearMandado();

        $robot = $this->asignacion->asignar($mandado);

        $this->assertNull($robot);
        $this->assertSame('SOLICITADO', $mandado->fresh()->estado);
        $this->assertNull($mandado->fresh()->robotAsignado());
    }

    public function test_nunca_asigna_el_mismo_robot_a_dos_mandados(): void
    {
        $robotsIds = collect(range(1, Robot::count()))
            ->map(fn () => $this->asignacion->asignar($this->crearMandado())?->id);

        $this->assertSame($robotsIds->count(), $robotsIds->unique()->count());
        $this->assertNull($this->asignacion->asignar($this->crearMandado()));
    }

    public function test_al_cancelar_se_libera_el_robot_y_se_asigna_al_pendiente(): void
    {
        // Ocupar todos los robots
        $mandados = collect(range(1, Robot::count()))->map(function () {
            $m = $this->crearMandado();
            $this->asignacion->asignar($m);
            return $m;
        });

        $enEspera = $this->crearMandado();
        $this->assertNull($this->asignacion->asignar($enEspera));

        // Se cancela uno: su robot queda libre y pasa al que estaba esperando
        $cancelado = $mandados->first();
        $robotLiberado = $cancelado->robotAsignado();
        $this->estados->cambiarEstado($cancelado, 'CANCELADO', $this->cliente, 'Ya no lo necesito');

        $this->assertNull($cancelado->fresh()->robotAsignado());
        $this->assertSame('ASIGNADO', $enEspera->fresh()->estado);
        $this->assertSame($robotLiberado->id, $enEspera->fresh()->robotAsignado()->id);
    }
}
