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
        Schema::create('clientes', function (Blueprint $table) {
            $table->id();
            $table->string('nombre', 100);
            $table->string('correo', 50)->unique();
            $table->string('telefono', 20);
            $table->string('direccion', 200);
            $table->enum('estado', ['Activo', 'Inactivo'])->default('Activo');
            $table->date('fecha_registro');
            $table->date('fecha_modificacion')->nullable();
            $table->timestamps();
            
            // Índices para mejorar rendimiento
            $table->index('estado');
            $table->index('fecha_registro');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('clientes');
    }
};
