<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('simulaciones', function (Blueprint $table) {
            $table->id();

            $table->foreignId('robot_id')
                ->constrained('robots');

            $table->foreignId('mandado_id')
                ->constrained('mandados');

            $table->unsignedTinyInteger('progreso')
                ->default(0);

            $table->timestamp('inicio')->nullable();
            $table->timestamp('fin')->nullable();

            $table->timestamps();

            $table->index(['robot_id', 'fin']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('simulaciones');
    }
};