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
            // Cambiar estados: quitar 'registrada', dejar solo perdida, encontrada, adoptado, fallecida
            $table->enum('estado', ['perdida', 'encontrada', 'adoptado', 'fallecida'])->default('perdida')->change();

            // Campos adicionales para información detallada
            $table->decimal('recompensa', 10, 2)->nullable()->after('visible');
            $table->text('historial_clinico')->nullable()->after('descripcion');
            $table->text('conductas')->nullable()->after('historial_clinico');
            $table->text('senias_particulares')->nullable()->after('conductas');
            $table->json('galeria_fotos')->nullable()->after('foto_principal');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('mascotas', function (Blueprint $table) {
            // Revertir cambios
            $table->enum('estado', ['registrada', 'perdida', 'encontrada', 'adoptado', 'fallecida'])->default('registrada')->change();

            $table->dropColumn([
                'recompensa',
                'historial_clinico',
                'conductas',
                'senias_particulares',
                'galeria_fotos',
            ]);
        });
    }
};
