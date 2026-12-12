<?php

namespace Database\Seeders;

use App\Models\Usuario;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;
use Spatie\Permission\PermissionRegistrar;

class RolPermisoSeeder extends Seeder
{
    public function run(): void
    {
        app(PermissionRegistrar::class)->forgetCachedPermissions();

        $permisos = [
            'panel.ver',

            // Usuarios y Roles 
            'usuarios.ver',
            'usuarios.crear',
            'usuarios.editar',
            'usuarios.eliminar',
            'roles.ver',
            'roles.editar',

            // Maestros 
            'clientes.ver',
            'clientes.crear',
            'clientes.editar',
            'clientes.eliminar',
            'vehiculos.ver',
            'vehiculos.crear',
            'vehiculos.editar',
            'vehiculos.eliminar',
            'vehiculos.historial',
            'proveedores.ver',
            'proveedores.crear',
            'proveedores.editar',
            'proveedores.eliminar',
            'tecnicos.ver',
            'tecnicos.crear',
            'tecnicos.editar',
            'tecnicos.eliminar',
            'servicios.ver',
            'servicios.crear',
            'servicios.editar',
            'servicios.eliminar',

            // Órdenes de trabajo 
            'ordenes_trabajo.ver',
            'ordenes_trabajo.crear',
            'ordenes_trabajo.editar',
            'ordenes_trabajo.eliminar',
            'ordenes_trabajo.asignar_tecnicos',
            'ordenes_trabajo.registrar_actividades',

            // Herramientas y Repuestos 
            'herramientas.ver',
            'herramientas.crear',
            'herramientas.editar',
            'herramientas.eliminar',
            'herramientas.asignar',
            'repuestos.ver',
            'repuestos.crear',
            'repuestos.editar',
            'repuestos.eliminar',
            'inventario.mover',

            // Facturación y Reportes 
            'comprobantes.ver',
            'comprobantes.crear',
            'reportes.ver',
        ];

        foreach ($permisos as $permiso) {
            Permission::firstOrCreate([
                'name' => $permiso,
                'guard_name' => 'web',
            ]);
        }

        $rolesPermisos = [
            'Administrador' => $permisos,
            'Recepcionista' => [
                'panel.ver',
                'clientes.ver',
                'clientes.crear',
                'clientes.editar',
                'vehiculos.ver',
                'vehiculos.crear',
                'vehiculos.editar',
                'vehiculos.historial',
                'servicios.ver',
                'tecnicos.ver',
                'ordenes_trabajo.ver',
                'ordenes_trabajo.crear',
                'ordenes_trabajo.editar',
                'ordenes_trabajo.asignar_tecnicos',
                'repuestos.ver',
            ],
            'Tecnico' => [
                'panel.ver',
                'vehiculos.ver',
                'vehiculos.historial',
                'ordenes_trabajo.ver',
                'ordenes_trabajo.registrar_actividades',
                'herramientas.ver',
                'repuestos.ver',
            ],
            'Almacenero' => [
                'panel.ver',
                'proveedores.ver',
                'proveedores.crear',
                'proveedores.editar',
                'herramientas.ver',
                'herramientas.crear',
                'herramientas.editar',
                'herramientas.asignar',
                'repuestos.ver',
                'repuestos.crear',
                'repuestos.editar',
                'inventario.mover',
                'reportes.ver',
            ],
            'Facturacion' => [
                'panel.ver',
                'clientes.ver',
                'clientes.crear',
                'clientes.editar',
                'ordenes_trabajo.ver',
                'comprobantes.ver',
                'comprobantes.crear',
                'reportes.ver',
            ],
        ];

        foreach ($rolesPermisos as $nombreRol => $listaPermisos) {
            $rol = Role::firstOrCreate([
                'name' => $nombreRol,
                'guard_name' => 'web',
            ]);
            $rol->syncPermissions($listaPermisos);
        }

        $admin = Usuario::firstOrCreate(
            ['correo' => 'admin@gmail.com'],
            [
                'nombre' => 'Administrador AMASON',
                'telefono' => '999000000',
                'contrasena' => Hash::make('123456'),
                'activo' => true,
            ]
        );

        $admin->syncRoles(['Administrador']);
    }
}

