<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class MascotaResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'nombre' => $this->nombre,
            'tipo' => $this->especie?->value,
            'raza' => $this->raza,
            'color_primario' => $this->color_primario,
            'color_secundario' => $this->color_secundario,
            'sexo' => $this->sexo?->value,
            'edad' => $this->edad?->value,
            'tamaño' => $this->tamaño?->value,
            'peso_aproximado' => $this->peso_aproximado,
            'descripcion' => $this->descripcion,
            'tiene_collar' => $this->tiene_collar,
            'descripcion_collar' => $this->descripcion_collar,
            'foto_principal' => $this->foto_principal ? asset('storage/'.$this->foto_principal) : null,
        ];
    }
}
