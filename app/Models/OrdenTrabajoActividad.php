<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class OrdenTrabajoActividad extends Model
{
    protected $table = 'orden_trabajo_actividades';

    protected $fillable = [
        'orden_trabajo_id',
        'tecnico_id',
        'orden_trabajo_servicio_id',
        'descripcion',
        'fecha_inicio',
        'fecha_fin',
        'horas_trabajadas',
        'observaciones',
    ];

    protected function casts(): array
    {
        return [
            'fecha_inicio' => 'datetime',
            'fecha_fin' => 'datetime',
            'horas_trabajadas' => 'decimal:2',
        ];
    }

    public function ordenTrabajo(): BelongsTo
    {
        return $this->belongsTo(OrdenTrabajo::class, 'orden_trabajo_id');
    }

    public function tecnico(): BelongsTo
    {
        return $this->belongsTo(Tecnico::class, 'tecnico_id');
    }

    public function ordenTrabajoServicio(): BelongsTo
    {
        return $this->belongsTo(OrdenTrabajoServicio::class, 'orden_trabajo_servicio_id');
    }
}

