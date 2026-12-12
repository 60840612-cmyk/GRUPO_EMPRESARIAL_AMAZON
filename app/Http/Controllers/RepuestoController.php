<?php

namespace App\Http\Controllers;

use App\Http\Requests\RepuestoRequest;
use App\Models\Repuesto;
use App\Services\ServicioInventario;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class RepuestoController extends Controller
{
    public function __construct(private readonly ServicioInventario $servicioInventario) {}

    public function index(Request $request): View
    {
        $busqueda = trim((string) $request->query('buscar', ''));
        $soloStockBajo = $request->boolean('solo_stock_bajo');

        $repuestos = Repuesto::when($busqueda !== '', function ($consulta) use ($busqueda) {
            $consulta->where(function ($sub) use ($busqueda) {
                $sub->where('sku', 'like', "%{$busqueda}%")
                    ->orWhere('nombre', 'like', "%{$busqueda}%")
                    ->orWhere('marca', 'like', "%{$busqueda}%")
                    ->orWhere('vehiculos_compatibles', 'like', "%{$busqueda}%");
            });
        })
            ->when($soloStockBajo, fn ($q) => $q->stockBajo())
            ->orderBy('nombre')
            ->paginate(12)
            ->withQueryString();

        $totalStockBajo = Repuesto::where('activo', true)->stockBajo()->count();

        return view('repuestos.index', compact('repuestos', 'busqueda', 'soloStockBajo', 'totalStockBajo'));
    }

    public function crear(): View
    {
        return view('repuestos.create');
    }

    public function ver(Repuesto $repuesto): View
    {
        $repuesto->load([
            'movimientos' => fn ($q) => $q->with(['proveedor', 'ordenTrabajo', 'usuario'])->latest('fecha_movimiento')->limit(15),
        ]);

        return view('repuestos.show', compact('repuesto'));
    }

    public function guardar(RepuestoRequest $request): RedirectResponse
    {
        $datos = $request->validated();
        $stockInicial = (int) ($datos['stock_actual'] ?? 0);
        $datos['stock_actual'] = 0;
        $datos['activo'] = $request->boolean('activo', true);

        $repuesto = Repuesto::create($datos);

        if ($stockInicial > 0) {
            $this->servicioInventario->registrarMovimiento([
                'repuesto_id' => $repuesto->id,
                'tipo' => 'entrada',
                'motivo' => 'inventario_inicial',
                'cantidad' => $stockInicial,
                'costo_unitario' => $repuesto->precio_costo,
                'observaciones' => 'Stock inicial al registrar repuesto',
            ], $request->user());
        }

        return redirect()
            ->route('repuestos.index')
            ->with('exito', "Repuesto {$repuesto->nombre} registrado correctamente.");
    }

    public function editar(Repuesto $repuesto): View
    {
        return view('repuestos.edit', compact('repuesto'));
    }

    public function actualizar(RepuestoRequest $request, Repuesto $repuesto): RedirectResponse
    {
        $datos = $request->validated();
        $datos['activo'] = $request->boolean('activo');

        $repuesto->update($datos);

        return redirect()
            ->route('repuestos.index')
            ->with('exito', "Repuesto {$repuesto->nombre} actualizado. El stock se gestiona desde Movimientos (Kardex).");
    }

    public function eliminar(Repuesto $repuesto): RedirectResponse
    {
        if ($repuesto->movimientos()->exists() || $repuesto->ordenTrabajoRepuestos()->exists()) {
            return back()->with('error', 'No se puede eliminar este repuesto porque tiene movimientos de inventario u órdenes asociadas.');
        }

        $repuesto->delete();

        return redirect()
            ->route('repuestos.index')
            ->with('exito', 'Repuesto eliminado correctamente.');
    }
}

