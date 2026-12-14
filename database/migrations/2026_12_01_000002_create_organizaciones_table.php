<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * Organizaciones sociales (ONGs, comedores, albergues, asociaciones).
 * Cada organización pertenece a un usuario con rol "ong".
 * El campo "verificada" lo activa el administrador después de revisar
 * los datos, para evitar publicaciones falsas o engañosas.
 */
return new class extends Migration
{
    public function up(): void
    {
        Schema::create('organizaciones', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->unique()->constrained('users')->cascadeOnDelete();
            $table->string('nombre', 120);
            $table->string('ruc', 11)->nullable()->unique();
            $table->text('descripcion');
            $table->string('direccion', 150)->nullable();
            $table->string('distrito', 60);
            $table->string('telefono', 15)->nullable();
            $table->string('correo_contacto', 120)->nullable();
            $table->boolean('verificada')->default(false);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('organizaciones');
    }
};
