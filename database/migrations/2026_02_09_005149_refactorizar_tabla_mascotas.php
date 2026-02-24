<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Refactorizar tabla mascotas para perfil permanente de mascota.
     */
    public function up(): void
    {
        Schema::table('mascotas', function (Blueprint $table) {
            // Eliminar columnas que ya no necesitamos
            $table->dropColumn([
                'estado_caso',
                'circunstancias',
                'ultima_ubicacion_conocida',
                'latitud',
                'longitud',
                'ciudad',
                'estado_provincia',
                'fecha_perdida_encontrada',
                'fecha_resolucion',
                'telefono_contacto',
                'email_contacto',
                'visible',
                'verificado',
                'recompensa',
                'historial_clinico',
                'conductas',
                'senias_particulares',
                'galeria_fotos',
            ]);

            // Modificar columnas existentes
            $table->enum('tipo', ['perro', 'gato', 'otro'])->default('perro')->change();
            $table->enum('estado', ['registrada', 'perdida', 'encontrada'])->default('registrada')->change();

            // Renombrar columnas para claridad
            $table->renameColumn('tipo', 'especie');
            $table->renameColumn('edad_aproximada', 'edad');
            $table->renameColumn('tamano', 'tamaño');

            // Modificar tabla para usar enums mejorados
            $table->string('peso_aproximado', 20)->nullable()->after('tamaño');
            $table->boolean('tiene_collar')->default(false)->after('descripcion');
            $table->string('descripcion_collar')->nullable()->after('tiene_collar');

            // Renombrar estado a estado_actual para mayor claridad
            $table->renameColumn('estado', 'estado_actual');
        });
    }

    /**
     * Revertir las migraciones.
     */
    public function down(): void
    {
        Schema::table('mascotas', function (Blueprint $table) {
            // Revertir cambios
            $table->renameColumn('especie', 'tipo');
            $table->renameColumn('edad', 'edad_aproximada');
            $table->renameColumn('tamaño', 'tamano');
            $table->renameColumn('estado_actual', 'estado');

            $table->dropColumn([
                'peso_aproximado',
                'tiene_collar',
                'descripcion_collar',
            ]);

            // Re-agregar columnas eliminadas
            $table->enum('estado_caso', ['activo', 'resuelto', 'cerrado'])->default('activo');
            $table->text('circunstancias')->nullable();
            $table->string('ultima_ubicacion_conocida')->nullable();
            $table->decimal('latitud', 10, 7)->nullable();
            $table->decimal('longitud', 10, 7)->nullable();
            $table->string('ciudad', 100)->nullable();
            $table->string('estado_provincia', 100)->nullable();
            $table->date('fecha_perdida_encontrada')->nullable();
            $table->date('fecha_resolucion')->nullable();
            $table->string('telefono_contacto', 20)->nullable();
            $table->string('email_contacto')->nullable();
            $table->boolean('visible')->default(true);
            $table->boolean('verificado')->default(false);
            $table->decimal('recompensa', 10, 2)->nullable();
            $table->text('historial_clinico')->nullable();
            $table->text('conductas')->nullable();
            $table->text('senias_particulares')->nullable();
            $table->json('galeria_fotos')->nullable();
        });
    }
};
