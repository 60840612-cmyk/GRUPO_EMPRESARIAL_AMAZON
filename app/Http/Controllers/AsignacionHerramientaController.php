<?php

namespace App\Http\Controllers;

use App\Models\AsignacionHerramienta;
use App\Models\Herramienta;
use App\Models\OrdenTrabajo;
use App\Models\Tecnico;
use App\Services\ServicioAsignacionHerramienta;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class AsignacionHerramientaController extends Controller
{
    public function __construct(private readonly ServicioAsignacionHerramienta $servicioAsignacion) {}

    public function index(Request $request): View
    {
        $estado = trim((string) $request->query('estado', ''));

        $asignaciones = AsignacionHerramienta::with(['herramienta', 'tecnico', 'ordenTrabajo', 'asignadoPor'])
            ->when($estado !== '', fn ($q) => $q->where('estado', $estado))
            ->orderByDesc('fecha_asignacion')
            ->paginate(12)
            ->withQueryString();

        $herramientasDisponibles = Herramienta::where('estado', 'disponible')->orderBy('nombre')->get();
        $tecnicos = Tecnico::where('activo', true)->orderBy('nombre_completo')->get();
        $ordenesAbiertas = OrdenTrabajo::whereIn('estado', ['pendiente', 'en_proceso', 'pausada'])
            ->orderByDesc('id')
            ->get(['id', 'codigo']);

        return view('asignaciones_herramientas.index', compact(
            'asignaciones',
            'estado',
            'herramientasDisponibles',
            'tecnicos',
            'ordenesAbiertas'
        ));
    }

    public function guardar(Request $request): RedirectResponse
    {
        $validados = $request->validate([
            'herramienta_id' => ['required', 'exists:herramientas,id'],
            'tecnico_id' => ['required', 'exists:tecnicos,id'],
            'orden_trabajo_id' => ['nullable', 'exists:ordenes_trabajo,id'],
            'condicion_entrega' => ['nullable', 'string', 'max:255'],
            'observaciones' => ['nullable', 'string'],
        ]);

        $this->servicioAsignacion->asignar($validados, $request->user());

        return redirect()
            ->route('asignaciones-herramientas.index')
            ->with('exito', 'Herramienta asignada correctamente.');
    }

    public function devolver(Request $request, AsignacionHerramienta $asignacion): RedirectResponse
    {
        $validados = $request->validate([
            'estado_devolucion' => ['required', 'in:devuelta,danada,perdida'],
            'condicion_devolucion' => ['nullable', 'string', 'max:255'],
            'observaciones' => ['nullable', 'string'],
        ]);

        $this->servicioAsignacion->devolver($asignacion, $validados, $request->user());

        return redirect()
            ->route('asignaciones-herramientas.index')
            ->with('exito', 'Devolución de herramienta registrada.');
    }
}

