<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Ejecuta la migración para crear la tabla pivote de favoritos.
     */
    public function up(): void
    {
        Schema::create('producto_user', function (Blueprint $table) {
            $table->id();

            // ID del Usuario (FK)
            // Si el usuario se elimina, se borran sus favoritos automáticamente
            $table->foreignId('user_id')
                  ->constrained()
                  ->onDelete('cascade');

            // ID del Producto (FK) 
            // Si el producto se elimina, se quita de la lista de todos
            $table->foreignId('producto_id')
                  ->constrained()
                  ->onDelete('cascade');

            $table->timestamps();
        });
    }

    /**
     * Revierte la migración eliminando la tabla.
     */
    public function down(): void
    {
        Schema::dropIfExists('producto_user');
    }
};
