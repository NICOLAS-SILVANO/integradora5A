<?php

namespace App\Models;

use App\Enums\AuthProvider;
use App\Enums\UserStatus;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class Usuario extends Authenticatable
{
    /** @use HasFactory<\Database\Factories\UsurioFactory> */
    use HasFactory, Notifiable, SoftDeletes;

    /**
     * La tabla asociada con el modelo.
     *
     * @var string
     */
    protected $table = 'usuarios';

    /**
     * La clave primaria asociada con la tabla.
     *
     * @var string
     */
    protected $primaryKey = 'id_usuario';

    /**
     * Los atributos que deberían usarse para timestamps.
     *
     * @var array
     */
    const CREATED_AT = 'fecha_registro';

    const UPDATED_AT = 'fecha_actualizacion';

    const DELETED_AT = 'eliminado_en';

    /**
     * Los atributos que son asignables en masa.
     *
     * @var list<string>
     */
    protected $fillable = [
        'nombres',
        'apellidos',
        'telefono',
        'correo_electronico',
        'contraseña',
        'id_google',
        'id_facebook',
        'proveedor',
        'proveedor_id',
        'proveedor_token',
        'tipo_usuario',
        'estado',
        'biografia',
        'foto_perfil',
        'avatar_url',
        'razon_suspension',
        'terminos_aceptados',
        'terminos_aceptados_en',
        'ultimo_acceso',
    ];

    /**
     * Los atributos que deberían ocultarse para la serialización.
     *
     * @var list<string>
     */
    protected $hidden = [
        'contraseña',
        'remember_token',
    ];

    /**
     * Obtener la contraseña para el usuario.
     *
     * @return string
     */
    public function getAuthPassword()
    {
        return $this->contraseña;
    }

    /**
     * Obtener los atributos que deberían ser casteados.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'contraseña' => 'hashed',
            'fecha_registro' => 'datetime',
            'fecha_actualizacion' => 'datetime',
            'suspendido_en' => 'datetime',
            'terminos_aceptados' => 'boolean',
            'terminos_aceptados_en' => 'datetime',
            'ultimo_acceso' => 'datetime',
            'proveedor' => AuthProvider::class,
            'estado' => UserStatus::class,
        ];
    }

    /**
     * Relación: Un usuario puede tener un perfil comercial.
     */
    public function perfilComercial(): HasOne
    {
        return $this->hasOne(PerfilComercial::class, 'usuario_id', 'id_usuario');
    }

    /**
     * Relación: Un usuario puede tener muchas mascotas registradas.
     */
    public function mascotas(): HasMany
    {
        return $this->hasMany(Mascota::class, 'usuario_id', 'id_usuario');
    }

    /**
     * Relación: Un usuario puede crear muchos reportes de pérdida.
     */
    public function reportesPerdidas(): HasMany
    {
        return $this->hasMany(ReportePerdida::class, 'usuario_id', 'id_usuario');
    }

    /**
     * Relación: Un usuario puede reportar muchos avistamientos.
     */
    public function avistamientos(): HasMany
    {
        return $this->hasMany(Avistamiento::class, 'usuario_id', 'id_usuario');
    }

    /**
     * Verificar si la cuenta del usuario está suspendida.
     */
    public function estaSuspendido(): bool
    {
        return $this->suspendido_en !== null;
    }

    /**
     * Suspender la cuenta del usuario.
     */
    public function suspender(?string $razon = null): void
    {
        $this->update([
            'suspendido_en' => now(),
            'razon_suspension' => $razon,
        ]);
    }

    /**
     * Reactivar la cuenta del usuario.
     */
    public function reactivar(): void
    {
        $this->update([
            'suspendido_en' => null,
            'razon_suspension' => null,
        ]);
    }

    /**
     * Verificar si el usuario es administrador.
     */
    public function esAdministrador(): bool
    {
        return $this->tipo_usuario === 'administrador';
    }

    /**
     * Verificar si el usuario es comercial.
     */
    public function esComercial(): bool
    {
        return $this->tipo_usuario === 'comercial';
    }

    /**
     * Verificar si el usuario es normal.
     */
    public function esNormal(): bool
    {
        return $this->tipo_usuario === 'normal';
    }

    /**
     * Verificar si el usuario está activo.
     */
    public function estaActivo(): bool
    {
        return $this->estado === UserStatus::Activo;
    }

    /**
     * Verificar si el usuario inició sesión con OAuth.
     */
    public function usaOAuth(): bool
    {
        return $this->proveedor !== null && $this->proveedor->esOAuth();
    }

    /**
     * Actualizar el timestamp de último acceso.
     */
    public function actualizarUltimoAcceso(): void
    {
        $this->update(['ultimo_acceso' => now()]);
    }

    /**
     * Actualizar a usuario comercial.
     */
    public function convertirAComercial(): void
    {
        $this->update(['tipo_usuario' => 'comercial']);
    }

    /**
     * Obtener el atributo nombre (para compatibilidad).
     *
     * @return string
     */
    public function getNameAttribute()
    {
        return $this->nombres.' '.$this->apellidos;
    }

    /**
     * Obtener el atributo email (para compatibilidad).
     *
     * @return string
     */
    public function getEmailAttribute()
    {
        return $this->correo_electronico;
    }
}
