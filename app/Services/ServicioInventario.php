<?php

namespace App\Services;

use App\Models\MovimientoInventario;
use App\Models\Repuesto;
use App\Models\Usuario;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class ServicioInventario
{
    /**
     * Registra un movimiento de inventario (entrada, salida o ajuste),
     * valida stock disponible (R23) y actualiza el stock automáticamente (R15).
     */
    public function registrarMovimiento(array $datos, Usuario $usuario): MovimientoInventario
    {
        return DB::transaction(function () use ($datos, $usuario): MovimientoInventario {
            $repuesto = Repuesto::whereKey($datos['repuesto_id'])
                ->lockForUpdate()
                ->firstOrFail();

            $tipo = $datos['tipo'];
            $cantidad = (int) $datos['cantidad'];
            $stockAnterior = (int) $repuesto->stock_actual;

            if ($tipo !== 'ajuste' && $cantidad <= 0) {
                throw ValidationException::withMessages([
                    'cantidad' => 'La cantidad debe ser mayor a cero.',
                ]);
            }

            if ($tipo === 'ajuste' && $cantidad < 0) {
                throw ValidationException::withMessages([
                    'cantidad' => 'El stock ajustado no puede ser negativo.',
                ]);
            }

            $stockPosterior = match ($tipo) {
                'entrada' => $stockAnterior + $cantidad,
                'salida' => $this->calcularStockSalida($repuesto, $stockAnterior, $cantidad),
                'ajuste' => $cantidad,
                default => throw ValidationException::withMessages([
                    'tipo' => 'Tipo de movimiento no válido.',
                ]),
            };

            $repuesto->update(['stock_actual' => $stockPosterior]);

            return MovimientoInventario::create([
                'repuesto_id' => $repuesto->id,
                'tipo' => $tipo,
                'motivo' => $datos['motivo'],
                'cantidad' => $tipo === 'ajuste' ? abs($stockPosterior - $stockAnterior) : $cantidad,
                'costo_unitario' => $datos['costo_unitario'] ?? $repuesto->precio_costo,
                'stock_anterior' => $stockAnterior,
                'stock_posterior' => $stockPosterior,
                'proveedor_id' => $datos['proveedor_id'] ?? null,
                'orden_trabajo_id' => $datos['orden_trabajo_id'] ?? null,
                'documento_referencia' => $datos['documento_referencia'] ?? null,
                'observaciones' => $datos['observaciones'] ?? null,
                'usuario_id' => $usuario->id,
                'fecha_movimiento' => $datos['fecha_movimiento'] ?? now(),
            ]);
        });
    }

    private function calcularStockSalida(Repuesto $repuesto, int $stockAnterior, int $cantidad): int
    {
        if ($stockAnterior < $cantidad) {
            throw ValidationException::withMessages([
                'cantidad' => "Stock insuficiente para {$repuesto->nombre} ({$repuesto->sku}). Disponible: {$stockAnterior} {$repuesto->unidad}, solicitado: {$cantidad}.",
            ]);
        }

        return $stockAnterior - $cantidad;
    }
}

