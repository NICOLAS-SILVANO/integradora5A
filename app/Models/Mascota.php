<?php

namespace App\Models;

use App\Enums\EdadMascota;
use App\Enums\EspecieMascota;
use App\Enums\SexoMascota;
use App\Enums\TamanoMascota;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;

class Mascota extends Model
{
    use HasFactory, SoftDeletes;

    /**
     * Nombre de la tabla
     */
    protected $table = 'mascotas';

    /**
     * Atributos asignables en masa
     */
    protected $fillable = [
        'usuario_id',
        'nombre',
        'especie',
        'raza',
        'color_primario',
        'color_secundario',
        'sexo',
        'edad',
        'tamaño',
        'peso_aproximado',
        'estado_actual',
        'descripcion',
        'tiene_collar',
        'descripcion_collar',
        'foto_principal',
    ];

    /**
     * Atributos que deben ser casteados
     */
    protected function casts(): array
    {
        return [
            'visible' => 'boolean',
            'verificado' => 'boolean',
            'galeria_fotos' => 'array',
            'fecha_perdida_encontrada' => 'date',
            'fecha_resolucion' => 'date',
            'recompensa' => 'decimal:2',
            'latitud' => 'decimal:7',
            'longitud' => 'decimal:7',
            'especie' => EspecieMascota::class,
            'sexo' => SexoMascota::class,
            'edad' => EdadMascota::class,
            'tamaño' => TamanoMascota::class,
        ];
    }

    /**
     * Relación con Usuario (dueño)
     */
    public function usuario(): BelongsTo
    {
        return $this->belongsTo(Usuario::class, 'usuario_id', 'id_usuario');
    }

    /**
     * Relación con Reportes de Pérdida (historial)
     */
    public function reportesPerdidas(): HasMany
    {
        return $this->hasMany(ReportePerdida::class);
    }

    /**
     * Obtener el reporte activo actual (si existe)
     */
    public function reporteActivo(): ?ReportePerdida
    {
        return $this->reportesPerdidas()
            ->where('estado_reporte', 'activo')
            ->latest()
            ->first();
    }

    /**
     * Scope para mascotas perdidas actualmente
     */
    public function scopePerdidas($query)
    {
        return $query->where('estado', 'perdida');
    }

    /**
     * Scope para mascotas encontradas
     */
    public function scopeEncontradas($query)
    {
        return $query->where('estado', 'encontrada');
    }

    /**
     * Scope por tipo de mascota
     */
    public function scopeTipo($query, string $tipo)
    {
        return $query->where('tipo', $tipo);
    }

    /**
     * Scope para casos activos
     */
    public function scopeCasoActivo($query)
    {
        return $query->where('estado_caso', 'activo');
    }

    /**
     * Verificar si la mascota está perdida actualmente
     */
    public function estaPerdida(): bool
    {
        return $this->estado_actual === 'perdida';
    }

    /**
     * Verificar si fue encontrada
     */
    public function fueEncontrada(): bool
    {
        return $this->estado_actual === 'encontrada';
    }

    /**
     * Verificar si el caso está activo
     */
    public function casoActivo(): bool
    {
        return $this->estado_caso === 'activo';
    }

    /**
     * Marcar como perdida (al crear un reporte)
     */
    public function marcarComoPerdida(): void
    {
        $this->update(['estado_actual' => 'perdida']);
    }

    /**
     * Marcar como encontrada
     */
    public function marcarComoEncontrada(): void
    {
        $this->update(['estado_actual' => 'encontrada']);
    }

    /**
     * Marcar como registrada (recuperada)
     */
    public function marcarComoRegistrada(): void
    {
        $this->update(['estado_actual' => 'registrada']);
    }

    /**
     * Verificar si está registrada (estado normal)
     */
    public function estaRegistrada(): bool
    {
        return $this->estado_actual === 'registrada';
    }

    /**
     * Obtener URL completa de la foto principal
     */
    public function getFotoUrlAttribute(): ?string
    {
        if ($this->foto_principal) {
            return asset('storage/'.$this->foto_principal);
        }

        return null;
    }

    /**
     * Obtener nombre completo con descripción
     */
    public function getNombreCompletoAttribute(): string
    {
        $descripcion = ucfirst($this->tipo);
        if ($this->edad_aproximada) {
            $descripcion .= ", {$this->edad_aproximada}";
        }

        return "{$this->nombre} ({$descripcion})";
    }

    /**
     * Obtener icono según tipo de mascota
     */
    public function getIconoTipoAttribute(): string
    {
        return match ($this->tipo) {
            'perro' => '🐕',
            'gato' => '🐈',
            default => '🐾',
        };
    }
}
