<?php

namespace Tests\Feature;

use App\Models\Mandado;
use App\Models\User;
use App\Services\AsignacionRobotService;
use App\Services\EstadoMandadoService;
use Database\Seeders\DatabaseSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class NotificacionesHistorialTest extends TestCase
{
    use RefreshDatabase;

    private User $cliente;
    private User $operador;
    private Mandado $mandado;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(DatabaseSeeder::class);

        $this->cliente = User::where('email', 'cliente@mandabot.com')->first();
        $this->operador = User::where('email', 'operador@mandabot.com')->first();

        $this->mandado = Mandado::create([
            'user_id'         => $this->cliente->id,
            'tipo_mandado_id' => 1,
            'origen_id'       => 1,
            'destino_id'      => 2,
            'descripcion'     => 'Mandado de prueba',
            'confirmado_en'   => now(),
        ]);
        app(EstadoMandadoService::class)->registrarCreacion($this->mandado, $this->cliente);
        app(AsignacionRobotService::class)->asignar($this->mandado); // genera 1 notificación
    }

    private function otroCliente(): User
    {
        return User::forceCreate([
            'name' => 'Otro cliente', 'email' => 'otro@mandabot.com',
            'password' => Hash::make('Mandabot123*'), 'rol' => 'CLIENTE', 'politica_aceptada' => true,
        ]);
    }

    public function test_el_cliente_ve_sus_notificaciones_con_id_y_estado(): void
    {
        $this->actingAs($this->cliente)
            ->get('/notificaciones')
            ->assertOk()
            ->assertSee("Mandado #{$this->mandado->id}: Asignado");
    }

    public function test_el_contador_devuelve_las_no_leidas(): void
    {
        $this->actingAs($this->cliente)
            ->getJson('/notificaciones/contador')
            ->assertExactJson(['no_leidas' => 1]);
    }

    public function test_puede_marcar_una_notificacion_como_leida(): void
    {
        $notificacion = $this->cliente->notificaciones()->first();

        $this->actingAs($this->cliente)
            ->post("/notificaciones/{$notificacion->id}/leida")
            ->assertRedirect();

        $this->assertTrue($notificacion->fresh()->leida);
    }

    public function test_no_puede_marcar_notificaciones_de_otro_usuario(): void
    {
        $notificacion = $this->cliente->notificaciones()->first();

        $this->actingAs($this->otroCliente())
            ->post("/notificaciones/{$notificacion->id}/leida")
            ->assertForbidden();

        $this->assertFalse($notificacion->fresh()->leida);
    }

    public function test_dueno_y_operador_ven_el_historial_en_orden(): void
    {
        foreach ([$this->cliente, $this->operador] as $usuario) {
            $this->actingAs($usuario)
                ->get("/mandados/{$this->mandado->id}/historial")
                ->assertOk()
                ->assertSeeInOrder(['Solicitado', 'Asignado'])
                ->assertSee('Robot MB-');
        }
    }

    public function test_otro_cliente_recibe_acceso_denegado_en_el_historial(): void
    {
        $this->actingAs($this->otroCliente())
            ->get("/mandados/{$this->mandado->id}/historial")
            ->assertForbidden();
    }
}
