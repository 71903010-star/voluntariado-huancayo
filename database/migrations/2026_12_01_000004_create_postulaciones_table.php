<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * Postulaciones de los voluntarios a las actividades.
 * Flujo de estados: pendiente -> aceptada / rechazada -> asistio.
 * Cuando la ONG marca "asistio" registra las horas, que se suman
 * al historial del voluntario y permiten generar su constancia.
 */
return new class extends Migration
{
    public function up(): void
    {
        Schema::create('postulaciones', function (Blueprint $table) {
            $table->id();
            $table->foreignId('actividad_id')->constrained('actividades')->cascadeOnDelete();
            $table->foreignId('user_id')->constrained('users')->cascadeOnDelete();
            $table->string('motivacion', 500)->nullable();
            $table->enum('estado', ['pendiente', 'aceptada', 'rechazada', 'asistio'])->default('pendiente');
            $table->decimal('horas', 4, 1)->default(0);
            $table->timestamps();

            // Un voluntario solo puede postular una vez a la misma actividad.
            $table->unique(['actividad_id', 'user_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('postulaciones');
    }
};
