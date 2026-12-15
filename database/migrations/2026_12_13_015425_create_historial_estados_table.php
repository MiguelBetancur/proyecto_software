<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('historial_estados', function (Blueprint $table) {
            $table->id();

            $table->foreignId('mandado_id')
                ->constrained('mandados')
                ->cascadeOnDelete();

            // Usuario que hizo el cambio. NULL = lo hizo el sistema.
            $table->foreignId('user_id')
                ->nullable()
                ->constrained('users');

            $table->string('estado_anterior', 20)->nullable();
            $table->string('estado_nuevo', 20);
            $table->string('observacion', 500)->nullable();
            $table->timestamp('fecha')->useCurrent();

            $table->timestamps();

            $table->index(['mandado_id', 'fecha']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('historial_estados');
    }
};
