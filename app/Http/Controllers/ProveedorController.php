<?php

namespace App\Http\Controllers;

use App\Http\Requests\ProveedorRequest;
use App\Models\Proveedor;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ProveedorController extends Controller
{
    public function index(Request $request): View
    {
        $busqueda = trim((string) $request->query('buscar', ''));

        $proveedores = Proveedor::when($busqueda !== '', function ($consulta) use ($busqueda) {
            $consulta->where(function ($sub) use ($busqueda) {
                $sub->where('ruc', 'like', "%{$busqueda}%")
                    ->orWhere('razon_social', 'like', "%{$busqueda}%")
                    ->orWhere('nombre_contacto', 'like', "%{$busqueda}%");
            });
        })
            ->orderByDesc('id')
            ->paginate(12)
            ->withQueryString();

        return view('proveedores.index', compact('proveedores', 'busqueda'));
    }

    public function crear(): View
    {
        return view('proveedores.create');
    }

    public function ver(Proveedor $proveedor): View
    {
        $proveedor->load([
            'movimientosInventario' => fn ($q) => $q->with('repuesto')->latest('fecha_movimiento')->limit(15),
        ]);

        return view('proveedores.show', compact('proveedor'));
    }

    public function guardar(ProveedorRequest $request): RedirectResponse
    {
        $datos = $request->validated();
        $datos['activo'] = $request->boolean('activo', true);

        $proveedor = Proveedor::create($datos);

        return redirect()
            ->route('proveedores.index')
            ->with('exito', "Proveedor {$proveedor->razon_social} registrado correctamente.");
    }

    public function editar(Proveedor $proveedor): View
    {
        return view('proveedores.edit', compact('proveedor'));
    }

    public function actualizar(ProveedorRequest $request, Proveedor $proveedor): RedirectResponse
    {
        $datos = $request->validated();
        $datos['activo'] = $request->boolean('activo');

        $proveedor->update($datos);

        return redirect()
            ->route('proveedores.index')
            ->with('exito', "Proveedor {$proveedor->razon_social} actualizado correctamente.");
    }

    public function eliminar(Proveedor $proveedor): RedirectResponse
    {
        if ($proveedor->movimientosInventario()->exists()) {
            return back()->with('error', 'No se puede eliminar el proveedor porque tiene ingresos de inventario asociados.');
        }

        $proveedor->delete();

        return redirect()
            ->route('proveedores.index')
            ->with('exito', 'Proveedor eliminado correctamente.');
    }
}

