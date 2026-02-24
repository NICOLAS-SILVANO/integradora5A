<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        // Convertir valores antiguos de edad a los nuevos valores del enum
        $mascotas = DB::table('mascotas')->whereNotNull('edad')->get();

        foreach ($mascotas as $mascota) {
            $edadAntigua = strtolower($mascota->edad);
            $edadNueva = $this->convertirEdad($edadAntigua);

            DB::table('mascotas')
                ->where('id', $mascota->id)
                ->update(['edad' => $edadNueva]);
        }
    }

    /**
     * Convertir valor antiguo de edad al formato enum.
     */
    private function convertirEdad(string $edadAntigua): string
    {
        // Si ya es un valor válido del enum, dejarlo como está
        if (in_array($edadAntigua, ['cachorro', 'joven', 'adulto', 'senior'])) {
            return $edadAntigua;
        }

        // Detectar cachorro (menos de 1 año o contiene "mes" o "cachorro")
        if (
            str_contains($edadAntigua, 'cachorro') ||
            str_contains($edadAntigua, 'mes') ||
            str_contains($edadAntigua, 'semana') ||
            preg_match('/\d+\s*mes/i', $edadAntigua)
        ) {
            return 'cachorro';
        }

        // Detectar senior (más de 8 años o contiene "senior")
        if (
            str_contains($edadAntigua, 'senior') ||
            preg_match('/([9-9]|[1-9]\d+)\s*año/i', $edadAntigua)
        ) {
            return 'senior';
        }

        // Detectar joven (1-3 años)
        if (
            str_contains($edadAntigua, 'joven') ||
            preg_match('/[1-3]\s*año/i', $edadAntigua)
        ) {
            return 'joven';
        }

        // Detectar adulto (3-8 años)
        if (
            str_contains($edadAntigua, 'adulto') ||
            preg_match('/[4-8]\s*año/i', $edadAntigua)
        ) {
            return 'adulto';
        }

        // Por defecto, asignar "adulto" si no se pudo determinar
        return 'adulto';
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        // No hay reversión necesaria, los datos ya están convertidos
    }
};
