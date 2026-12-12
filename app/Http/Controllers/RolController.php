<?php

namespace App\Http\Controllers;

use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;

class RolController extends Controller
{
    public function index(): View
    {
        $roles = Role::with('permissions')
            ->withCount('users')
            ->orderBy('name')
            ->get();

        return view('roles.index', compact('roles'));
    }

    public function ver(Role $rol): View
    {
        $rol->load(['permissions', 'users']);
        $permisosAgrupados = $rol->permissions
            ->sortBy('name')
            ->groupBy(fn (Permission $perm) => explode('.', $perm->name)[0]);
        $etiquetasModulos = $this->etiquetasModulos();

        return view('roles.show', compact('rol', 'permisosAgrupados', 'etiquetasModulos'));
    }

    public function editar(Role $rol): View
    {
        $permisos = Permission::orderBy('name')->get();
        $permisosAgrupados = $permisos->groupBy(fn (Permission $perm) => explode('.', $perm->name)[0]);
        $asignados = $rol->permissions->pluck('name')->all();
        $etiquetasModulos = $this->etiquetasModulos();

        return view('roles.edit', compact('rol', 'permisosAgrupados', 'asignados', 'etiquetasModulos'));
    }

    /**
     * @return array<string, string>
     */
    private function etiquetasModulos(): array
    {
        return [
            'panel' => 'Panel Principal',
            'usuarios' => 'Usuarios',
            'roles' => 'Roles y Permisos',
            'clientes' => 'Clientes',
            'vehiculos' => 'Vehículos e Historial',
            'proveedores' => 'Proveedores',
            'tecnicos' => 'Técnicos',
            'servicios' => 'Servicios',
            'ordenes_trabajo' => 'Órdenes de Trabajo',
            'herramientas' => 'Herramientas',
            'repuestos' => 'Repuestos',
            'inventario' => 'Movimientos de Stock',
            'comprobantes' => 'Facturación Electrónica',
            'reportes' => 'Reportes',
        ];
    }

    public function actualizar(Request $request, Role $rol): RedirectResponse
    {
        $validados = $request->validate([
            'permisos' => ['nullable', 'array'],
            'permisos.*' => ['string', 'exists:permisos,name'],
        ]);

        $permisos = $validados['permisos'] ?? [];

        if ($rol->name === 'Administrador' && ! in_array('roles.editar', $permisos, true)) {
            $permisos[] = 'roles.editar';
            $permisos[] = 'roles.ver';
        }

        $rol->syncPermissions($permisos);

        return redirect()
            ->route('roles.index')
            ->with('exito', "Permisos del rol {$rol->name} actualizados correctamente.");
    }
}

