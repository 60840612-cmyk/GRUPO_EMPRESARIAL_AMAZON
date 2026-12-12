<?php

namespace App\Http\Controllers;

use App\Http\Requests\OrdenTrabajoRequest;
use App\Models\OrdenTrabajo;
use App\Models\OrdenTrabajoRepuesto;
use App\Models\OrdenTrabajoServicio;
use App\Models\Repuesto;
use App\Models\Servicio;
use App\Models\Tecnico;
use App\Models\Vehiculo;
use App\Services\ServicioOrdenTrabajo;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class OrdenTrabajoController extends Controller
{
    public function __construct(private readonly ServicioOrdenTrabajo $servicioOrdenTrabajo) {}

    public function index(Request $request): View
    {
        $busqueda = trim((string) $request->query('buscar', ''));
        $estado = trim((string) $request->query('estado', ''));

        $ordenesTrabajo = OrdenTrabajo::with(['cliente', 'vehiculo', 'tecnicos'])
            ->when($busqueda !== '', function ($consulta) use ($busqueda) {
                $consulta->where(function ($sub) use ($busqueda) {
                    $sub->where('codigo', 'like', "%{$busqueda}%")
                        ->orWhereHas('vehiculo', fn ($q) => $q->where('placa', 'like', "%{$busqueda}%"))
                        ->orWhereHas('cliente', fn ($q) => $q->where('nombre', 'like', "%{$busqueda}%"));
                });
            })
            ->when($estado !== '', fn ($q) => $q->where('estado', $estado))
            ->orderByDesc('id')
            ->paginate(12)
            ->withQueryString();

        return view('ordenes_trabajo.index', compact('ordenesTrabajo', 'busqueda', 'estado'));
    }

    public function crear(): View
    {
        $vehiculos = Vehiculo::with('cliente:id,nombre,numero_documento')->orderBy('placa')->get();
        $servicios = Servicio::where('activo', true)->orderBy('nombre')->get();
        $repuestos = Repuesto::where('activo', true)->where('stock_actual', '>', 0)->orderBy('nombre')->get();
        $tecnicos = Tecnico::where('activo', true)->orderBy('nombre_completo')->get();

        return view('ordenes_trabajo.create', compact('vehiculos', 'servicios', 'repuestos', 'tecnicos'));
    }

    public function guardar(OrdenTrabajoRequest $request): RedirectResponse
    {
        $orden = $this->servicioOrdenTrabajo->crear($request->validated(), $request->user());

        return redirect()
            ->route('ordenes-trabajo.ver', $orden)
            ->with('exito', "Orden de Trabajo {$orden->codigo} generada correctamente.");
    }

    public function ver(OrdenTrabajo $ordenTrabajo): View
    {
        $ordenTrabajo->load([
            'cliente',
            'vehiculo',
            'creador',
            'servicios.servicio',
            'repuestos.repuesto',
            'tecnicos',
            'actividades.tecnico',
            'actividades.ordenTrabajoServicio.servicio',
        ]);

        $servicios = Servicio::where('activo', true)->orderBy('nombre')->get();
        $repuestos = Repuesto::where('activo', true)->where('stock_actual', '>', 0)->orderBy('nombre')->get();
        $tecnicos = Tecnico::where('activo', true)->orderBy('nombre_completo')->get();

        return view('ordenes_trabajo.show', compact('ordenTrabajo', 'servicios', 'repuestos', 'tecnicos'));
    }

    public function editar(OrdenTrabajo $ordenTrabajo): View
    {
        $ordenTrabajo->load(['cliente', 'vehiculo', 'tecnicos']);
        $vehiculos = Vehiculo::with('cliente:id,nombre,numero_documento')->orderBy('placa')->get();
        $tecnicos = Tecnico::where('activo', true)->orderBy('nombre_completo')->get();

        return view('ordenes_trabajo.edit', compact('ordenTrabajo', 'vehiculos', 'tecnicos'));
    }

    public function actualizar(Request $request, OrdenTrabajo $ordenTrabajo): RedirectResponse
    {
        $validados = $request->validate([
            'vehiculo_id' => ['required', 'exists:vehiculos,id'],
            'kilometraje_ingreso' => ['required', 'integer', 'min:0'],
            'fecha_ingreso' => ['required', 'date'],
            'fecha_salida_estimada' => ['nullable', 'date', 'after_or_equal:fecha_ingreso'],
            'motivo_ingreso' => ['nullable', 'string'],
            'diagnostico' => ['nullable', 'string'],
            'observaciones' => ['nullable', 'string'],
            'estado' => ['required', 'in:pendiente,en_proceso,pausada,finalizada,facturada,anulada'],
            'tecnicos_ids' => ['nullable', 'array'],
            'tecnicos_ids.*' => ['exists:tecnicos,id'],
        ]);

        $vehiculo = Vehiculo::findOrFail($validados['vehiculo_id']);

        $ordenTrabajo->update([
            'cliente_id' => $vehiculo->cliente_id,
            'vehiculo_id' => $vehiculo->id,
            'kilometraje_ingreso' => (int) $validados['kilometraje_ingreso'],
            'fecha_ingreso' => $validados['fecha_ingreso'],
            'fecha_salida_estimada' => $validados['fecha_salida_estimada'] ?? null,
            'motivo_ingreso' => $validados['motivo_ingreso'] ?? null,
            'diagnostico' => $validados['diagnostico'] ?? null,
            'observaciones' => $validados['observaciones'] ?? null,
        ]);

        $this->servicioOrdenTrabajo->actualizarEstado($ordenTrabajo, $validados['estado']);
        $this->servicioOrdenTrabajo->sincronizarTecnicos($ordenTrabajo, $validados['tecnicos_ids'] ?? []);

        return redirect()
            ->route('ordenes-trabajo.ver', $ordenTrabajo)
            ->with('exito', "Orden de Trabajo {$ordenTrabajo->codigo} actualizada correctamente.");
    }

    public function actualizarEstado(Request $request, OrdenTrabajo $ordenTrabajo): RedirectResponse
    {
        $validados = $request->validate([
            'estado' => ['required', 'in:pendiente,en_proceso,pausada,finalizada,facturada,anulada'],
        ]);

        $this->servicioOrdenTrabajo->actualizarEstado($ordenTrabajo, $validados['estado']);

        return redirect()
            ->route('ordenes-trabajo.ver', $ordenTrabajo)
            ->with('exito', 'Estado de la orden actualizado correctamente.');
    }

    public function sincronizarTecnicos(Request $request, OrdenTrabajo $ordenTrabajo): RedirectResponse
    {
        $validados = $request->validate([
            'tecnicos_ids' => ['nullable', 'array'],
            'tecnicos_ids.*' => ['exists:tecnicos,id'],
        ]);

        $this->servicioOrdenTrabajo->sincronizarTecnicos($ordenTrabajo, $validados['tecnicos_ids'] ?? []);

        return redirect()
            ->route('ordenes-trabajo.ver', $ordenTrabajo)
            ->with('exito', 'Técnicos asignados actualizados correctamente.');
    }

    public function agregarServicio(Request $request, OrdenTrabajo $ordenTrabajo): RedirectResponse
    {
        $validados = $request->validate([
            'servicio_id' => ['required', 'exists:servicios,id'],
            'cantidad' => ['required', 'integer', 'min:1'],
            'precio_unitario' => ['nullable', 'numeric', 'min:0'],
            'descripcion' => ['nullable', 'string', 'max:255'],
        ]);

        $this->servicioOrdenTrabajo->agregarServicio($ordenTrabajo, $validados);

        return redirect()
            ->route('ordenes-trabajo.ver', $ordenTrabajo)
            ->with('exito', 'Servicio agregado a la orden.');
    }

    public function quitarServicio(OrdenTrabajo $ordenTrabajo, OrdenTrabajoServicio $filaServicio): RedirectResponse
    {
        $this->servicioOrdenTrabajo->quitarServicio($ordenTrabajo, $filaServicio);

        return redirect()
            ->route('ordenes-trabajo.ver', $ordenTrabajo)
            ->with('exito', 'Servicio retirado de la orden.');
    }

    public function agregarRepuesto(Request $request, OrdenTrabajo $ordenTrabajo): RedirectResponse
    {
        $validados = $request->validate([
            'repuesto_id' => ['required', 'exists:repuestos,id'],
            'cantidad' => ['required', 'integer', 'min:1'],
            'precio_unitario' => ['nullable', 'numeric', 'min:0'],
        ]);

        $this->servicioOrdenTrabajo->agregarRepuesto($ordenTrabajo, $validados, $request->user());

        return redirect()
            ->route('ordenes-trabajo.ver', $ordenTrabajo)
            ->with('exito', 'Repuesto asignado y descontado del stock.');
    }

    public function quitarRepuesto(Request $request, OrdenTrabajo $ordenTrabajo, OrdenTrabajoRepuesto $filaRepuesto): RedirectResponse
    {
        $this->servicioOrdenTrabajo->quitarRepuesto($ordenTrabajo, $filaRepuesto, $request->user());

        return redirect()
            ->route('ordenes-trabajo.ver', $ordenTrabajo)
            ->with('exito', 'Repuesto devuelto al almacén y retirado de la orden.');
    }

    public function agregarActividad(Request $request, OrdenTrabajo $ordenTrabajo): RedirectResponse
    {
        $validados = $request->validate([
            'tecnico_id' => ['required', 'exists:tecnicos,id'],
            'orden_trabajo_servicio_id' => ['nullable', 'exists:orden_trabajo_servicios,id'],
            'descripcion' => ['required', 'string'],
            'fecha_inicio' => ['nullable', 'date'],
            'fecha_fin' => ['nullable', 'date', 'after_or_equal:fecha_inicio'],
            'horas_trabajadas' => ['nullable', 'numeric', 'min:0', 'max:999'],
            'observaciones' => ['nullable', 'string'],
        ]);

        $this->servicioOrdenTrabajo->agregarActividad($ordenTrabajo, $validados);

        return redirect()
            ->route('ordenes-trabajo.ver', $ordenTrabajo)
            ->with('exito', 'Actividad del técnico registrada.');
    }

    public function eliminar(OrdenTrabajo $ordenTrabajo): RedirectResponse
    {
        if ($ordenTrabajo->repuestos()->exists()) {
            return back()->with('error', 'Retira primero los repuestos consumidos antes de eliminar la orden.');
        }

        $ordenTrabajo->delete();

        return redirect()
            ->route('ordenes-trabajo.index')
            ->with('exito', 'Orden de trabajo eliminada.');
    }
}

