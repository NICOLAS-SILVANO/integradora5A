<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Crear tabla de perfiles comerciales para usuarios tipo comercial.
     */
    public function up(): void
    {
        Schema::create('perfiles_comerciales', function (Blueprint $table) {
            $table->id();

            // Relación con usuario (1:1)
            $table->foreignId('usuario_id')
                ->constrained('usuarios', 'id_usuario')
                ->cascadeOnDelete();

            // Información del negocio
            $table->string('nombre_comercial');
            $table->enum('tipo_negocio', [
                'veterinaria',
                'tienda_mascotas',
                'refugio',
                'paseador',
                'hotel_guarderia',
                'estetica_canina',
                'adiestramiento',
                'otro',
            ]);
            $table->string('rfc_ruc_nit', 50)->nullable();
            $table->string('telefono_negocio', 20)->nullable();
            $table->string('email_negocio')->nullable();
            $table->text('descripcion_negocio')->nullable();
            $table->string('logo_negocio')->nullable();

            // Ubicación física del negocio
            $table->text('direccion_completa')->nullable();
            $table->string('ciudad', 100)->nullable();
            $table->string('estado', 100)->nullable();
            $table->string('pais', 100)->default('México');
            $table->decimal('latitud', 10, 8)->nullable();
            $table->decimal('longitud', 11, 8)->nullable();

            // Horarios de atención (JSON)
            $table->json('horarios_atencion')->nullable();

            // Redes sociales y contacto
            $table->string('facebook_url')->nullable();
            $table->string('instagram_url')->nullable();
            $table->string('sitio_web')->nullable();
            $table->string('whatsapp', 20)->nullable();

            // Verificación por administrador
            $table->boolean('esta_verificado')->default(false);
            $table->timestamp('fecha_verificacion')->nullable();
            $table->foreignId('verificado_por')
                ->nullable()
                ->constrained('usuarios', 'id_usuario')
                ->nullOnDelete();

            $table->timestamps();
            $table->softDeletes();

            // Índices
            $table->unique('usuario_id');
            $table->index('tipo_negocio');
            $table->index('esta_verificado');
            $table->index(['latitud', 'longitud']);
            $table->index('ciudad');
        });
    }

    /**
     * Revertir las migraciones.
     */
    public function down(): void
    {
        Schema::dropIfExists('perfiles_comerciales');
    }
};
