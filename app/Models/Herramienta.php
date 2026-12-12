<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;

class Herramienta extends Model
{
    use SoftDeletes;

    protected $table = 'herramientas';

    protected $fillable = [
        'codigo',
        'nombre',
        'marca',
        'numero_serie',
        'categoria',
        'ubicacion',
        'estado',
        'observaciones',
    ];

    public function asignaciones(): HasMany
    {
        return $this->hasMany(AsignacionHerramienta::class, 'herramienta_id');
    }
}

