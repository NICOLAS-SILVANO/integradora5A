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
        Schema::create('mascotas', function (Blueprint $table) {
            $table->id();

            // Relación con usuario (dueño o reportante)
            $table->unsignedBigInteger('usuario_id');
            $table->foreign('usuario_id')->references('id_usuario')->on('usuarios')->onDelete('cascade');

            // Datos básicos de la mascota
            $table->string('nombre', 100);
            $table->enum('tipo', ['perro', 'gato', 'otro'])->default('perro');
            $table->string('raza', 100)->nullable();
            $table->string('color_primario', 50);
            $table->string('color_secundario', 50)->nullable();
            $table->enum('sexo', ['macho', 'hembra', 'desconocido'])->default('desconocido');
            $table->string('edad_aproximada', 50)->nullable(); // "2 años", "cachorro", "adulto"
            $table->string('tamano', 50)->nullable(); // pequeño, mediano, grande

            // Estado del caso
            $table->enum('estado', ['perdida', 'encontrada', 'adoptado', 'fallecida'])->default('perdida');
            $table->enum('estado_caso', ['activo', 'resuelto', 'cerrado'])->default('activo');

            // Descripción e información adicional
            $table->text('descripcion')->nullable();
            $table->text('circunstancias')->nullable(); // Cómo se perdió/encontró

            // Foto principal
            $table->string('foto_principal')->nullable();

            // Ubicación
            $table->string('ultima_ubicacion_conocida')->nullable();
            $table->decimal('latitud', 10, 7)->nullable();
            $table->decimal('longitud', 10, 7)->nullable();
            $table->string('ciudad', 100)->nullable();
            $table->string('estado_provincia', 100)->nullable();

            // Fechas importantes
            $table->date('fecha_perdida_encontrada')->nullable();
            $table->date('fecha_resolucion')->nullable(); // Cuando se resuelve el caso

            // Información de contacto (puede diferir del usuario)
            $table->string('telefono_contacto', 20)->nullable();
            $table->string('email_contacto')->nullable();

            // Visibilidad y moderación
            $table->boolean('visible')->default(true);
            $table->boolean('verificado')->default(false); // Verificado por admin

            $table->timestamps();
            $table->softDeletes();

            // Índices para búsquedas
            $table->index('usuario_id');
            $table->index('estado');
            $table->index('estado_caso');
            $table->index('tipo');
            $table->index(['latitud', 'longitud']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('mascotas');
    }
};
