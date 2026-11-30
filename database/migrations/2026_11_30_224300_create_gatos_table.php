<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('gatos', function (Blueprint $table) {
            $table->id();
            $table->foreignId('colonia_id')->constrained('colonias')->restrictOnDelete();
            $table->string('codigo')->unique();
            $table->string('sexo');
            $table->boolean('esterilizado')->default(false);
            $table->boolean('itinerante')->default(false);
            $table->boolean('cachorro')->default(false);
            $table->text('observaciones')->nullable();
            $table->timestamps();
            $table->softDeletes();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('gatos');
    }
};
