<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class AvistamientoResource extends JsonResource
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
            'reporte_perdida_id' => $this->reporte_perdida_id,
            'nombre_reportante' => $this->nombre_reportante,
            'telefono_reportante' => $this->telefono_reportante,
            'fecha_avistamiento' => $this->fecha_avistamiento?->format('Y-m-d'),
            'hora_aproximada' => $this->hora_aproximada?->format('H:i'),
            'ubicacion_avistamiento' => $this->ubicacion_avistamiento,
            'latitud' => $this->latitud,
            'longitud' => $this->longitud,
            'descripcion_avistamiento' => $this->descripcion_avistamiento,
            'foto_avistamiento' => $this->foto_avistamiento ? asset('storage/'.$this->foto_avistamiento) : null,
            'verificado' => $this->verificado,
            'fecha_creacion' => $this->created_at?->format('Y-m-d H:i:s'),
        ];
    }
}
