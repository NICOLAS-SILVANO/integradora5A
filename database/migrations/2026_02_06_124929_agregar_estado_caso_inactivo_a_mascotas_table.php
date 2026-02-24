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
        Schema::table('mascotas', function (Blueprint $table) {
            // Modificar el enum de estado_caso para incluir 'inactivo'
            $table->enum('estado_caso', ['inactivo', 'activo', 'resuelto', 'cerrado'])->default('inactivo')->change();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('mascotas', function (Blueprint $table) {
            // Revertir al enum original
            $table->enum('estado_caso', ['activo', 'resuelto', 'cerrado'])->default('activo')->change();
        });
    }
};
