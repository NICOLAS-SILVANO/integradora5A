<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Avistamiento extends Model
{
    use HasFactory;

    /**
     * Nombre de la tabla
     */
    protected $table = 'avistamientos';

    /**
     * Atributos asignables en masa
     */
    protected $fillable = [
        'reporte_perdida_id',
        'usuario_id',
        'nombre_reportante',
        'telefono_reportante',
        'fecha_avistamiento',
        'hora_aproximada',
        'ubicacion_avistamiento',
        'latitud',
        'longitud',
        'descripcion_avistamiento',
        'foto_avistamiento',
        'verificado',
    ];

    /**
     * Atributos que deben ser casteados
     */
    protected function casts(): array
    {
        return [
            'fecha_avistamiento' => 'date',
            'hora_aproximada' => 'datetime:H:i',
            'latitud' => 'float',
            'longitud' => 'float',
            'verificado' => 'boolean',
        ];
    }

    /**
     * Relación con Reporte de Pérdida
     */
    public function reportePerdida(): BelongsTo
    {
        return $this->belongsTo(ReportePerdida::class);
    }

    /**
     * Relación con Usuario (quien reporta el avistamiento)
     * Puede ser null si reporta alguien sin cuenta
     */
    public function usuario(): BelongsTo
    {
        return $this->belongsTo(Usuario::class, 'usuario_id', 'id_usuario');
    }

    /**
     * Scope para avistamientos verificados
     */
    public function scopeVerificados($query)
    {
        return $query->where('verificado', true);
    }

    /**
     * Scope para avistamientos pendientes
     */
    public function scopePendientes($query)
    {
        return $query->where('verificado', false);
    }

    /**
     * Verificar el avistamiento
     */
    public function verificar(): void
    {
        $this->update(['verificado' => true]);
    }

    /**
     * Obtener URL completa de la foto (si existe)
     */
    public function getFotoUrlAttribute(): ?string
    {
        if ($this->foto_avistamiento) {
            return asset('storage/'.$this->foto_avistamiento);
        }

        return null;
    }

    /**
     * Verificar si tiene ubicación GPS
     */
    public function tieneUbicacion(): bool
    {
        return $this->latitud !== null && $this->longitud !== null;
    }

    /**
     * Verificar si fue reportado por usuario registrado
     */
    public function esDeUsuarioRegistrado(): bool
    {
        return $this->usuario_id !== null;
    }

    /**
     * Obtener nombre del reportante (registrado o anónimo)
     */
    public function getNombreCompletoReportanteAttribute(): string
    {
        if ($this->esDeUsuarioRegistrado()) {
            return $this->usuario->nombres.' '.$this->usuario->apellidos;
        }

        return $this->nombre_reportante ?? 'Anónimo';
    }

    /**
     * Calcular distancia al punto de pérdida original
     */
    public function getDistanciaAlPuntoPerdidaAttribute(): ?float
    {
        if (! $this->tieneUbicacion() || ! $this->reportePerdida->tieneUbicacion()) {
            return null;
        }

        $earthRadiusKm = 6371;

        $lat1 = deg2rad($this->reportePerdida->latitud);
        $lon1 = deg2rad($this->reportePerdida->longitud);
        $lat2 = deg2rad($this->latitud);
        $lon2 = deg2rad($this->longitud);

        $deltaLat = $lat2 - $lat1;
        $deltaLon = $lon2 - $lon1;

        $a = sin($deltaLat / 2) * sin($deltaLat / 2) +
             cos($lat1) * cos($lat2) *
             sin($deltaLon / 2) * sin($deltaLon / 2);

        $c = 2 * atan2(sqrt($a), sqrt(1 - $a));

        return round($earthRadiusKm * $c, 2);
    }
}
