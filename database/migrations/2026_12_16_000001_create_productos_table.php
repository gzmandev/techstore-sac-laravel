<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Crea la tabla de productos del inventario de TechStore S.A.C.
     */
    public function up(): void
    {
        Schema::create('productos', function (Blueprint $table) {
            $table->id();
            $table->string('codigo')->unique();          // código interno, no se repite
            $table->string('nombre');
            $table->string('categoria');
            $table->decimal('precio', 10, 2);            // precio unitario en soles
            $table->integer('stock')->default(0);        // unidades disponibles
            $table->enum('estado', ['Activo', 'Inactivo'])->default('Activo');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('productos');
    }
};
