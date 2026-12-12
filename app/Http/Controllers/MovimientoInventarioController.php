<?php

namespace App\Http\Controllers;

use App\Http\Requests\MovimientoInventarioRequest;
use App\Models\MovimientoInventario;
use App\Models\OrdenTrabajo;
use App\Models\Proveedor;
use App\Models\Repuesto;
use App\Services\ServicioInventario;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class MovimientoInventarioController extends Controller
{
    public function __construct(private readonly ServicioInventario $servicioInventario) {}

    public function index(Request $request): View
    {
        $repuestoId = $request->query('repuesto_id');
        $tipo = trim((string) $request->query('tipo', ''));

        $movimientos = MovimientoInventario::with(['repuesto', 'proveedor', 'ordenTrabajo', 'usuario'])
            ->when($repuestoId, fn ($q) => $q->where('repuesto_id', $repuestoId))
            ->when($tipo !== '', fn ($q) => $q->where('tipo', $tipo))
            ->orderByDesc('fecha_movimiento')
            ->orderByDesc('id')
            ->paginate(15)
            ->withQueryString();

        $repuestos = Repuesto::orderBy('nombre')->get(['id', 'sku', 'nombre', 'stock_actual', 'unidad']);

        return view('movimientos_inventario.index', compact('movimientos', 'repuestos', 'repuestoId', 'tipo'));
    }

    public function crear(Request $request): View
    {
        $repuestoSeleccionadoId = $request->query('repuesto_id');
        $repuestos = Repuesto::where('activo', true)->orderBy('nombre')->get();
        $proveedores = Proveedor::where('activo', true)->orderBy('razon_social')->get();
        $ordenesTrabajo = OrdenTrabajo::whereIn('estado', ['pendiente', 'en_proceso', 'pausada'])
            ->orderByDesc('id')
            ->get(['id', 'codigo']);

        return view('movimientos_inventario.create', compact(
            'repuestos',
            'proveedores',
            'ordenesTrabajo',
            'repuestoSeleccionadoId'
        ));
    }

    public function ver(MovimientoInventario $movimiento): View
    {
        $movimiento->load(['repuesto', 'proveedor', 'ordenTrabajo', 'usuario']);

        return view('movimientos_inventario.show', compact('movimiento'));
    }

    public function guardar(MovimientoInventarioRequest $request): RedirectResponse
    {
        $movimiento = $this->servicioInventario->registrarMovimiento($request->validated(), $request->user());
        $repuesto = $movimiento->repuesto;

        $mensaje = "Movimiento registrado. Stock actual de {$repuesto->nombre}: {$repuesto->stock_actual} {$repuesto->unidad}.";

        if ($repuesto->stock_actual <= $repuesto->stock_minimo) {
            return redirect()
                ->route('movimientos-inventario.index')
                ->with('exito', $mensaje)
                ->with('advertencia', "Alerta: {$repuesto->nombre} alcanzó o bajó del stock mínimo ({$repuesto->stock_minimo} {$repuesto->unidad}).");
        }

        return redirect()
            ->route('movimientos-inventario.index')
            ->with('exito', $mensaje);
    }
}

