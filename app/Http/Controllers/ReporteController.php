<?php

namespace App\Http\Controllers;

use App\Models\MovimientoInventario;
use App\Models\OrdenTrabajo;
use App\Models\Repuesto;
use Illuminate\Http\Request;
use Illuminate\View\View;
use Symfony\Component\HttpFoundation\StreamedResponse;

class ReporteController extends Controller
{
    public function index(Request $request): View
    {
        $desde = $request->query('desde', now()->startOfMonth()->toDateString());
        $hasta = $request->query('hasta', now()->toDateString());
        $estado = trim((string) $request->query('estado', ''));

        $ordenesTrabajo = OrdenTrabajo::with(['cliente', 'vehiculo', 'tecnicos'])
            ->whereDate('fecha_ingreso', '>=', $desde)
            ->whereDate('fecha_ingreso', '<=', $hasta)
            ->when($estado !== '', fn ($q) => $q->where('estado', $estado))
            ->orderByDesc('fecha_ingreso')
            ->get();

        $repuestos = Repuesto::where('activo', true)
            ->orderBy('stock_actual')
            ->get();

        $totalMovimientos = MovimientoInventario::whereDate('fecha_movimiento', '>=', $desde)
            ->whereDate('fecha_movimiento', '<=', $hasta)
            ->count();

        $resumen = [
            'cantidad_ordenes' => $ordenesTrabajo->count(),
            'total_ordenes' => (float) $ordenesTrabajo->sum('total_general'),
            'total_servicios' => (float) $ordenesTrabajo->sum('total_servicios'),
            'total_repuestos' => (float) $ordenesTrabajo->sum('total_repuestos'),
            'valor_inventario' => (float) $repuestos->sum(fn ($p) => $p->stock_actual * $p->precio_costo),
            'cantidad_stock_bajo' => $repuestos->filter(fn ($p) => $p->stock_actual <= $p->stock_minimo)->count(),
            'cantidad_movimientos' => $totalMovimientos,
        ];

        return view('reportes.index', compact(
            'desde',
            'hasta',
            'estado',
            'ordenesTrabajo',
            'repuestos',
            'resumen'
        ));
    }

    public function exportarServiciosCsv(Request $request): StreamedResponse
    {
        $desde = $request->query('desde', now()->startOfMonth()->toDateString());
        $hasta = $request->query('hasta', now()->toDateString());
        $estado = trim((string) $request->query('estado', ''));

        $filas = OrdenTrabajo::with(['cliente', 'vehiculo'])
            ->whereDate('fecha_ingreso', '>=', $desde)
            ->whereDate('fecha_ingreso', '<=', $hasta)
            ->when($estado !== '', fn ($q) => $q->where('estado', $estado))
            ->orderByDesc('fecha_ingreso')
            ->get();

        return $this->generarCsv("reporte_servicios_{$desde}_{$hasta}.csv", [
            'Código', 'Fecha Ingreso', 'Cliente', 'Placa', 'Estado', 'Servicios (S/)', 'Repuestos (S/)', 'Total (S/)',
        ], $filas->map(fn ($o) => [
            $o->codigo,
            $o->fecha_ingreso?->format('Y-m-d H:i'),
            $o->cliente?->nombre,
            $o->vehiculo?->placa,
            $o->estado,
            number_format((float) $o->total_servicios, 2, '.', ''),
            number_format((float) $o->total_repuestos, 2, '.', ''),
            number_format((float) $o->total_general, 2, '.', ''),
        ])->all());
    }

    public function exportarInventarioCsv(): StreamedResponse
    {
        $repuestos = Repuesto::where('activo', true)->orderBy('nombre')->get();

        return $this->generarCsv('reporte_inventario_'.now()->format('Y-m-d').'.csv', [
            'SKU', 'Repuesto', 'Marca', 'Unidad', 'Stock Actual', 'Stock Mínimo', 'Costo Unit.', 'Precio Venta', 'Valorizado',
        ], $repuestos->map(fn ($p) => [
            $p->sku,
            $p->nombre,
            $p->marca ?? '',
            $p->unidad,
            $p->stock_actual,
            $p->stock_minimo,
            number_format((float) $p->precio_costo, 2, '.', ''),
            number_format((float) $p->precio_venta, 2, '.', ''),
            number_format((float) ($p->stock_actual * $p->precio_costo), 2, '.', ''),
        ])->all());
    }

    /**
     * @param  list<string>  $encabezados
     * @param  list<list<mixed>>  $filas
     */
    private function generarCsv(string $nombreArchivo, array $encabezados, array $filas): StreamedResponse
    {
        return response()->streamDownload(function () use ($encabezados, $filas): void {
            $salida = fopen('php://output', 'w');
            fwrite($salida, "\xEF\xBB\xBF");
            fputcsv($salida, $encabezados, ';');
            foreach ($filas as $fila) {
                fputcsv($salida, $fila, ';');
            }
            fclose($salida);
        }, $nombreArchivo, ['Content-Type' => 'text/csv; charset=UTF-8']);
    }
}

