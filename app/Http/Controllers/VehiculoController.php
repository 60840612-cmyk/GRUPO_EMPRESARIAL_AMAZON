<?php

namespace App\Http\Controllers;

use App\Http\Requests\VehiculoRequest;
use App\Models\Cliente;
use App\Models\Vehiculo;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class VehiculoController extends Controller
{
    public function index(Request $request): View
    {
        $busqueda = trim((string) $request->query('buscar', ''));

        $vehiculos = Vehiculo::with('cliente')
            ->when($busqueda !== '', function ($consulta) use ($busqueda) {
                $consulta->where(function ($sub) use ($busqueda) {
                    $sub->where('placa', 'like', "%{$busqueda}%")
                        ->orWhere('marca', 'like', "%{$busqueda}%")
                        ->orWhere('modelo', 'like', "%{$busqueda}%")
                        ->orWhere('vin', 'like', "%{$busqueda}%")
                        ->orWhereHas('cliente', fn ($q) => $q->where('nombre', 'like', "%{$busqueda}%"));
                });
            })
            ->orderByDesc('id')
            ->paginate(12)
            ->withQueryString();

        return view('vehiculos.index', compact('vehiculos', 'busqueda'));
    }

    public function crear(): View
    {
        $clientes = Cliente::where('activo', true)
            ->orderBy('nombre')
            ->get(['id', 'numero_documento', 'nombre']);

        return view('vehiculos.create', compact('clientes'));
    }

    public function ver(Vehiculo $vehiculo): View
    {
        $vehiculo->load([
            'cliente',
            'ordenesTrabajo' => fn ($q) => $q->latest('fecha_ingreso')->limit(10),
        ]);

        return view('vehiculos.show', compact('vehiculo'));
    }

    public function guardar(VehiculoRequest $request): RedirectResponse
    {
        $vehiculo = Vehiculo::create($request->validated());

        return redirect()
            ->route('vehiculos.index')
            ->with('exito', "Vehículo {$vehiculo->placa} registrado correctamente.");
    }

    public function editar(Vehiculo $vehiculo): View
    {
        $clientes = Cliente::where('activo', true)
            ->orWhere('id', $vehiculo->cliente_id)
            ->orderBy('nombre')
            ->get(['id', 'numero_documento', 'nombre']);

        return view('vehiculos.edit', compact('vehiculo', 'clientes'));
    }

    public function actualizar(VehiculoRequest $request, Vehiculo $vehiculo): RedirectResponse
    {
        $vehiculo->update($request->validated());

        return redirect()
            ->route('vehiculos.index')
            ->with('exito', "Vehículo {$vehiculo->placa} actualizado correctamente.");
    }

    public function eliminar(Vehiculo $vehiculo): RedirectResponse
    {
        if ($vehiculo->ordenesTrabajo()->exists()) {
            return back()->with('error', 'No se puede eliminar este vehículo porque tiene órdenes de trabajo registradas.');
        }

        $vehiculo->delete();

        return redirect()
            ->route('vehiculos.index')
            ->with('exito', 'Vehículo eliminado correctamente.');
    }

    /**
     * R20: Consultar el historial de servicios de los vehículos por placa/VIN o vehículo seleccionado.
     */
    public function historial(Request $request): View
    {
        $consultaPlaca = strtoupper(trim((string) $request->query('placa', '')));
        $vehiculoId = $request->query('vehiculo_id');

        $listaVehiculos = Vehiculo::with('cliente:id,nombre')
            ->orderBy('placa')
            ->get(['id', 'cliente_id', 'placa', 'marca', 'modelo', 'anio']);

        $vehiculo = null;
        if ($vehiculoId) {
            $vehiculo = Vehiculo::with('cliente')->find($vehiculoId);
        } elseif ($consultaPlaca !== '') {
            $vehiculo = Vehiculo::with('cliente')
                ->where('placa', 'like', "%{$consultaPlaca}%")
                ->orWhere('vin', 'like', "%{$consultaPlaca}%")
                ->first();
        }

        $ordenesTrabajo = collect();
        if ($vehiculo) {
            $ordenesTrabajo = $vehiculo->ordenesTrabajo()
                ->with(['servicios.servicio', 'repuestos.repuesto', 'tecnicos', 'actividades.tecnico'])
                ->orderByDesc('fecha_ingreso')
                ->get();
        }

        $esHistorial = true;

        return view('vehiculos.show', compact('esHistorial', 'listaVehiculos', 'vehiculo', 'ordenesTrabajo', 'consultaPlaca'));
    }
}

