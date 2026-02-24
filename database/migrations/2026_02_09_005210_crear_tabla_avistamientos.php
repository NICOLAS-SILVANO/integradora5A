<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Crear tabla para avistamientos reportados por usuarios.
     * Permite a cualquier usuario reportar que vio una mascota perdida.
     */
    public function up(): void
    {
        Schema::create('avistamientos', function (Blueprint $table) {
            $table->id();

            // Relaciones
            $table->foreignId('reporte_perdida_id')
                ->constrained('reportes_perdidas')
                ->cascadeOnDelete();

            $table->foreignId('usuario_id')
                ->nullable()
                ->constrained('usuarios', 'id_usuario')
                ->nullOnDelete()
                ->comment('Usuario que reporta, puede ser null si no tiene cuenta');

            // Datos del reportante (si no tiene cuenta)
            $table->string('nombre_reportante', 100)->nullable();
            $table->string('telefono_reportante', 20)->nullable();

            // Datos del avistamiento
            $table->date('fecha_avistamiento');
            $table->time('hora_aproximada')->nullable();
            $table->string('ubicacion_avistamiento');
            $table->decimal('latitud', 10, 8)->nullable();
            $table->decimal('longitud', 11, 8)->nullable();
            $table->text('descripcion_avistamiento')
                ->comment('Descripción de lo que vio');

            // Foto opcional del avistamiento
            $table->string('foto_avistamiento')->nullable();

            // Verificación
            $table->boolean('verificado')->default(false)
                ->comment('Verificado por el dueño o admin');

            $table->timestamps();

            // Índices
            $table->index('reporte_perdida_id');
            $table->index('usuario_id');
            $table->index('fecha_avistamiento');
            $table->index(['latitud', 'longitud']);
        });
    }

    /**
     * Revertir las migraciones.
     */
    public function down(): void
    {
        Schema::dropIfExists('avistamientos');
    }
};
