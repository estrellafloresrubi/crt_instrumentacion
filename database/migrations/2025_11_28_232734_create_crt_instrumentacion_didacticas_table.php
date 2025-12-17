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
        Schema::create('crt_instrumentacion_didacticas', function (Blueprint $table) {
            $table->id();

            // Datos generales
            $table->string('periodo', 10);
            $table->string('materia', 50);
            $table->string('grupo', 10);

            // Actividades principales
            $table->string('actividades_aprendizaje', 250);
            $table->string('actividades_ensenanza', 250);
            $table->string('desarrollo_competencias', 250);

            // Datos numéricos
            $table->unsignedInteger('horas');
            $table->unsignedInteger('no_de_unidad');

            // Identificador docente
            $table->string('rfc', 15);

            // Actividades opcionales (CLAVE PARA EVITAR EL ERROR)
            $table->text('actividades_aprendizaje1')->nullable();
            $table->text('actividades_ensenanza1')->nullable();
            $table->text('desarrollo_competencias1')->nullable();

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('crt_instrumentacion_didacticas');
    }
};
