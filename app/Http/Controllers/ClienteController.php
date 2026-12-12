<?php

namespace App\Http\Controllers;

use App\Http\Requests\ClienteRequest;
use App\Models\Cliente;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ClienteController extends Controller
{
    public function index(Request $request): View
    {
        $busqueda = trim((string) $request->query('buscar', ''));

        $clientes = Cliente::withCount('vehiculos')
            ->when($busqueda !== '', function ($consulta) use ($busqueda) {
                $consulta->where(function ($sub) use ($busqueda) {
                    $sub->where('numero_documento', 'like', "%{$busqueda}%")
                        ->orWhere('nombre', 'like', "%{$busqueda}%")
                        ->orWhere('telefono', 'like', "%{$busqueda}%");
                });
            })
            ->orderByDesc('id')
            ->paginate(12)
            ->withQueryString();

        return view('clientes.index', compact('clientes', 'busqueda'));
    }

    public function crear(): View
    {
        return view('clientes.create');
    }

    public function ver(Cliente $cliente): View
    {
        $cliente->load([
            'vehiculos',
            'ordenesTrabajo' => fn ($q) => $q->with('vehiculo')->latest('fecha_ingreso')->limit(10),
        ]);

        return view('clientes.show', compact('cliente'));
    }

    public function guardar(ClienteRequest $request): RedirectResponse
    {
        $datos = $request->validated();
        $datos['activo'] = $request->boolean('activo', true);

        $cliente = Cliente::create($datos);

        return redirect()
            ->route('clientes.index')
            ->with('exito', "Cliente {$cliente->nombre} registrado correctamente.");
    }

    public function editar(Cliente $cliente): View
    {
        return view('clientes.edit', compact('cliente'));
    }

    public function actualizar(ClienteRequest $request, Cliente $cliente): RedirectResponse
    {
        $datos = $request->validated();
        $datos['activo'] = $request->boolean('activo');

        $cliente->update($datos);

        return redirect()
            ->route('clientes.index')
            ->with('exito', "Cliente {$cliente->nombre} actualizado correctamente.");
    }

    public function eliminar(Cliente $cliente): RedirectResponse
    {
        if ($cliente->vehiculos()->exists() || $cliente->ordenesTrabajo()->exists()) {
            return back()->with('error', 'No se puede eliminar este cliente porque tiene vehículos u órdenes de trabajo asociadas.');
        }

        $cliente->delete();

        return redirect()
            ->route('clientes.index')
            ->with('exito', 'Cliente eliminado correctamente.');
    }
}

