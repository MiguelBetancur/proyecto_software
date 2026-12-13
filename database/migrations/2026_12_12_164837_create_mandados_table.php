<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('mandados', function (Blueprint $table) {
            $table->id();

            $table->foreignId('user_id')
                ->constrained('users');

            $table->foreignId('tipo_mandado_id')
                ->constrained('tipos_mandado');

            $table->foreignId('origen_id')
                ->constrained('ubicaciones');

            $table->foreignId('destino_id')
                ->constrained('ubicaciones');

            $table->foreignId('establecimiento_id')
                ->nullable()
                ->constrained('establecimientos');

            $table->string('descripcion', 500);

            $table->enum('estado', [
                'SOLICITADO',
                'ASIGNADO',
                'EN_CAMINO',
                'EN_EJECUCION',
                'COMPLETADO',
                'CANCELADO',
                'RECHAZADO'
            ])->default('SOLICITADO');

            $table->timestamp('confirmado_en');
            $table->timestamp('finalizado_en')->nullable();

            $table->timestamps();

            $table->index('estado');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('mandados');
    }
};