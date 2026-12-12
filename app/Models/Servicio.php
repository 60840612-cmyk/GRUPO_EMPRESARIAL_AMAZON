<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;

class Servicio extends Model
{
    use SoftDeletes;

    protected $table = 'servicios';

    protected $fillable = [
        'codigo',
        'nombre',
        'descripcion',
        'categoria',
        'precio_base',
        'minutos_estimados',
        'activo',
    ];

    protected function casts(): array
    {
        return [
            'precio_base' => 'decimal:2',
            'minutos_estimados' => 'integer',
            'activo' => 'boolean',
        ];
    }

    public function ordenTrabajoServicios(): HasMany
    {
        return $this->hasMany(OrdenTrabajoServicio::class, 'servicio_id');
    }
}

