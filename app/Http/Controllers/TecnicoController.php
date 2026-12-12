<?php

namespace App\Http\Controllers;

use App\Http\Requests\TecnicoRequest;
use App\Models\Tecnico;
use App\Models\Usuario;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class TecnicoController extends Controller
{
    public function index(Request $request): View
    {
        $busqueda = trim((string) $request->query('buscar', ''));

        $tecnicos = Tecnico::with('usuario:id,nombre,correo')
            ->when($busqueda !== '', function ($consulta) use ($busqueda) {
                $consulta->where(function ($sub) use ($busqueda) {
                    $sub->where('dni', 'like', "%{$busqueda}%")
                        ->orWhere('nombre_completo', 'like', "%{$busqueda}%")
                        ->orWhere('especialidad', 'like', "%{$busqueda}%");
                });
            })
            ->orderByDesc('id')
            ->paginate(12)
            ->withQueryString();

        return view('tecnicos.index', compact('tecnicos', 'busqueda'));
    }

    public function crear(): View
    {
        $usuariosDisponibles = Usuario::whereDoesntHave('tecnico')
            ->orderBy('nombre')
            ->get(['id', 'nombre', 'correo']);

        return view('tecnicos.create', compact('usuariosDisponibles'));
    }

    public function ver(Tecnico $tecnico): View
    {
        $tecnico->load([
            'usuario',
            'ordenesTrabajo' => fn ($q) => $q->with('vehiculo')->latest('fecha_ingreso')->limit(10),
            'asignacionesHerramientas' => fn ($q) => $q->with('herramienta')->latest('fecha_asignacion')->limit(10),
        ]);

        return view('tecnicos.show', compact('tecnico'));
    }

    public function guardar(TecnicoRequest $request): RedirectResponse
    {
        $datos = $request->validated();
        $datos['activo'] = $request->boolean('activo', true);

        $tecnico = Tecnico::create($datos);

        return redirect()
            ->route('tecnicos.index')
            ->with('exito', "Técnico {$tecnico->nombre_completo} registrado correctamente.");
    }

    public function editar(Tecnico $tecnico): View
    {
        $usuariosDisponibles = Usuario::whereDoesntHave('tecnico')
            ->orWhere('id', $tecnico->usuario_id)
            ->orderBy('nombre')
            ->get(['id', 'nombre', 'correo']);

        return view('tecnicos.edit', compact('tecnico', 'usuariosDisponibles'));
    }

    public function actualizar(TecnicoRequest $request, Tecnico $tecnico): RedirectResponse
    {
        $datos = $request->validated();
        $datos['activo'] = $request->boolean('activo');

        $tecnico->update($datos);

        return redirect()
            ->route('tecnicos.index')
            ->with('exito', "Técnico {$tecnico->nombre_completo} actualizado correctamente.");
    }

    public function eliminar(Tecnico $tecnico): RedirectResponse
    {
        if ($tecnico->ordenesTrabajo()->exists() || $tecnico->asignacionesHerramientas()->exists()) {
            return back()->with('error', 'No se puede eliminar este técnico porque tiene órdenes de trabajo o herramientas asociadas.');
        }

        $tecnico->delete();

        return redirect()
            ->route('tecnicos.index')
            ->with('exito', 'Técnico eliminado correctamente.');
    }
}

