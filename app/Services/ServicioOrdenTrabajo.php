<?php

namespace App\Services;

use App\Models\OrdenTrabajo;
use App\Models\OrdenTrabajoActividad;
use App\Models\OrdenTrabajoRepuesto;
use App\Models\OrdenTrabajoServicio;
use App\Models\Repuesto;
use App\Models\Servicio;
use App\Models\Usuario;
use App\Models\Vehiculo;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class ServicioOrdenTrabajo
{
    public function __construct(private readonly ServicioInventario $servicioInventario) {}

    public function crear(array $datos, Usuario $usuario): OrdenTrabajo
    {
        return DB::transaction(function () use ($datos, $usuario): OrdenTrabajo {
            $vehiculo = Vehiculo::findOrFail($datos['vehiculo_id']);
            $kilometrajeIngreso = (int) ($datos['kilometraje_ingreso'] ?? $vehiculo->kilometraje_actual);

            $orden = OrdenTrabajo::create([
                'codigo' => $this->generarSiguienteCodigo(),
                'cliente_id' => $vehiculo->cliente_id,
                'vehiculo_id' => $vehiculo->id,
                'creado_por' => $usuario->id,
                'kilometraje_ingreso' => $kilometrajeIngreso,
                'fecha_ingreso' => $datos['fecha_ingreso'] ?? now(),
                'fecha_salida_estimada' => $datos['fecha_salida_estimada'] ?? null,
                'motivo_ingreso' => $datos['motivo_ingreso'] ?? null,
                'diagnostico' => $datos['diagnostico'] ?? null,
                'observaciones' => $datos['observaciones'] ?? null,
                'estado' => 'pendiente',
            ]);

            if ($kilometrajeIngreso > $vehiculo->kilometraje_actual) {
                $vehiculo->update(['kilometraje_actual' => $kilometrajeIngreso]);
            }

            if (! empty($datos['tecnicos_ids'])) {
                $this->sincronizarTecnicos($orden, $datos['tecnicos_ids']);
            }

            foreach ($datos['servicios'] ?? [] as $item) {
                $this->agregarServicio($orden, $item);
            }

            foreach ($datos['repuestos'] ?? [] as $item) {
                $this->agregarRepuesto($orden, $item, $usuario);
            }

            $this->recalcularTotales($orden);

            return $orden->fresh(['cliente', 'vehiculo', 'servicios', 'repuestos', 'tecnicos']);
        });
    }

    public function actualizarEstado(OrdenTrabajo $orden, string $estado): OrdenTrabajo
    {
        $datos = ['estado' => $estado];

        if (in_array($estado, ['finalizada', 'facturada'], true) && $orden->fecha_salida_real === null) {
            $datos['fecha_salida_real'] = now();
        }

        $orden->update($datos);

        return $orden;
    }

    public function sincronizarTecnicos(OrdenTrabajo $orden, array $tecnicosIds): void
    {
        $ahora = now();
        $asignaciones = [];

        foreach (array_unique(array_filter($tecnicosIds)) as $tecnicoId) {
            $asignaciones[$tecnicoId] = ['fecha_asignacion' => $ahora];
        }

        $orden->tecnicos()->sync($asignaciones);
    }

    public function agregarServicio(OrdenTrabajo $orden, array $item): OrdenTrabajoServicio
    {
        $servicio = Servicio::findOrFail($item['servicio_id']);
        $cantidad = max(1, (int) ($item['cantidad'] ?? 1));
        $precioUnitario = isset($item['precio_unitario']) && $item['precio_unitario'] !== ''
            ? (float) $item['precio_unitario']
            : (float) $servicio->precio_base;

        $fila = $orden->servicios()->create([
            'servicio_id' => $servicio->id,
            'descripcion' => $item['descripcion'] ?? $servicio->nombre,
            'cantidad' => $cantidad,
            'precio_unitario' => $precioUnitario,
            'subtotal' => round($cantidad * $precioUnitario, 2),
        ]);

        $this->recalcularTotales($orden);

        return $fila;
    }

    public function quitarServicio(OrdenTrabajo $orden, OrdenTrabajoServicio $filaServicio): void
    {
        if ($filaServicio->orden_trabajo_id !== $orden->id) {
            throw ValidationException::withMessages(['servicio' => 'El servicio no pertenece a esta orden.']);
        }

        $filaServicio->delete();
        $this->recalcularTotales($orden);
    }

    public function agregarRepuesto(OrdenTrabajo $orden, array $item, Usuario $usuario): OrdenTrabajoRepuesto
    {
        return DB::transaction(function () use ($orden, $item, $usuario): OrdenTrabajoRepuesto {
            $repuesto = Repuesto::findOrFail($item['repuesto_id']);
            $cantidad = max(1, (int) ($item['cantidad'] ?? 1));
            $precioUnitario = isset($item['precio_unitario']) && $item['precio_unitario'] !== ''
                ? (float) $item['precio_unitario']
                : (float) $repuesto->precio_venta;

            $this->servicioInventario->registrarMovimiento([
                'repuesto_id' => $repuesto->id,
                'tipo' => 'salida',
                'motivo' => 'consumo_ot',
                'cantidad' => $cantidad,
                'costo_unitario' => $repuesto->precio_costo,
                'orden_trabajo_id' => $orden->id,
                'documento_referencia' => $orden->codigo,
                'observaciones' => "Consumo en orden {$orden->codigo}",
            ], $usuario);

            $fila = $orden->repuestos()->create([
                'repuesto_id' => $repuesto->id,
                'cantidad' => $cantidad,
                'precio_unitario' => $precioUnitario,
                'subtotal' => round($cantidad * $precioUnitario, 2),
            ]);

            $this->recalcularTotales($orden);

            return $fila;
        });
    }

    public function quitarRepuesto(OrdenTrabajo $orden, OrdenTrabajoRepuesto $filaRepuesto, Usuario $usuario): void
    {
        if ($filaRepuesto->orden_trabajo_id !== $orden->id) {
            throw ValidationException::withMessages(['repuesto' => 'El repuesto no pertenece a esta orden.']);
        }

        DB::transaction(function () use ($orden, $filaRepuesto, $usuario): void {
            $this->servicioInventario->registrarMovimiento([
                'repuesto_id' => $filaRepuesto->repuesto_id,
                'tipo' => 'entrada',
                'motivo' => 'devolucion_ot',
                'cantidad' => $filaRepuesto->cantidad,
                'orden_trabajo_id' => $orden->id,
                'documento_referencia' => $orden->codigo,
                'observaciones' => "Devolución de repuesto desde {$orden->codigo}",
            ], $usuario);

            $filaRepuesto->delete();
            $this->recalcularTotales($orden);
        });
    }

    public function agregarActividad(OrdenTrabajo $orden, array $datos): OrdenTrabajoActividad
    {
        $actividad = $orden->actividades()->create([
            'tecnico_id' => $datos['tecnico_id'],
            'orden_trabajo_servicio_id' => $datos['orden_trabajo_servicio_id'] ?? null,
            'descripcion' => $datos['descripcion'],
            'fecha_inicio' => $datos['fecha_inicio'] ?? null,
            'fecha_fin' => $datos['fecha_fin'] ?? null,
            'horas_trabajadas' => $datos['horas_trabajadas'] ?? null,
            'observaciones' => $datos['observaciones'] ?? null,
        ]);

        if ($orden->estado === 'pendiente') {
            $orden->update(['estado' => 'en_proceso']);
        }

        return $actividad;
    }

    public function recalcularTotales(OrdenTrabajo $orden): void
    {
        $totalServicios = (float) $orden->servicios()->sum('subtotal');
        $totalRepuestos = (float) $orden->repuestos()->sum('subtotal');

        $orden->update([
            'total_servicios' => round($totalServicios, 2),
            'total_repuestos' => round($totalRepuestos, 2),
            'total_general' => round($totalServicios + $totalRepuestos, 2),
        ]);
    }

    private function generarSiguienteCodigo(): string
    {
        $anio = now()->format('Y');
        $prefijo = "OT-{$anio}-";
        $ultimoCodigo = OrdenTrabajo::withTrashed()
            ->where('codigo', 'like', "{$prefijo}%")
            ->orderByDesc('id')
            ->value('codigo');

        $siguienteNumero = 1;
        if ($ultimoCodigo) {
            $partes = explode('-', $ultimoCodigo);
            $siguienteNumero = ((int) end($partes)) + 1;
        }

        return $prefijo . str_pad((string) $siguienteNumero, 4, '0', STR_PAD_LEFT);
    }
}

