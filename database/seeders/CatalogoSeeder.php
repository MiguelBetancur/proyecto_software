<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\TipoMandado;
use App\Models\Ubicacion;
use App\Models\Establecimiento;
use App\Models\Fila;
use App\Models\User;

class CatalogoSeeder extends Seeder
{
    public function run(): void
    {
        // TIPOS DE MANDADOS

        $tipos = [
            [
                'nombre' => 'Compra de medicamentos',
                'descripcion' => 'Recoger medicamentos en una farmacia.',
                'requiere_traslado' => true,
            ],
            [
                'nombre' => 'Compras',
                'descripcion' => 'Realizar compras de productos.',
                'requiere_traslado' => true,
            ],
            [
                'nombre' => 'Entrega de paquetes',
                'descripcion' => 'Transportar paquetes entre ubicaciones.',
                'requiere_traslado' => true,
            ],
            [
                'nombre' => 'Trámites',
                'descripcion' => 'Realizar trámites en establecimientos.',
                'requiere_traslado' => false,
            ],
            [
                'nombre' => 'Representación en fila',
                'descripcion' => 'Esperar en una fila por el cliente.',
                'requiere_traslado' => false,
            ],
            [
                'nombre' => 'Turno virtual',
                'descripcion' => 'Solicitar un turno de atención.',
                'requiere_traslado' => false,
            ],
        ];

        foreach ($tipos as $tipo) {
            TipoMandado::firstOrCreate(
                ['nombre' => $tipo['nombre']],
                [
                    'descripcion' => $tipo['descripcion'],
                    'requiere_traslado' => $tipo['requiere_traslado'],
                    'activo' => true,
                ]
            );
        }

        // UBICACIONES

        $ubicaciones = [
            ['nombre' => 'Zona Centro', 'direccion' => 'Sector A'],
            ['nombre' => 'Zona Universitaria', 'direccion' => 'Sector B'],
            ['nombre' => 'Zona Residencial', 'direccion' => 'Sector C'],
            ['nombre' => 'Zona Comercial', 'direccion' => 'Sector D'],
            ['nombre' => 'Estación mandaBot', 'direccion' => 'Sector E'],
        ];

        foreach ($ubicaciones as $ubicacion) {
            Ubicacion::firstOrCreate(
                ['nombre' => $ubicacion['nombre']],
                [
                    'direccion' => $ubicacion['direccion'],
                    'activo' => true,
                ]
            );
        }

        // ESTABLECIMIENTOS

        $aliado = User::where(
            'email',
            'aliado@mandabot.com'
        )->firstOrFail();

        $establecimientos = [
            [
                'nombre' => 'Farmacia Central',
                'direccion' => 'Sector A',
                'user_id' => $aliado->id,
            ],
            [
                'nombre' => 'Supermercado Virtual',
                'direccion' => 'Sector D',
                'user_id' => null,
            ],
            [
                'nombre' => 'Banco Virtual',
                'direccion' => 'Sector A',
                'user_id' => null,
            ],
            [
                'nombre' => 'Centro de Envíos',
                'direccion' => 'Sector B',
                'user_id' => null,
            ],
        ];

        foreach ($establecimientos as $datos) {

            $establecimiento = Establecimiento::firstOrCreate(
                ['nombre' => $datos['nombre']],
                [
                    'direccion' => $datos['direccion'],
                    'user_id' => $datos['user_id'],
                    'activo' => true,
                ]
            );

            // FILAS DE ATENCIÓN

            Fila::firstOrCreate([
                'establecimiento_id' => $establecimiento->id,
                'nombre' => 'Atención general',
            ], [
                'activa' => true,
            ]);
        }
    }
}