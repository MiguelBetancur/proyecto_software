<?php

namespace Tests\Feature;

use App\Exceptions\TransicionInvalidaException;
use App\Models\Mandado;
use App\Models\User;
use App\Services\EstadoMandadoService;
use Database\Seeders\DatabaseSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class EstadoMandadoServiceTest extends TestCase
{
    use RefreshDatabase;

    private EstadoMandadoService $servicio;
    private User $cliente;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(DatabaseSeeder::class);
        $this->servicio = app(EstadoMandadoService::class);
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
        $this->servicio->registrarCreacion($mandado, $this->cliente);

        return $mandado->refresh();
    }

    public function test_recorre_la_secuencia_completa_y_registra_historial(): void
    {
        $mandado = $this->crearMandado();

        foreach (['ASIGNADO', 'EN_CAMINO', 'EN_EJECUCION', 'COMPLETADO'] as $estado) {
            $this->servicio->cambiarEstado($mandado, $estado);
        }

        $this->assertSame('COMPLETADO', $mandado->fresh()->estado);
        $this->assertNotNull($mandado->fresh()->finalizado_en);
        $this->assertSame(
            ['SOLICITADO', 'ASIGNADO', 'EN_CAMINO', 'EN_EJECUCION', 'COMPLETADO'],
            $mandado->historialEstados()->pluck('estado_nuevo')->all()
        );
        $this->assertSame(4, $this->cliente->notificaciones()->count());
    }

    public function test_rechaza_una_transicion_invalida(): void
    {
        $mandado = $this->crearMandado();
        foreach (['ASIGNADO', 'EN_CAMINO', 'EN_EJECUCION', 'COMPLETADO'] as $estado) {
            $this->servicio->cambiarEstado($mandado, $estado);
        }

        $this->expectException(TransicionInvalidaException::class);
        $this->servicio->cambiarEstado($mandado, 'EN_CAMINO');
    }

    public function test_cancelar_solo_en_solicitado_o_asignado(): void
    {
        $mandado = $this->crearMandado();
        $this->assertTrue($this->servicio->puedeCambiar($mandado, 'CANCELADO'));

        $this->servicio->cambiarEstado($mandado, 'ASIGNADO');
        $this->servicio->cambiarEstado($mandado, 'EN_CAMINO');
        $this->assertFalse($this->servicio->puedeCambiar($mandado, 'CANCELADO'));
    }

    public function test_guarda_quien_hizo_el_cambio_y_el_motivo(): void
    {
        $mandado = $this->crearMandado();
        $this->servicio->cambiarEstado($mandado, 'CANCELADO', $this->cliente, 'Ya no lo necesito');

        $ultimo = $mandado->historialEstados()->get()->last();
        $this->assertSame('SOLICITADO', $ultimo->estado_anterior);
        $this->assertSame('CANCELADO', $ultimo->estado_nuevo);
        $this->assertSame($this->cliente->id, $ultimo->user_id);
        $this->assertSame('Ya no lo necesito', $ultimo->observacion);
    }
}
