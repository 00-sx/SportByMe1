<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::create('competitions', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->enum('type', ['torneo', 'liga', 'partido']);
            $table->foreignId('team_id')->constrained()->onDelete('cascade');
            $table->string('opponent');
            $table->date('date');
            $table->string('location');
            $table->integer('matches_won')->default(0);
            $table->integer('matches_lost')->default(0);
            $table->boolean('status')->default(true);
            $table->timestamps();
        });
    }

    public function down()
    {
        Schema::dropIfExists('competitions');
    }
};