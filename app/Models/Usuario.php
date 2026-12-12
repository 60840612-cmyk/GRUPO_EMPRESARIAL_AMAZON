<?php

namespace App\Models;

use Database\Factories\UsuarioFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Spatie\Permission\Traits\HasRoles;

class Usuario extends Authenticatable
{
    /** @use HasFactory<UsuarioFactory> */
    use HasFactory, HasRoles, Notifiable;

    protected $table = 'usuarios';

    protected string $guard_name = 'web';

    /**
     * @var list<string>
     */
    protected $fillable = [
        'nombre',
        'correo',
        'telefono',
        'contrasena',
        'activo',
    ];

    /**
     * @var list<string>
     */
    protected $hidden = [
        'contrasena',
        'token_recuerdo',
    ];

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'correo_verificado_en' => 'datetime',
            'contrasena' => 'hashed',
            'activo' => 'boolean',
        ];
    }

    public function getAuthPasswordName(): string
    {
        return 'contrasena';
    }

    public function getAuthPassword(): string
    {
        return $this->contrasena;
    }

    public function getRememberTokenName(): string
    {
        return 'token_recuerdo';
    }

    public function getEmailForPasswordReset(): string
    {
        return $this->correo;
    }

    public function tecnico(): HasOne
    {
        return $this->hasOne(Tecnico::class, 'usuario_id');
    }

    public function ordenesTrabajoCreadas(): HasMany
    {
        return $this->hasMany(OrdenTrabajo::class, 'creado_por');
    }
}

