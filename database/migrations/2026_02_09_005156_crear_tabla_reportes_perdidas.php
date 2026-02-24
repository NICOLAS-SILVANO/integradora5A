<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Crear tabla de reportes de pérdida de mascotas.
     */
    public function up(): void
    {
        Schema::create('reportes_perdidas', function (Blueprint $table) {
            $table->id();

            // Relaciones
            $table->foreignId('mascota_id')
                ->constrained('mascotas')
                ->cascadeOnDelete();

            $table->foreignId('usuario_id')
                ->constrained('usuarios', 'id_usuario')
                ->cascadeOnDelete();

            // Datos del incidente
            $table->date('fecha_perdida');
            $table->string('ultima_ubicacion_vista');
            $table->decimal('latitud', 10, 8)->nullable();
            $table->decimal('longitud', 11, 8)->nullable();
            $table->string('ciudad', 100);
            $table->string('estado', 100);

            // Descripción del momento
            $table->text('descripcion_momento')->nullable()
                ->comment('Qué llevaba puesto, collar, etc.');

            // Recompensa (solo informativo, no se procesa pago)
            $table->boolean('ofrece_recompensa')->default(false);
            $table->decimal('monto_recompensa', 10, 2)->nullable();

            // Contacto específico para este reporte
            $table->string('telefono_contacto_emergencia', 20);
            $table->string('email_contacto_emergencia')->nullable();

            // Estado del reporte
            $table->enum('estado_reporte', ['activo', 'resuelto', 'cerrado', 'cancelado'])
                ->default('activo');
            $table->timestamp('fecha_resolucion')->nullable();
            $table->text('descripcion_resolucion')->nullable()
                ->comment('Cómo se encontró');

            // Visibilidad (todos los reportes son públicos por defecto)
            $table->boolean('es_publico')->default(true);
            $table->boolean('verificado_por_admin')->default(false);

            $table->timestamps();
            $table->softDeletes();

            // Índices para búsquedas
            $table->index('mascota_id');
            $table->index('usuario_id');
            $table->index('estado_reporte');
            $table->index('fecha_perdida');
            $table->index(['latitud', 'longitud']);
            $table->index('ciudad');
            $table->index('es_publico');
        });
    }

    /**
     * Revertir las migraciones.
     */
    public function down(): void
    {
        Schema::dropIfExists('reportes_perdidas');
    }
};
