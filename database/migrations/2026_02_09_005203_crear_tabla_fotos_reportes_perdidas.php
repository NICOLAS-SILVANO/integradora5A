<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Crear tabla para galería de fotos de reportes de pérdida.
     * Permite hasta 4 fotos por reporte con minicarrusel.
     */
    public function up(): void
    {
        Schema::create('fotos_reportes_perdidas', function (Blueprint $table) {
            $table->id();

            // Relación con reporte
            $table->foreignId('reporte_perdida_id')
                ->constrained('reportes_perdidas')
                ->cascadeOnDelete();

            // Datos de la foto
            $table->string('ruta_foto');
            $table->string('descripcion_foto')->nullable()
                ->comment('Descripción opcional de la foto');

            $table->timestamp('created_at')->useCurrent();

            // Índice
            $table->index('reporte_perdida_id');
        });
    }

    /**
     * Revertir las migraciones.
     */
    public function down(): void
    {
        Schema::dropIfExists('fotos_reportes_perdidas');
    }
};
