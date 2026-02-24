<?php

namespace App\Models;

use App\Enums\EstadoReporte;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;

class ReportePerdida extends Model
{
    use HasFactory, SoftDeletes;

    /**
     * Nombre de la tabla
     */
    protected $table = 'reportes_perdidas';

    /**
     * Atributos asignables en masa
     */
    protected $fillable = [
        'mascota_id',
        'usuario_id',
        'fecha_perdida',
        'ultima_ubicacion_vista',
        'latitud',
        'longitud',
        'ciudad',
        'estado',
        'descripcion_momento',
        'ofrece_recompensa',
        'monto_recompensa',
        'metodo_pago_recompensa',
        'telefono_contacto_emergencia',
        'email_contacto_emergencia',
        'estado_reporte',
        'fecha_resolucion',
        'descripcion_resolucion',
        'es_publico',
        'verificado_por_admin',
    ];
    protected static function booted(){
        static::addGlobalScope('with_mascota', function ($query) {
            $query->whereHas('mascota');
        });
    }

    /**
     * Atributos que deben ser casteados
     */
    protected function casts(): array
    {
        return [
            'fecha_perdida' => 'date',
            'latitud' => 'float',
            'longitud' => 'float',
            'ofrece_recompensa' => 'boolean',
            'monto_recompensa' => 'decimal:2',
            'estado_reporte' => EstadoReporte::class,
            'fecha_resolucion' => 'datetime',
            'es_publico' => 'boolean',
            'verificado_por_admin' => 'boolean',
        ];
    }

    /**
     * Relación con Mascota
     */
    public function mascota(): BelongsTo
    {
        return $this->belongsTo(Mascota::class);
    }

    /**
     * Relación con Usuario (quien reporta)
     */
    public function usuario(): BelongsTo
    {
        return $this->belongsTo(Usuario::class, 'usuario_id', 'id_usuario');
    }

    /**
     * Relación con Fotos del Reporte (hasta 4 fotos)
     */
    public function fotos(): HasMany
    {
        return $this->hasMany(FotoReportePerdida::class);
    }

    /**
     * Relación con Avistamientos
     */
    public function avistamientos(): HasMany
    {
        return $this->hasMany(Avistamiento::class);
    }

    /**
     * Relación con el último avistamiento verificado
     */
    public function ultimoAvistamiento()
    {
        return $this->hasOne(Avistamiento::class)
            ->where('verificado', true)
            ->latest('fecha_avistamiento')
            ->latest('created_at');
    }

    /**
     * Scope para reportes activos
     */
    public function scopeActivos($query)
    {
        return $query->where('estado_reporte', EstadoReporte::Activo);
    }

    /**
     * Scope para reportes públicos
     */
    public function scopePublicos($query)
    {
        return $query->where('es_publico', true);
    }

    /**
     * Scope para reportes verificados por admin
     */
    public function scopeVerificados($query)
    {
        return $query->where('verificado_por_admin', true);
    }

    /**
     * Scope para buscar reportes cerca de una ubicación
     */
    public function scopeCercaDe($query, float $latitud, float $longitud, float $radiusKm = 10)
    {
        $earthRadiusKm = 6371;

        return $query->selectRaw("
            *,
            (
                {$earthRadiusKm} * acos(
                    cos(radians(?)) *
                    cos(radians(latitud)) *
                    cos(radians(longitud) - radians(?)) +
                    sin(radians(?)) *
                    sin(radians(latitud))
                )
            ) AS distancia_km
        ", [$latitud, $longitud, $latitud])
            ->having('distancia_km', '<=', $radiusKm)
            ->orderBy('distancia_km');
    }

    /**
     * Marcar como resuelto
     */
    public function marcarComoResuelto(?string $descripcion = null): void
    {
        $this->update([
            'estado_reporte' => EstadoReporte::Resuelto,
            'fecha_resolucion' => now(),
            'descripcion_resolucion' => $descripcion,
        ]);

        // Cambiar estado de la mascota
        $this->mascota->marcarComoEncontrada();
    }

    /**
     * Cerrar reporte
     */
    public function cerrar(): void
    {
        $this->update([
            'estado_reporte' => EstadoReporte::Cerrado,
            'fecha_resolucion' => now(),
        ]);
    }

    /**
     * Cancelar reporte
     */
    public function cancelar(): void
    {
        $this->update([
            'estado_reporte' => EstadoReporte::Cancelado,
        ]);
    }

    /**
     * Verificar si está activo
     */
    public function estaActivo(): bool
    {
        return $this->estado_reporte === EstadoReporte::Activo;
    }

    /**
     * Obtener teléfono enmascarado (para privacidad)
     */
    public function getTelefonoEnmascaradoAttribute(): string
    {
        $telefono = $this->telefono_contacto_emergencia;
        $longitud = strlen($telefono);

        if ($longitud <= 4) {
            return $telefono;
        }

        return substr($telefono, 0, 3).str_repeat('*', $longitud - 6).substr($telefono, -3);
    }

    /**
     * Obtener email enmascarado
     */
    public function getEmailEnmascaradoAttribute(): ?string
    {
        if (! $this->email_contacto_emergencia) {
            return null;
        }

        $email = $this->email_contacto_emergencia;
        [$usuario, $dominio] = explode('@', $email);

        return substr($usuario, 0, 2).'***@'.$dominio;
    }

    /**
     * Verificar si tiene ubicación
     */
    public function tieneUbicacion(): bool
    {
        return $this->latitud !== null && $this->longitud !== null;
    }

    /**
     * Obtener total de avistamientos
     */
    public function getTotalAvistamientosAttribute(): int
    {
        return $this->avistamientos()->count();
    }

    /**
     * Obtener ubicación formateada para mostrar
     */
    public function getUbicacionPerdidaAttribute(): ?string
    {
        $partes = array_filter([
            $this->ultima_ubicacion_vista,
            $this->ciudad,
            $this->estado,
        ]);

        return !empty($partes) ? implode(', ', $partes) : null;
    }
}
