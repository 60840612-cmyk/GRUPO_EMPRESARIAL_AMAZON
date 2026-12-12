<?php

namespace App\Http\Controllers;

use App\Http\Requests\HerramientaRequest;
use App\Models\Herramienta;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class HerramientaController extends Controller
{
    public function index(Request $request): View
    {
        $busqueda = trim((string) $request->query('buscar', ''));
        $estado = trim((string) $request->query('estado', ''));

        $herramientas = Herramienta::when($busqueda !== '', function ($consulta) use ($busqueda) {
            $consulta->where(function ($sub) use ($busqueda) {
                $sub->where('codigo', 'like', "%{$busqueda}%")
                    ->orWhere('nombre', 'like', "%{$busqueda}%")
                    ->orWhere('marca', 'like', "%{$busqueda}%")
                    ->orWhere('numero_serie', 'like', "%{$busqueda}%");
            });
        })
            ->when($estado !== '', fn ($q) => $q->where('estado', $estado))
            ->orderByDesc('id')
            ->paginate(12)
            ->withQueryString();

        return view('herramientas.index', compact('herramientas', 'busqueda', 'estado'));
    }

    public function crear(): View
    {
        return view('herramientas.create');
    }

    public function ver(Herramienta $herramienta): View
    {
        $herramienta->load([
            'asignaciones' => fn ($q) => $q->with(['tecnico', 'ordenTrabajo'])->latest('fecha_asignacion')->limit(15),
        ]);

        return view('herramientas.show', compact('herramienta'));
    }

    public function guardar(HerramientaRequest $request): RedirectResponse
    {
        $herramienta = Herramienta::create($request->validated());

        return redirect()
            ->route('herramientas.index')
            ->with('exito', "Herramienta {$herramienta->nombre} registrada correctamente.");
    }

    public function editar(Herramienta $herramienta): View
    {
        return view('herramientas.edit', compact('herramienta'));
    }

    public function actualizar(HerramientaRequest $request, Herramienta $herramienta): RedirectResponse
    {
        $herramienta->update($request->validated());

        return redirect()
            ->route('herramientas.index')
            ->with('exito', "Herramienta {$herramienta->nombre} actualizada correctamente.");
    }

    public function eliminar(Herramienta $herramienta): RedirectResponse
    {
        if ($herramienta->asignaciones()->exists()) {
            return back()->with('error', 'No se puede eliminar la herramienta porque tiene historial de asignaciones.');
        }

        $herramienta->delete();

        return redirect()
            ->route('herramientas.index')
            ->with('exito', 'Herramienta eliminada correctamente.');
    }
}

