<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('financial_movements', function (Blueprint $table) {
            $table->id();
            $table->enum('type', ['ingreso', 'egreso']);
            $table->string('category');
            $table->string('concept');
            $table->decimal('amount', 10, 2);
            $table->date('movement_date');
            $table->string('reference')->nullable();
            $table->text('description')->nullable();
            $table->enum('status', ['pendiente', 'completado', 'cancelado'])->default('completado');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('financial_movements');
    }
};
