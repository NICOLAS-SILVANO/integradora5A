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
        // Convertir valores de todos los campos que usan enums
        $mascotas = DB::table('mascotas')->get();

        foreach ($mascotas as $mascota) {
            $updates = [];

            // Convertir tamaño: "pequeño" → "pequeno"
            if ($mascota->tamaño) {
                $tamanoNormalizado = $this->convertirTamano($mascota->tamaño);
                if ($tamanoNormalizado !== $mascota->tamaño) {
                    $updates['tamaño'] = $tamanoNormalizado;
                }
            }

            // Normalizar especie (perro, gato, otro)
            if ($mascota->especie) {
                $especieNormalizada = $this->convertirEspecie($mascota->especie);
                if ($especieNormalizada !== $mascota->especie) {
                    $updates['especie'] = $especieNormalizada;
                }
            }

            // Normalizar sexo (macho, hembra, desconocido)
            if ($mascota->sexo) {
                $sexoNormalizado = $this->convertirSexo($mascota->sexo);
                if ($sexoNormalizado !== $mascota->sexo) {
                    $updates['sexo'] = $sexoNormalizado;
                }
            }

            // Aplicar actualizaciones si hay cambios
            if (! empty($updates)) {
                DB::table('mascotas')
                    ->where('id', $mascota->id)
                    ->update($updates);
            }
        }
    }

    /**
     * Convertir tamaño a formato enum (sin tilde).
     */
    private function convertirTamano(string $tamano): string
    {
        $tamanoLower = strtolower($tamano);

        return match ($tamanoLower) {
            'pequeño', 'pequeno', 'chico', 'small' => 'pequeno',
            'mediano', 'medio', 'medium' => 'mediano',
            'grande', 'big', 'large' => 'grande',
            default => 'mediano', // valor por defecto
        };
    }

    /**
     * Convertir especie a formato enum.
     */
    private function convertirEspecie(string $especie): string
    {
        $especieLower = strtolower($especie);

        return match ($especieLower) {
            'perro', 'dog', 'canino' => 'perro',
            'gato', 'cat', 'felino' => 'gato',
            default => 'otro',
        };
    }

    /**
     * Convertir sexo a formato enum.
     */
    private function convertirSexo(string $sexo): string
    {
        $sexoLower = strtolower($sexo);

        return match ($sexoLower) {
            'macho', 'male', 'm' => 'macho',
            'hembra', 'female', 'f' => 'hembra',
            default => 'desconocido',
        };
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        // No hay reversión necesaria, los datos ya están convertidos
    }
};
