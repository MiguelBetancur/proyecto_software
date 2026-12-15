<?php

namespace Tests\Feature;

use App\Models\Mandado;
use App\Models\TipoMandado;
use App\Models\Ubicacion;
use App\Models\User;
use Database\Seeders\DatabaseSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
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
}
