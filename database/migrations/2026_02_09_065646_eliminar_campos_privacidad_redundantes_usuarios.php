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
        Schema::table('usuarios', function (Blueprint $table) {
            // Eliminar campos redundantes de privacidad
            // terminos_aceptados + terminos_aceptados_en ahora significan "aceptó TODO"
            $table->dropColumn(['acepto_privacidad', 'fecha_aceptacion_privacidad']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('usuarios', function (Blueprint $table) {
            // Restaurar campos si es necesario
            $table->boolean('acepto_privacidad')->default(false)->after('terminos_aceptados_en');
            $table->timestamp('fecha_aceptacion_privacidad')->nullable()->after('acepto_privacidad');
        });
    }
};
