<?php

namespace App\Services;

use App\Models\AsignacionHerramienta;
use App\Models\Herramienta;
use App\Models\Usuario;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class ServicioAsignacionHerramienta
{
    public function asignar(array $datos, Usuario $usuario): AsignacionHerramienta
    {
        return DB::transaction(function () use ($datos, $usuario): AsignacionHerramienta {
            $herramienta = Herramienta::whereKey($datos['herramienta_id'])
                ->lockForUpdate()
                ->firstOrFail();

            if ($herramienta->estado !== 'disponible') {
                throw ValidationException::withMessages([
                    'herramienta_id' => "La herramienta {$herramienta->nombre} ({$herramienta->codigo}) no está disponible (estado actual: {$herramienta->estado}).",
                ]);
            }

            $asignacion = AsignacionHerramienta::create([
                'herramienta_id' => $herramienta->id,
                'tecnico_id' => $datos['tecnico_id'],
                'orden_trabajo_id' => $datos['orden_trabajo_id'] ?? null,
                'asignado_por' => $usuario->id,
                'fecha_asignacion' => $datos['fecha_asignacion'] ?? now(),
                'condicion_entrega' => $datos['condicion_entrega'] ?? null,
                'estado' => 'prestada',
                'observaciones' => $datos['observaciones'] ?? null,
            ]);

            $herramienta->update(['estado' => 'asignada']);

            return $asignacion;
        });
    }

    public function devolver(AsignacionHerramienta $asignacion, array $datos, Usuario $usuario): AsignacionHerramienta
    {
        return DB::transaction(function () use ($asignacion, $datos, $usuario): AsignacionHerramienta {
            $bloqueada = AsignacionHerramienta::whereKey($asignacion->id)
                ->lockForUpdate()
                ->firstOrFail();

            if ($bloqueada->estado !== 'prestada') {
                throw ValidationException::withMessages([
                    'estado_devolucion' => 'Esta asignación ya fue cerrada anteriormente.',
                ]);
            }

            $herramienta = Herramienta::whereKey($bloqueada->herramienta_id)
                ->lockForUpdate()
                ->firstOrFail();

            $estadoDevolucion = $datos['estado_devolucion'] ?? 'devuelta';

            $bloqueada->update([
                'fecha_devolucion' => $datos['fecha_devolucion'] ?? now(),
                'recibido_por' => $usuario->id,
                'condicion_devolucion' => $datos['condicion_devolucion'] ?? null,
                'estado' => $estadoDevolucion,
                'observaciones' => $datos['observaciones'] ?? $bloqueada->observaciones,
            ]);

            $nuevoEstadoHerramienta = match ($estadoDevolucion) {
                'devuelta' => 'disponible',
                'danada' => 'danada',
                'perdida' => 'baja',
                default => 'disponible',
            };

            $herramienta->update(['estado' => $nuevoEstadoHerramienta]);

            return $bloqueada->fresh();
        });
    }
}

