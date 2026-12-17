<?php

namespace Tests\Feature;

use App\Models\Mandado;
use App\Models\Robot;
use App\Models\TipoMandado;
use App\Models\User;
use Database\Seeders\DatabaseSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class OperadorTest extends TestCase
{
    use RefreshDatabase;

    private User $operador;
    private User $cliente;

    protected function setUp(): void
    {
        parent::setUp();

        $this->seed(DatabaseSeeder::class);

        $this->operador = User::where(
            'email', 'operador@mandabot.com'
        )->firstOrFail();

        $this->cliente = User::where(
            'email', 'cliente@mandabot.com'
        )->firstOrFail();
    }

    private function crearMandado(): Mandado
    {
        $this->actingAs($this->cliente)
            ->post('/mandados', [
                'tipo_mandado_id' => TipoMandado::where(
                    'requiere_traslado', true
                )->firstOrFail()->id,
                'origen_id' => 1,
                'destino_id' => 2,
                'descripcion' => 'Recoger un paquete en recepción',
            ])
            ->assertSessionHas('exito');

        return Mandado::sole();
    }

    public function test_operador_puede_acceder_al_panel(): void
    {
        $this->actingAs($this->operador)
            ->get('/operador/solicitudes')
            ->assertOk()
            ->assertViewIs('operador.solicitudes');
    }

    public function test_cliente_no_puede_acceder_al_panel(): void
    {
        $this->actingAs($this->cliente)
            ->get('/operador/solicitudes')
            ->assertForbidden();

        $this->getJson('/operador/solicitudes/datos')
            ->assertForbidden();
    }

    public function test_operador_no_puede_crear_mandados(): void
    {
        $this->actingAs($this->operador)
            ->get('/mandados/nuevo')
            ->assertForbidden();
    }

    public function test_panel_muestra_mandados_y_estadisticas(): void
    {
        $mandado = $this->crearMandado();

        $this->actingAs($this->operador)
            ->getJson('/operador/solicitudes/datos')
            ->assertOk()
            ->assertJsonPath('estadisticas.activas', 1)
            ->assertJsonPath('estadisticas.asignadas', 1)
            ->assertJsonPath('mandados.0.id', $mandado->id)
            ->assertJsonPath('mandados.0.estado_nombre', 'Asignado')
            ->assertJsonPath(
                'estadisticas.robots_disponibles',
                Robot::count() - 1
            )
            ->assertJsonPath(
                'estadisticas.robots_totales',
                Robot::count()
            );
    }

    public function test_operador_puede_cambiar_estado(): void
    {
        $mandado = $this->crearMandado();

        $this->actingAs($this->operador)
            ->postJson(
                "/operador/solicitudes/{$mandado->id}/estado",
                [
                    'estado' => 'EN_CAMINO',
                    'observacion' => 'Robot inició el recorrido.',
                ]
            )
            ->assertOk();

        $this->assertDatabaseHas('mandados', [
            'id' => $mandado->id,
            'estado' => 'EN_CAMINO',
        ]);

        $this->assertDatabaseHas('historial_estados', [
            'mandado_id' => $mandado->id,
            'user_id' => $this->operador->id,
            'estado_anterior' => 'ASIGNADO',
            'estado_nuevo' => 'EN_CAMINO',
            'observacion' => 'Robot inició el recorrido.',
        ]);
    }

    public function test_operador_no_puede_saltar_estados(): void
    {
        $mandado = $this->crearMandado();

        $this->actingAs($this->operador)
            ->postJson(
                "/operador/solicitudes/{$mandado->id}/estado",
                ['estado' => 'COMPLETADO']
            )
            ->assertStatus(422);

        $this->assertSame(
            'ASIGNADO',
            $mandado->fresh()->estado
        );
    }

    public function test_operador_no_puede_cancelar_mandados(): void
    {
        $mandado = $this->crearMandado();

        $this->actingAs($this->operador)
            ->postJson(
                "/operador/solicitudes/{$mandado->id}/estado",
                ['estado' => 'CANCELADO']
            )
            ->assertStatus(422);

        $this->assertSame(
            'ASIGNADO',
            $mandado->fresh()->estado
        );
    }

    public function test_cancelado_no_aparece_en_transiciones(): void
    {
        $this->crearMandado();

        $respuesta = $this->actingAs($this->operador)
            ->getJson('/operador/solicitudes/datos')
            ->assertOk();

        $transiciones = $respuesta->json(
            'mandados.0.transiciones'
        );

        $this->assertNotContains(
            'CANCELADO',
            $transiciones
        );

        $this->assertContains(
            'EN_CAMINO',
            $transiciones
        );

        $this->assertContains(
            'RECHAZADO',
            $transiciones
        );
    }

    public function test_operador_puede_completar_un_mandado(): void
    {
        $mandado = $this->crearMandado();

        $this->actingAs($this->operador);

        foreach ([
            'EN_CAMINO',
            'EN_EJECUCION',
            'COMPLETADO',
        ] as $estado) {

            $this->postJson(
                "/operador/solicitudes/{$mandado->id}/estado",
                ['estado' => $estado]
            )->assertOk();
        }

        $this->assertSame(
            'COMPLETADO',
            $mandado->fresh()->estado
        );

        $this->assertNotNull(
            $mandado->fresh()->finalizado_en
        );

        $this->getJson('/operador/solicitudes/datos')
            ->assertOk()
            ->assertJsonPath('estadisticas.activas', 0)
            ->assertJsonPath('estadisticas.completadas', 1)
            ->assertJsonPath(
                'estadisticas.robots_disponibles',
                Robot::count()
            );
    }

    public function test_cliente_no_puede_cambiar_estados_del_operador(): void
    {
        $mandado = $this->crearMandado();

        $this->actingAs($this->cliente)
            ->postJson(
                "/operador/solicitudes/{$mandado->id}/estado",
                ['estado' => 'EN_CAMINO']
            )
            ->assertForbidden();
    }
}