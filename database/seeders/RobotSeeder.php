<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Robot;

class RobotSeeder extends Seeder
{
    public function run(): void
    {
        for ($i = 1; $i <= 5; $i++) {

            Robot::firstOrCreate([
                'nombre' => sprintf('MB-%03d', $i),
            ], [
                'estado' => 'DISPONIBLE',
                'bateria' => 100,
            ]);
        }
    }
}