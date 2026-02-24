<?php

namespace App\Models;

use App\Enums\BusinessType;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\SoftDeletes;

class PerfilComercial extends Model
{
    use HasFactory, SoftDeletes;

    /**
     * La tabla asociada con el modelo.
     *
     * @var string
     */
    protected $table = 'perfiles_comerciales';

    /**
     * Los atributos que son asignables en masa.
     *
     * @var list<string>
     */
    protected $fillable = [
        'usuario_id',
        'nombre_comercial',
        'tipo_negocio',
        'rfc_ruc_nit',
        'telefono_negocio',
        'email_negocio',
        'descripcion_negocio',
        'logo_negocio',
        'direccion_completa',
        'ciudad',
        'estado',
        'pais',
        'latitud',
        'longitud',
        'horarios_atencion',
        'facebook_url',
        'instagram_url',
        'sitio_web',
        'whatsapp',
        'esta_verificado',
        'fecha_verificacion',
        'verificado_por',
    ];

    /**
     * Los atributos que deberían ser casteados.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'tipo_negocio' => BusinessType::class,
            'latitud' => 'float',
            'longitud' => 'float',
            'horarios_atencion' => 'array',
            'esta_verificado' => 'boolean',
            'fecha_verificacion' => 'datetime',
        ];
    }

    /**
     * Relación: El perfil comercial pertenece a un usuario.
     */
    public function usuario(): BelongsTo
    {
        return $this->belongsTo(Usuario::class, 'usuario_id', 'id_usuario');
    }

    /**
     * Relación: El perfil fue verificado por un administrador.
     */
    public function verificador(): BelongsTo
    {
        return $this->belongsTo(Usuario::class, 'verificado_por', 'id_usuario');
    }

    /**
     * Verificar el perfil comercial.
     */
    public function verificar(int $adminId): void
    {
        $this->update([
            'esta_verificado' => true,
            'fecha_verificacion' => now(),
            'verificado_por' => $adminId,
        ]);
    }

    /**
     * Rechazar la verificación del perfil.
     */
    public function rechazarVerificacion(): void
    {
        $this->update([
            'esta_verificado' => false,
            'fecha_verificacion' => null,
            'verificado_por' => null,
        ]);
    }

    /**
     * Scope para filtrar solo perfiles verificados.
     */
    public function scopeVerificados($query)
    {
        return $query->where('esta_verificado', true);
    }

    /**
     * Scope para filtrar por tipo de negocio.
     */
    public function scopeTipoNegocio($query, BusinessType $tipo)
    {
        return $query->where('tipo_negocio', $tipo);
    }

    /**
     * Scope para buscar negocios cerca de una ubicación.
     */
    public function scopeCercaDe($query, float $latitud, float $longitud, float $radiusKm = 10)
    {
        // Fórmula Haversine simplificada para calcular distancia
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
     * Obtener la URL completa del logo.
     */
    public function getLogoUrlAttribute(): ?string
    {
        if ($this->logo_negocio) {
            return asset('storage/'.$this->logo_negocio);
        }

        return null;
    }

    /**
     * Verificar si el negocio tiene ubicación geográfica.
     */
    public function tieneUbicacion(): bool
    {
        return $this->latitud !== null && $this->longitud !== null;
    }

    /**
     * Obtener el horario de un día específico.
     */
    public function horarioDia(string $dia): ?string
    {
        return $this->horarios_atencion[$dia] ?? null;
    }

    /**
     * Verificar si está abierto hoy.
     */
    public function estaAbiertoHoy(): bool
    {
        $dia = strtolower(now()->locale('es')->dayName);
        $horario = $this->horarioDia($dia);

        return $horario !== null && $horario !== 'cerrado';
    }
}
