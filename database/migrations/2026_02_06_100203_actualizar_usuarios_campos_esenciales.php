<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Ejecutar las migraciones.
     * Agrega campos esenciales a la tabla usuarios.
     */
    public function up(): void
    {
        Schema::table('usuarios', function (Blueprint $table) {
            // Tipo de usuario (DESPUÉS de remember_token)
            $table->enum('tipo_usuario', ['normal', 'comercial', 'administrador'])
                ->default('normal')
                ->after('remember_token');

            // Biografía (DESPUÉS de tipo_usuario)
            $table->text('biografia')->nullable()->after('tipo_usuario');

            // Razón de suspensión (DESPUÉS de suspendido_en)
            $table->text('razon_suspension')->nullable()->after('suspendido_en');

            // Índices para optimizar consultas
            $table->index('tipo_usuario', 'idx_tipo_usuario');
            $table->index('eliminado_en', 'idx_eliminado');
        });
    }

    /**
     * Revertir las migraciones.
     */
    public function down(): void
    {
        Schema::table('usuarios', function (Blueprint $table) {
            // Eliminar índices
            $table->dropIndex('idx_tipo_usuario');
            $table->dropIndex('idx_eliminado');

            // Eliminar columnas
            $table->dropColumn([
                'tipo_usuario',
                'biografia',
                'razon_suspension',
            ]);
        });
    }
};
