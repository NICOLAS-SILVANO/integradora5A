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
        Schema::create('usuarios', function (Blueprint $table) {
            $table->id('id_usuario');

            // Información personal obligatoria
            $table->string('nombres', 100);
            $table->string('apellidos', 100)->nullable();
            $table->string('telefono', 15)->nullable();
            $table->string('correo_electronico', 150)->unique();

            // Campos opcionales para registro social
            $table->string('contrasena')->nullable();
            $table->string('id_google', 50)->nullable()->unique();
            $table->string('id_facebook', 50)->nullable()->unique();

            // Fotos de perfil
            $table->string('foto_perfil', 255)->nullable();
            $table->string('avatar_url', 500)->nullable();

            // Control de cuenta
            $table->timestamp('correo_verificado_en')->nullable();
            $table->rememberToken();

            // Timestamps automáticos
            $table->timestamp('fecha_registro')->useCurrent();
            $table->timestamp('fecha_actualizacion')->useCurrent()->useCurrentOnUpdate();

            // Índices adicionales para búsquedas
            $table->index('correo_electronico');
            $table->index(['nombres', 'apellidos']);
        });

        Schema::create('tokens_restablecimiento_contrasena', function (Blueprint $table) {
            $table->string('correo_electronico', 150)->primary();
            $table->string('token');
            $table->timestamp('creado_en')->nullable();
        });

        Schema::create('sesiones', function (Blueprint $table) {
            $table->string('id')->primary();
            $table->foreignId('id_usuario')->nullable()->index();
            $table->string('direccion_ip', 45)->nullable();
            $table->text('agente_usuario')->nullable();
            $table->longText('datos');
            $table->integer('ultima_actividad')->index();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('usuarios');
        Schema::dropIfExists('tokens_restablecimiento_contrasena');
        Schema::dropIfExists('sesiones');
    }
};
