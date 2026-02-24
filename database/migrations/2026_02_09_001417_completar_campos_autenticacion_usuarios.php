<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Completar campos de autenticación y privacidad en la tabla usuarios.
     */
    public function up(): void
    {
        Schema::table('usuarios', function (Blueprint $table) {
            // Estado de la cuenta
            $table->enum('estado', ['activo', 'suspendido', 'inactivo'])
                ->default('activo')
                ->after('tipo_usuario');

            // Proveedor de autenticación (OAuth)
            $table->enum('proveedor', ['local', 'google', 'facebook'])
                ->default('local')
                ->after('id_facebook');

            $table->string('proveedor_id', 100)->nullable()->after('proveedor');
            $table->text('proveedor_token')->nullable()->after('proveedor_id');

            // Política de privacidad
            $table->boolean('acepto_privacidad')->default(false)->after('terminos_aceptados_en');
            $table->timestamp('fecha_aceptacion_privacidad')->nullable()->after('acepto_privacidad');

            // Último acceso
            $table->timestamp('ultimo_acceso')->nullable()->after('correo_verificado_en');

            // Índices para optimizar consultas
            $table->index('estado');
            $table->index('proveedor');
            $table->index(['correo_electronico', 'proveedor']);
        });
    }

    /**
     * Revertir las migraciones.
     */
    public function down(): void
    {
        Schema::table('usuarios', function (Blueprint $table) {
            $table->dropIndex(['usuarios_estado_index']);
            $table->dropIndex(['usuarios_proveedor_index']);
            $table->dropIndex(['usuarios_correo_electronico_proveedor_index']);

            $table->dropColumn([
                'estado',
                'proveedor',
                'proveedor_id',
                'proveedor_token',
                'acepto_privacidad',
                'fecha_aceptacion_privacidad',
                'ultimo_acceso',
            ]);
        });
    }
};
