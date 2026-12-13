<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('filas', function (Blueprint $table) {
            $table->id();

            $table->foreignId('establecimiento_id')
                ->constrained('establecimientos');

            $table->string('nombre');
            $table->boolean('activa')->default(true);

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('filas');
    }
};