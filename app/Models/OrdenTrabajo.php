<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;

class OrdenTrabajo extends Model
{
    use SoftDeletes;

    protected $table = 'ordenes_trabajo';

    protected $fillable = [
        'codigo',
        'cliente_id',
        'vehiculo_id',
        'creado_por',
        'kilometraje_ingreso',
        'fecha_ingreso',
        'fecha_salida_estimada',
        'fecha_salida_real',
        'motivo_ingreso',
        'diagnostico',
        'observaciones',
        'estado',
        'total_servicios',
        'total_repuestos',
        'total_general',
    ];

    protected function casts(): array
    {
        return [
            'kilometraje_ingreso' => 'integer',
            'fecha_ingreso' => 'datetime',
            'fecha_salida_estimada' => 'datetime',
            'fecha_salida_real' => 'datetime',
            'total_servicios' => 'decimal:2',
            'total_repuestos' => 'decimal:2',
            'total_general' => 'decimal:2',
        ];
    }

    public function cliente(): BelongsTo
    {
        return $this->belongsTo(Cliente::class, 'cliente_id');
    }

    public function vehiculo(): BelongsTo
    {
        return $this->belongsTo(Vehiculo::class, 'vehiculo_id');
    }

    public function creador(): BelongsTo
    {
        return $this->belongsTo(Usuario::class, 'creado_por');
    }

    public function servicios(): HasMany
    {
        return $this->hasMany(OrdenTrabajoServicio::class, 'orden_trabajo_id');
    }

    public function tecnicos(): BelongsToMany
    {
        return $this->belongsToMany(Tecnico::class, 'orden_trabajo_tecnicos', 'orden_trabajo_id', 'tecnico_id')
            ->withPivot(['rol_en_orden', 'fecha_asignacion'])
            ->withTimestamps();
    }

    public function actividades(): HasMany
    {
        return $this->hasMany(OrdenTrabajoActividad::class, 'orden_trabajo_id');
    }

    public function repuestos(): HasMany
    {
        return $this->hasMany(OrdenTrabajoRepuesto::class, 'orden_trabajo_id');
    }
}

