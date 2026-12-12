<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;

class Tecnico extends Model
{
    use SoftDeletes;

    protected $table = 'tecnicos';

    protected $fillable = [
        'usuario_id',
        'dni',
        'nombre_completo',
        'especialidad',
        'telefono',
        'correo',
        'fecha_ingreso',
        'activo',
    ];

    protected function casts(): array
    {
        return [
            'fecha_ingreso' => 'date',
            'activo' => 'boolean',
        ];
    }

    public function usuario(): BelongsTo
    {
        return $this->belongsTo(Usuario::class, 'usuario_id');
    }

    public function ordenesTrabajo(): BelongsToMany
    {
        return $this->belongsToMany(OrdenTrabajo::class, 'orden_trabajo_tecnicos', 'tecnico_id', 'orden_trabajo_id')
            ->withPivot(['rol_en_orden', 'fecha_asignacion'])
            ->withTimestamps();
    }

    public function actividades(): HasMany
    {
        return $this->hasMany(OrdenTrabajoActividad::class, 'tecnico_id');
    }

    public function asignacionesHerramientas(): HasMany
    {
        return $this->hasMany(AsignacionHerramienta::class, 'tecnico_id');
    }
}

