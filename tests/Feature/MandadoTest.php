<?php

namespace Tests\Feature;

use App\Models\Mandado;
use App\Models\Robot;
use App\Models\TipoMandado;
use App\Models\Ubicacion;
use App\Models\User;
use App\Services\AsignacionRobotService;
use App\Services\EstadoMandadoService;
use Database\Seeders\DatabaseSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class MandadoTest extends TestCase
{
    use RefreshDatabase;

    private User $cliente;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(DatabaseSeeder::class);

        $this->cliente = User::where('email', 'cliente@mandabot.com')->first();
    }

    private function datos(array $cambios = []): array
    {
        return array_merge([
            'tipo_mandado_id' => TipoMandado::where('requiere_traslado', true)->first()->id,
            'origen_id'       => 1,
            'destino_id'      => 2,
            'descripcion'     => 'Recoger un paquete en recepción',
        ], $cambios);
    }

    public function test_el_formulario_solo_lista_opciones_activas(): void
    {
        TipoMandado::first()->update(['activo' => false]);
        Ubicacion::first()->update(['activo' => false]);

        $this->actingAs($this->cliente)
            ->get('/mandados/nuevo')
            ->assertOk()
            ->assertDontSee(TipoMandado::first()->nombre)
            ->assertDontSee(Ubicacion::first()->nombre)
            ->assertSee(Ubicacion::find(2)->nombre);
    }

    public function test_el_tipo_es_obligatorio(): void
    {
        $this->actingAs($this->cliente)
            ->post('/mandados/confirmar', $this->datos(['tipo_mandado_id' => '']))
            ->assertSessionHasErrors('tipo_mandado_id');
    }

    public function test_la_descripcion_acepta_entre_10_y_500_caracteres(): void
    {
        $this->actingAs($this->cliente);

        foreach ([9 => false, 10 => true, 500 => true, 501 => false] as $largo => $valida) {
            $respuesta = $this->post('/mandados/confirmar', $this->datos(['descripcion' => str_repeat('a', $largo)]));

            $valida
                ? $respuesta->assertSessionDoesntHaveErrors('descripcion')
                : $respuesta->assertSessionHasErrors('descripcion');
        }
    }

    public function test_origen_igual_a_destino_solo_se_rechaza_si_requiere_traslado(): void
    {
        $this->actingAs($this->cliente)
            ->post('/mandados/confirmar', $this->datos(['destino_id' => 1]))
            ->assertSessionHasErrors('destino_id');

        $sinTraslado = TipoMandado::where('requiere_traslado', false)->first();

        $this->post('/mandados/confirmar', $this->datos(['destino_id' => 1, 'tipo_mandado_id' => $sinTraslado->id]))
            ->assertSessionDoesntHaveErrors();

        $this->assertSame(0, Mandado::count());
    }

    public function test_el_resumen_no_crea_nada_hasta_confirmar(): void
    {
        $this->actingAs($this->cliente)
            ->post('/mandados/confirmar', $this->datos())
            ->assertOk()
            ->assertSee('Confirmar mandado')
            ->assertSee('Recoger un paquete en recepción');

        $this->assertSame(0, Mandado::count());
    }

    public function test_al_confirmar_se_crea_con_historial_y_robot(): void
    {
        $this->actingAs($this->cliente)
            ->post('/mandados', $this->datos())
            ->assertSessionHas('exito');

        $mandado = Mandado::sole();

        $this->assertSame($this->cliente->id, $mandado->user_id);
        $this->assertSame('ASIGNADO', $mandado->estado);
        $this->assertNotNull($mandado->confirmado_en);
        $this->assertNotNull($mandado->robotAsignado());
        $this->assertSame(
            ['SOLICITADO', 'ASIGNADO'],
            $mandado->historialEstados->pluck('estado_nuevo')->all()
        );
    }

    public function test_sin_robots_queda_en_espera_con_aviso(): void
    {
        Robot::query()->update(['estado' => 'OCUPADO']);

        $this->actingAs($this->cliente)
            ->post('/mandados', $this->datos())
            ->assertSessionHas('aviso', AsignacionRobotService::MENSAJE_ESPERA);

        $this->assertSame('SOLICITADO', Mandado::sole()->estado);
    }

    public function test_corregir_vuelve_al_formulario_sin_crear(): void
    {
        $this->actingAs($this->cliente)
            ->post('/mandados', $this->datos(['corregir' => '1']))
            ->assertRedirect('/mandados/nuevo')
            ->assertSessionHasInput('descripcion');

        $this->assertSame(0, Mandado::count());
    }

    public function test_mis_mandados_solo_muestra_los_propios_y_filtra_por_estado(): void
    {
        $this->actingAs($this->cliente)
            ->get('/mandados')
            ->assertOk()
            ->assertSee('No hay mandados');

        $this->post('/mandados', $this->datos());

        $otro = $this->otroCliente();
        Mandado::create($this->datos() + ['user_id' => $otro->id, 'confirmado_en' => now()]);

        $this->get('/mandados')
            ->assertViewHas('mandados', fn ($mandados) => $mandados->total() === 1);

        $this->get('/mandados?estado=COMPLETADO')
            ->assertSee('No hay mandados');
    }

    public function test_el_dueno_ve_el_detalle_con_estado_y_robot(): void
    {
        $this->actingAs($this->cliente)->post('/mandados', $this->datos());
        $mandado = Mandado::sole();

        $this->get("/mandados/{$mandado->id}")
            ->assertOk()
            ->assertSee('Asignado')
            ->assertSee($mandado->robotAsignado()->nombre)
            ->assertSee("/mandados/{$mandado->id}/historial")
            ->assertSee('Cancelar mandado');
    }

    public function test_ver_o_cancelar_un_mandado_ajeno_da_403(): void
    {
        $this->actingAs($this->cliente)->post('/mandados', $this->datos());
        $mandado = Mandado::sole();

        $this->actingAs($this->otroCliente());

        $this->get("/mandados/{$mandado->id}")->assertForbidden();
        $this->post("/mandados/{$mandado->id}/cancelar")->assertForbidden();

        $this->assertSame('ASIGNADO', $mandado->fresh()->estado);
    }

    public function test_cancelar_libera_el_robot_y_guarda_el_motivo(): void
    {
        $this->actingAs($this->cliente)->post('/mandados', $this->datos());
        $mandado = Mandado::sole();
        $robot = $mandado->robotAsignado();

        $this->post("/mandados/{$mandado->id}/cancelar", ['motivo' => 'Ya no lo necesito'])
            ->assertRedirect("/mandados/{$mandado->id}")
            ->assertSessionHas('exito');

        $this->assertSame('CANCELADO', $mandado->fresh()->estado);
        $this->assertSame('DISPONIBLE', $robot->fresh()->estado);
        $this->assertSame('Ya no lo necesito', $mandado->historialEstados()->get()->last()->observacion);
    }

    public function test_no_se_puede_cancelar_en_camino(): void
    {
        $this->actingAs($this->cliente)->post('/mandados', $this->datos());
        $mandado = Mandado::sole();
        app(EstadoMandadoService::class)->cambiarEstado($mandado, 'EN_CAMINO');

        $this->get("/mandados/{$mandado->id}")->assertDontSee('Cancelar mandado');

        $this->post("/mandados/{$mandado->id}/cancelar")->assertSessionHas('error');

        $this->assertSame('EN_CAMINO', $mandado->fresh()->estado);
    }

    public function test_el_contador_de_notificaciones_no_borra_los_mensajes_pendientes(): void
    {
        $this->actingAs($this->cliente)
            ->from('/mandados/nuevo')
            ->post('/mandados/confirmar', $this->datos(['destino_id' => 1]))
            ->assertRedirect('/mandados/nuevo');

        // El panel consulta el contador cada 5 s y puede caer justo antes de cargar la página.
        $this->getJson('/notificaciones/contador')->assertOk();

        $this->get('/mandados/nuevo')
            ->assertSee('El destino debe ser diferente del origen');
    }

    private function otroCliente(): User
    {
        return User::forceCreate([
            'name' => 'Otro cliente', 'email' => 'otro@mandabot.com',
            'password' => Hash::make('Mandabot123*'), 'rol' => 'CLIENTE', 'politica_aceptada' => true,
        ]);
    }
}
