<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('robots', function (Blueprint $table) {
            $table->id();

            $table->string('nombre')->unique();

            $table->enum('estado', [
                'DISPONIBLE',
                'OCUPADO',
                'FUERA_DE_SERVICIO'
            ])->default('DISPONIBLE');

            $table->unsignedTinyInteger('bateria')
                ->default(100);

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('robots');
    }
};