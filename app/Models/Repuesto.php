<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;

class Repuesto extends Model
{
    use SoftDeletes;

    protected $table = 'repuestos';

    protected $fillable = [
        'sku',
        'nombre',
        'marca',
        'categoria',
        'vehiculos_compatibles',
        'unidad',
        'ubicacion',
        'precio_costo',
        'precio_venta',
        'stock_actual',
        'stock_minimo',
        'activo',
    ];

    protected function casts(): array
    {
        return [
            'precio_costo' => 'decimal:2',
            'precio_venta' => 'decimal:2',
            'stock_actual' => 'integer',
            'stock_minimo' => 'integer',
            'activo' => 'boolean',
        ];
    }

    public function scopeStockBajo(Builder $query): Builder
    {
        return $query->whereColumn('stock_actual', '<=', 'stock_minimo');
    }

    public function movimientos(): HasMany
    {
        return $this->hasMany(MovimientoInventario::class, 'repuesto_id');
    }

    public function ordenTrabajoRepuestos(): HasMany
    {
        return $this->hasMany(OrdenTrabajoRepuesto::class, 'repuesto_id');
    }
}

