<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * Actividades de voluntariado publicadas por las organizaciones.
 * Ejemplos: campaña de reforestación, apoyo escolar, reparto de víveres.
 */
return new class extends Migration
{
    public function up(): void
    {
        Schema::create('actividades', function (Blueprint $table) {
            $table->id();
            $table->foreignId('organizacion_id')->constrained('organizaciones')->cascadeOnDelete();
            $table->foreignId('categoria_id')->constrained('categorias')->restrictOnDelete();
            $table->string('titulo', 150);
            $table->text('descripcion');
            $table->text('requisitos')->nullable();
            $table->string('lugar', 150);
            $table->string('distrito', 60);
            $table->date('fecha');
            $table->time('hora_inicio');
            $table->time('hora_fin');
            $table->unsignedSmallInteger('cupos');
            $table->enum('estado', ['publicada', 'cerrada', 'finalizada', 'cancelada'])->default('publicada');
            $table->timestamps();

            $table->index(['estado', 'fecha']);
            $table->index('distrito');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('actividades');
    }
};
