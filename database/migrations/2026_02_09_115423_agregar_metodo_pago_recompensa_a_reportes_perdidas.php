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
        Schema::table('reportes_perdidas', function (Blueprint $table) {
            $table->text('metodo_pago_recompensa')->nullable()->after('monto_recompensa');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('reportes_perdidas', function (Blueprint $table) {
            $table->dropColumn('metodo_pago_recompensa');
        });
    }
};
