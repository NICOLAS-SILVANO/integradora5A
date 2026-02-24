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
            $table->boolean('terminos_aceptados')->default(false)->after('contrasena');
            $table->timestamp('terminos_aceptados_en')->nullable()->after('terminos_aceptados');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('usuarios', function (Blueprint $table) {
            $table->dropColumn(['terminos_aceptados', 'terminos_aceptados_en']);
        });
    }
};
