<?php

namespace App\Http\Controllers;

use App\Models\Cliente;
use App\Models\Herramienta;
use App\Models\OrdenTrabajo;
use App\Models\Repuesto;
use App\Models\Tecnico;
use App\Models\Usuario;
use App\Models\Vehiculo;
use Illuminate\View\View;

class PanelController extends Controller
{
    public function inicio(): View
    {
        $estadisticas = [
            'usuarios_activos' => Usuario::where('activo', true)->count(),
            'clientes' => Cliente::where('activo', true)->count(),
            'vehiculos' => Vehiculo::count(),
            'tecnicos' => Tecnico::where('activo', true)->count(),
            'ordenes_abiertas' => OrdenTrabajo::whereIn('estado', ['pendiente', 'en_proceso', 'pausada'])->count(),
            'repuestos_stock_bajo' => Repuesto::where('activo', true)->stockBajo()->count(),
            'herramientas_asignadas' => Herramienta::where('estado', 'asignada')->count(),
        ];

        $repuestosStockBajo = Repuesto::where('activo', true)
            ->stockBajo()
            ->orderBy('stock_actual')
            ->limit(6)
            ->get();

        $ultimasOrdenes = OrdenTrabajo::with(['cliente', 'vehiculo'])
            ->orderByDesc('fecha_ingreso')
            ->limit(6)
            ->get();

        return view('panel', compact('estadisticas', 'repuestosStockBajo', 'ultimasOrdenes'));
    }
}

