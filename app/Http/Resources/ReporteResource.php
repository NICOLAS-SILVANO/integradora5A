<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class ReporteResource extends JsonResource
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
            'mascota' => new MascotaResource($this->whenLoaded('mascota')),
            'fecha_perdida' => $this->fecha_perdida?->format('Y-m-d'),
            'hora_aproximada' => $this->hora_aproximada,
            'ubicacion_perdida' => $this->ubicacion_perdida,
            'latitud' => $this->latitud,
            'longitud' => $this->longitud,
            'descripcion_momento' => $this->descripcion_momento,
            'circunstancias_especiales' => $this->circunstancias_especiales,
            'estado_reporte' => $this->estado_reporte,
            'es_publico' => $this->es_publico,
            'ofrece_recompensa' => $this->ofrece_recompensa,
            'monto_recompensa' => $this->monto_recompensa,
            'telefono_contacto_emergencia' => $this->telefono_contacto_emergencia,
            'email_contacto_emergencia' => $this->email_contacto_emergencia,
            'fotos' => $this->whenLoaded('fotos', function () {
                return $this->fotos->map(function ($foto) {
                    return [
                        'id' => $foto->id,
                        'url' => asset('storage/'.$foto->ruta_foto),
                        'es_principal' => $foto->es_principal,
                    ];
                });
            }),
            'total_avistamientos' => $this->whenCounted('avistamientos'),
            'ultimo_avistamiento' => $this->whenLoaded('ultimoAvistamiento', function () {
                return $this->ultimoAvistamiento ? [
                    'fecha' => $this->ultimoAvistamiento->fecha_avistamiento?->format('Y-m-d'),
                    'ubicacion' => $this->ultimoAvistamiento->ubicacion_avistamiento,
                ] : null;
            }),
            'fecha_creacion' => $this->created_at?->format('Y-m-d H:i:s'),
            'fecha_actualizacion' => $this->updated_at?->format('Y-m-d H:i:s'),
        ];
    }
}
