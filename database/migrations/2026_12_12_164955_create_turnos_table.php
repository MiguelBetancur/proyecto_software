<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('turnos', function (Blueprint $table) {
            $table->id();

            $table->foreignId('fila_id')
                ->constrained('filas');

            $table->foreignId('mandado_id')
                ->unique()
                ->constrained('mandados');

            $table->unsignedInteger('numero');

            $table->enum('estado', [
                'EN_ESPERA',
                'EN_ATENCION',
                'ATENDIDO',
                'CANCELADO'
            ])->default('EN_ESPERA');

            $table->timestamp('asignado_en');
            $table->timestamp('atendido_en')->nullable();

            $table->timestamps();

            $table->unique(['fila_id', 'numero']);
            $table->index(['fila_id', 'estado']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('turnos');
    }
};