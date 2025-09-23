<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::create('entrenador_equipo', function (Blueprint $table) {
            $table->id();
            $table->foreignId('entrenador_id')->constrained('users')->onDelete('cascade');
            $table->foreignId('equipo_id')->constrained('teams')->onDelete('cascade');
            $table->timestamp('fecha_asignacion')->useCurrent();
            $table->timestamps();
            
            $table->unique(['entrenador_id', 'equipo_id']);
        });
    }

    public function down()
    {
        Schema::dropIfExists('entrenador_equipo');
    }
};