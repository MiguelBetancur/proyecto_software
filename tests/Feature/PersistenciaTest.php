<?php

namespace Tests\Feature;

use Database\Seeders\DatabaseSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

/** SCRUM-50: el comando crea 20 solicitudes y luego verifica que siguen iguales y sin huérfanos. */
class PersistenciaTest extends TestCase
{
    use RefreshDatabase;

    public function test_crear_y_verificar_persistencia_de_20_solicitudes(): void
    {
        Storage::fake();
        $this->seed(DatabaseSeeder::class);

        $this->artisan('mandabot:persistencia crear')->assertSuccessful();
        $this->assertDatabaseCount('mandados', 20);

        $this->artisan('mandabot:persistencia verificar')
            ->expectsOutputToContain('Solicitudes iguales: 20 de 20')
            ->expectsOutputToContain('CUMPLE SCRUM-50')
            ->assertSuccessful();
    }
}
