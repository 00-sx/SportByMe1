<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::table('users', function (Blueprint $table) {
            $table->string('document')->nullable();
            $table->date('birth_date')->nullable();
            $table->text('address')->nullable();
            $table->string('phone')->nullable();
            $table->string('profile_photo')->nullable();
            $table->string('position')->nullable(); // Para deportistas
            $table->integer('jersey_number')->nullable(); // Para deportistas
            $table->enum('player_status', ['activo', 'lesionado', 'suspendido'])->default('activo');
        });
    }

    public function down()
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropColumn([
                'document', 'birth_date', 'address', 'phone', 
                'profile_photo', 'position', 'jersey_number', 'player_status'
            ]);
        });
    }
};