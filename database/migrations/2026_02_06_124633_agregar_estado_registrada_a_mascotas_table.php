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
            // Modificar el enum de estado para incluir 'registrada'
            $table->enum('estado', ['registrada', 'perdida', 'encontrada', 'adoptado', 'fallecida'])->default('registrada')->change();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('mascotas', function (Blueprint $table) {
            // Revertir al enum original
            $table->enum('estado', ['perdida', 'encontrada', 'adoptado', 'fallecida'])->default('perdida')->change();
        });
    }
};
