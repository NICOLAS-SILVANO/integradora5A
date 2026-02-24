<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class FotoReportePerdida extends Model
{
    use HasFactory;

    /**
     * Nombre de la tabla
     */
    protected $table = 'fotos_reportes_perdidas';

    /**
     * Indica si el modelo debe registrar timestamps.
     * Solo usa created_at, no updated_at
     */
    public $timestamps = false;

    /**
     * Atributos asignables en masa
     */
    protected $fillable = [
        'reporte_perdida_id',
        'ruta_foto',
        'descripcion_foto',
    ];

    /**
     * Atributos que deben ser casteados
     */
    protected function casts(): array
    {
        return [
            'created_at' => 'datetime',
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
     * Obtener URL completa de la foto
     */
    public function getFotoUrlAttribute(): string
    {
        return asset('storage/'.$this->ruta_foto);
    }

    /**
     * Boot del modelo para agregar created_at automáticamente
     */
    protected static function boot()
    {
        parent::boot();

        static::creating(function ($model) {
            $model->created_at = now();
        });
    }
}
