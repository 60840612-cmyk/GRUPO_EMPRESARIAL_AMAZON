<?php

namespace App\Http\Controllers;

use App\Http\Requests\ServicioRequest;
use App\Models\Servicio;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ServicioController extends Controller
{
    public function index(Request $request): View
    {
        $busqueda = trim((string) $request->query('buscar', ''));

        $servicios = Servicio::when($busqueda !== '', function ($consulta) use ($busqueda) {
            $consulta->where(function ($sub) use ($busqueda) {
                $sub->where('codigo', 'like', "%{$busqueda}%")
                    ->orWhere('nombre', 'like', "%{$busqueda}%")
                    ->orWhere('categoria', 'like', "%{$busqueda}%");
            });
        })
            ->orderByDesc('id')
            ->paginate(12)
            ->withQueryString();

        return view('servicios.index', compact('servicios', 'busqueda'));
    }

    public function crear(): View
    {
        return view('servicios.create');
    }

    public function ver(Servicio $servicio): View
    {
        $servicio->load([
            'ordenTrabajoServicios' => fn ($q) => $q->with('ordenTrabajo')->latest()->limit(15),
        ]);

        return view('servicios.show', compact('servicio'));
    }

    public function guardar(ServicioRequest $request): RedirectResponse
    {
        $datos = $request->validated();
        $datos['activo'] = $request->boolean('activo', true);

        $servicio = Servicio::create($datos);

        return redirect()
            ->route('servicios.index')
            ->with('exito', "Servicio {$servicio->nombre} registrado correctamente.");
    }

    public function editar(Servicio $servicio): View
    {
        return view('servicios.edit', compact('servicio'));
    }

    public function actualizar(ServicioRequest $request, Servicio $servicio): RedirectResponse
    {
        $datos = $request->validated();
        $datos['activo'] = $request->boolean('activo');

        $servicio->update($datos);

        return redirect()
            ->route('servicios.index')
            ->with('exito', "Servicio {$servicio->nombre} actualizado correctamente.");
    }

    public function eliminar(Servicio $servicio): RedirectResponse
    {
        if ($servicio->ordenTrabajoServicios()->exists()) {
            return back()->with('error', 'No se puede eliminar este servicio porque ya está registrado en órdenes de trabajo.');
        }

        $servicio->delete();

        return redirect()
            ->route('servicios.index')
            ->with('exito', 'Servicio eliminado correctamente.');
    }
}

