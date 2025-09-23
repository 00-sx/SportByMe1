<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::create('attendances', function (Blueprint $table) {
            $table->id();
            $table->foreignId('training_id')->constrained()->onDelete('cascade');
            $table->foreignId('user_id')->constrained()->onDelete('cascade');
            $table->enum('status', ['presente', 'ausente', 'justificado'])->default('ausente');
            $table->text('justification')->nullable();
            $table->timestamps();
            
            $table->unique(['training_id', 'user_id']);
        });
    }

    public function down()
    {
        Schema::dropIfExists('attendances');
    }
};