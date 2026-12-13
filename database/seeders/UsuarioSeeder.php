<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class UsuarioSeeder extends Seeder
{
    public function run(): void
    {
        $usuarios = [
            [
                'name' => 'Administrador mandaBot',
                'email' => 'admin@mandabot.com',
                'rol' => 'ADMINISTRADOR',
            ],
            [
                'name' => 'Operador mandaBot',
                'email' => 'operador@mandabot.com',
                'rol' => 'OPERADOR',
            ],
            [
                'name' => 'Cliente de prueba',
                'email' => 'cliente@mandabot.com',
                'rol' => 'CLIENTE',
            ],
            [
                'name' => 'Establecimiento aliado',
                'email' => 'aliado@mandabot.com',
                'rol' => 'ESTABLECIMIENTO_ALIADO',
            ],
        ];

        foreach ($usuarios as $datos) {
            $usuario = User::firstOrNew([
                'email' => $datos['email']
            ]);

            if (!$usuario->exists) {
                $usuario->forceFill([
                    'name' => $datos['name'],
                    'password' => Hash::make('Mandabot123*'),
                    'rol' => $datos['rol'],
                    'activo' => true,
                    'politica_aceptada' => true,
                ])->save();
            }
        }
    }
}