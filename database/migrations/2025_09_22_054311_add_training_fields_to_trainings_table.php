<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::table('trainings', function (Blueprint $table) {
            $table->string('location')->nullable();
            $table->text('objectives')->nullable();
            $table->text('exercises')->nullable();
            $table->text('materials')->nullable();
            $table->foreignId('trainer_id')->nullable()->constrained('users')->onDelete('set null');
        });
    }

    public function down()
    {
        Schema::table('trainings', function (Blueprint $table) {
            $table->dropForeign(['trainer_id']);
            $table->dropColumn(['location', 'objectives', 'exercises', 'materials', 'trainer_id']);
        });
    }
};