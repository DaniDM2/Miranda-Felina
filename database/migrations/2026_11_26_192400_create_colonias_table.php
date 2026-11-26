<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('colonias', function (Blueprint $table) {
            $table->id();
            $table->string('nombre');
            $table->string('codigo')->unique();
            $table->boolean('tiene_caseta')->default(false);
            $table->string('tipo_caseta')->nullable();
            $table->text('direccion');
            $table->decimal('latitud', 10, 7);
            $table->decimal('longitud', 10, 7);
            $table->unsignedInteger('machos_esterilizados')->default(0);
            $table->unsignedInteger('machos_enteros')->default(0);
            $table->unsignedInteger('hembras_esterilizadas')->default(0);
            $table->unsignedInteger('hembras_enteras')->default(0);
            $table->unsignedInteger('itinerantes')->default(0);
            $table->unsignedInteger('sexo_desconocido')->default(0);
            $table->unsignedInteger('cachorros')->default(0);
            $table->text('caracteristicas')->nullable();
            $table->timestamps();
            $table->softDeletes();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('colonias');
    }
};
