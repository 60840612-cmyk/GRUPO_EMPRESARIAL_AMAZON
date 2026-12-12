<?php

use App\Http\Controllers\AsignacionHerramientaController;
use App\Http\Controllers\Autenticacion\IngresoController;
use App\Http\Controllers\ClienteController;
use App\Http\Controllers\HerramientaController;
use App\Http\Controllers\MovimientoInventarioController;
use App\Http\Controllers\OrdenTrabajoController;
use App\Http\Controllers\PanelController;
use App\Http\Controllers\PerfilController;
use App\Http\Controllers\ProveedorController;
use App\Http\Controllers\ReporteController;
use App\Http\Controllers\RepuestoController;
use App\Http\Controllers\RolController;
use App\Http\Controllers\ServicioController;
use App\Http\Controllers\TecnicoController;
use App\Http\Controllers\UsuarioController;
use App\Http\Controllers\VehiculoController;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return Auth::check()
        ? redirect()->route('panel')
        : redirect()->route('ingresar');
});

Route::middleware('guest')->group(function () {
    Route::get('/ingresar', [IngresoController::class, 'mostrarFormulario'])->name('ingresar');
    Route::post('/ingresar', [IngresoController::class, 'ingresar'])->name('ingresar.intentar');
});

Route::middleware(['auth', 'activo'])->group(function () {
    Route::post('/salir', [IngresoController::class, 'salir'])->name('salir');

    Route::get('/panel', [PanelController::class, 'inicio'])
        ->middleware('permiso:panel.ver')
        ->name('panel');

    Route::get('/perfil', [PerfilController::class, 'editar'])->name('perfil.editar');
    Route::put('/perfil', [PerfilController::class, 'actualizar'])->name('perfil.actualizar');

    // Usuarios y Roles
    Route::get('/usuarios', [UsuarioController::class, 'index'])->middleware('permiso:usuarios.ver')->name('usuarios.index');
    Route::get('/usuarios/crear', [UsuarioController::class, 'crear'])->middleware('permiso:usuarios.crear')->name('usuarios.crear');
    Route::post('/usuarios', [UsuarioController::class, 'guardar'])->middleware('permiso:usuarios.crear')->name('usuarios.guardar');
    Route::get('/usuarios/{usuario}', [UsuarioController::class, 'ver'])->middleware('permiso:usuarios.ver')->name('usuarios.ver');
    Route::get('/usuarios/{usuario}/editar', [UsuarioController::class, 'editar'])->middleware('permiso:usuarios.editar')->name('usuarios.editar');
    Route::put('/usuarios/{usuario}', [UsuarioController::class, 'actualizar'])->middleware('permiso:usuarios.editar')->name('usuarios.actualizar');
    Route::delete('/usuarios/{usuario}', [UsuarioController::class, 'eliminar'])->middleware('permiso:usuarios.eliminar')->name('usuarios.eliminar');

    Route::get('/roles', [RolController::class, 'index'])->middleware('permiso:roles.ver')->name('roles.index');
    Route::get('/roles/{rol}', [RolController::class, 'ver'])->middleware('permiso:roles.ver')->name('roles.ver');
    Route::get('/roles/{rol}/editar', [RolController::class, 'editar'])->middleware('permiso:roles.editar')->name('roles.editar');
    Route::put('/roles/{rol}', [RolController::class, 'actualizar'])->middleware('permiso:roles.editar')->name('roles.actualizar');

    // Clientes
    Route::get('/clientes', [ClienteController::class, 'index'])->middleware('permiso:clientes.ver')->name('clientes.index');
    Route::get('/clientes/crear', [ClienteController::class, 'crear'])->middleware('permiso:clientes.crear')->name('clientes.crear');
    Route::post('/clientes', [ClienteController::class, 'guardar'])->middleware('permiso:clientes.crear')->name('clientes.guardar');
    Route::get('/clientes/{cliente}', [ClienteController::class, 'ver'])->middleware('permiso:clientes.ver')->name('clientes.ver');
    Route::get('/clientes/{cliente}/editar', [ClienteController::class, 'editar'])->middleware('permiso:clientes.editar')->name('clientes.editar');
    Route::put('/clientes/{cliente}', [ClienteController::class, 'actualizar'])->middleware('permiso:clientes.editar')->name('clientes.actualizar');
    Route::delete('/clientes/{cliente}', [ClienteController::class, 'eliminar'])->middleware('permiso:clientes.eliminar')->name('clientes.eliminar');

    // Vehículos e Historial
    Route::get('/vehiculos/historial', [VehiculoController::class, 'historial'])->middleware('permiso:vehiculos.historial')->name('vehiculos.historial');
    Route::get('/vehiculos', [VehiculoController::class, 'index'])->middleware('permiso:vehiculos.ver')->name('vehiculos.index');
    Route::get('/vehiculos/crear', [VehiculoController::class, 'crear'])->middleware('permiso:vehiculos.crear')->name('vehiculos.crear');
    Route::post('/vehiculos', [VehiculoController::class, 'guardar'])->middleware('permiso:vehiculos.crear')->name('vehiculos.guardar');
    Route::get('/vehiculos/{vehiculo}', [VehiculoController::class, 'ver'])->middleware('permiso:vehiculos.ver')->name('vehiculos.ver');
    Route::get('/vehiculos/{vehiculo}/editar', [VehiculoController::class, 'editar'])->middleware('permiso:vehiculos.editar')->name('vehiculos.editar');
    Route::put('/vehiculos/{vehiculo}', [VehiculoController::class, 'actualizar'])->middleware('permiso:vehiculos.editar')->name('vehiculos.actualizar');
    Route::delete('/vehiculos/{vehiculo}', [VehiculoController::class, 'eliminar'])->middleware('permiso:vehiculos.eliminar')->name('vehiculos.eliminar');

    // Proveedores
    Route::get('/proveedores', [ProveedorController::class, 'index'])->middleware('permiso:proveedores.ver')->name('proveedores.index');
    Route::get('/proveedores/crear', [ProveedorController::class, 'crear'])->middleware('permiso:proveedores.crear')->name('proveedores.crear');
    Route::post('/proveedores', [ProveedorController::class, 'guardar'])->middleware('permiso:proveedores.crear')->name('proveedores.guardar');
    Route::get('/proveedores/{proveedor}', [ProveedorController::class, 'ver'])->middleware('permiso:proveedores.ver')->name('proveedores.ver');
    Route::get('/proveedores/{proveedor}/editar', [ProveedorController::class, 'editar'])->middleware('permiso:proveedores.editar')->name('proveedores.editar');
    Route::put('/proveedores/{proveedor}', [ProveedorController::class, 'actualizar'])->middleware('permiso:proveedores.editar')->name('proveedores.actualizar');
    Route::delete('/proveedores/{proveedor}', [ProveedorController::class, 'eliminar'])->middleware('permiso:proveedores.eliminar')->name('proveedores.eliminar');

    // Técnicos
    Route::get('/tecnicos', [TecnicoController::class, 'index'])->middleware('permiso:tecnicos.ver')->name('tecnicos.index');
    Route::get('/tecnicos/crear', [TecnicoController::class, 'crear'])->middleware('permiso:tecnicos.crear')->name('tecnicos.crear');
    Route::post('/tecnicos', [TecnicoController::class, 'guardar'])->middleware('permiso:tecnicos.crear')->name('tecnicos.guardar');
    Route::get('/tecnicos/{tecnico}', [TecnicoController::class, 'ver'])->middleware('permiso:tecnicos.ver')->name('tecnicos.ver');
    Route::get('/tecnicos/{tecnico}/editar', [TecnicoController::class, 'editar'])->middleware('permiso:tecnicos.editar')->name('tecnicos.editar');
    Route::put('/tecnicos/{tecnico}', [TecnicoController::class, 'actualizar'])->middleware('permiso:tecnicos.editar')->name('tecnicos.actualizar');
    Route::delete('/tecnicos/{tecnico}', [TecnicoController::class, 'eliminar'])->middleware('permiso:tecnicos.eliminar')->name('tecnicos.eliminar');

    // Servicios
    Route::get('/servicios', [ServicioController::class, 'index'])->middleware('permiso:servicios.ver')->name('servicios.index');
    Route::get('/servicios/crear', [ServicioController::class, 'crear'])->middleware('permiso:servicios.crear')->name('servicios.crear');
    Route::post('/servicios', [ServicioController::class, 'guardar'])->middleware('permiso:servicios.crear')->name('servicios.guardar');
    Route::get('/servicios/{servicio}', [ServicioController::class, 'ver'])->middleware('permiso:servicios.ver')->name('servicios.ver');
    Route::get('/servicios/{servicio}/editar', [ServicioController::class, 'editar'])->middleware('permiso:servicios.editar')->name('servicios.editar');
    Route::put('/servicios/{servicio}', [ServicioController::class, 'actualizar'])->middleware('permiso:servicios.editar')->name('servicios.actualizar');
    Route::delete('/servicios/{servicio}', [ServicioController::class, 'eliminar'])->middleware('permiso:servicios.eliminar')->name('servicios.eliminar');

    // Herramientas y Préstamos
    Route::get('/herramientas', [HerramientaController::class, 'index'])->middleware('permiso:herramientas.ver')->name('herramientas.index');
    Route::get('/herramientas/crear', [HerramientaController::class, 'crear'])->middleware('permiso:herramientas.crear')->name('herramientas.crear');
    Route::post('/herramientas', [HerramientaController::class, 'guardar'])->middleware('permiso:herramientas.crear')->name('herramientas.guardar');
    Route::get('/herramientas/{herramienta}', [HerramientaController::class, 'ver'])->middleware('permiso:herramientas.ver')->name('herramientas.ver');
    Route::get('/herramientas/{herramienta}/editar', [HerramientaController::class, 'editar'])->middleware('permiso:herramientas.editar')->name('herramientas.editar');
    Route::put('/herramientas/{herramienta}', [HerramientaController::class, 'actualizar'])->middleware('permiso:herramientas.editar')->name('herramientas.actualizar');
    Route::delete('/herramientas/{herramienta}', [HerramientaController::class, 'eliminar'])->middleware('permiso:herramientas.eliminar')->name('herramientas.eliminar');

    Route::get('/asignaciones-herramientas', [AsignacionHerramientaController::class, 'index'])->middleware('permiso:herramientas.ver')->name('asignaciones-herramientas.index');
    Route::post('/asignaciones-herramientas', [AsignacionHerramientaController::class, 'guardar'])->middleware('permiso:herramientas.asignar')->name('asignaciones-herramientas.guardar');
    Route::post('/asignaciones-herramientas/{asignacion}/devolver', [AsignacionHerramientaController::class, 'devolver'])->middleware('permiso:herramientas.asignar')->name('asignaciones-herramientas.devolver');

    // Repuestos e Inventario / Kardex
    Route::get('/repuestos', [RepuestoController::class, 'index'])->middleware('permiso:repuestos.ver')->name('repuestos.index');
    Route::get('/repuestos/crear', [RepuestoController::class, 'crear'])->middleware('permiso:repuestos.crear')->name('repuestos.crear');
    Route::post('/repuestos', [RepuestoController::class, 'guardar'])->middleware('permiso:repuestos.crear')->name('repuestos.guardar');
    Route::get('/repuestos/{repuesto}', [RepuestoController::class, 'ver'])->middleware('permiso:repuestos.ver')->name('repuestos.ver');
    Route::get('/repuestos/{repuesto}/editar', [RepuestoController::class, 'editar'])->middleware('permiso:repuestos.editar')->name('repuestos.editar');
    Route::put('/repuestos/{repuesto}', [RepuestoController::class, 'actualizar'])->middleware('permiso:repuestos.editar')->name('repuestos.actualizar');
    Route::delete('/repuestos/{repuesto}', [RepuestoController::class, 'eliminar'])->middleware('permiso:repuestos.eliminar')->name('repuestos.eliminar');

    Route::get('/movimientos-inventario', [MovimientoInventarioController::class, 'index'])->middleware('permiso:inventario.mover')->name('movimientos-inventario.index');
    Route::get('/movimientos-inventario/crear', [MovimientoInventarioController::class, 'crear'])->middleware('permiso:inventario.mover')->name('movimientos-inventario.crear');
    Route::post('/movimientos-inventario', [MovimientoInventarioController::class, 'guardar'])->middleware('permiso:inventario.mover')->name('movimientos-inventario.guardar');
    Route::get('/movimientos-inventario/{movimiento}', [MovimientoInventarioController::class, 'ver'])->middleware('permiso:inventario.mover')->name('movimientos-inventario.ver');

    // Órdenes de Trabajo
    Route::get('/ordenes-trabajo', [OrdenTrabajoController::class, 'index'])->middleware('permiso:ordenes_trabajo.ver')->name('ordenes-trabajo.index');
    Route::get('/ordenes-trabajo/crear', [OrdenTrabajoController::class, 'crear'])->middleware('permiso:ordenes_trabajo.crear')->name('ordenes-trabajo.crear');
    Route::post('/ordenes-trabajo', [OrdenTrabajoController::class, 'guardar'])->middleware('permiso:ordenes_trabajo.crear')->name('ordenes-trabajo.guardar');
    Route::get('/ordenes-trabajo/{ordenTrabajo}', [OrdenTrabajoController::class, 'ver'])->middleware('permiso:ordenes_trabajo.ver')->name('ordenes-trabajo.ver');
    Route::get('/ordenes-trabajo/{ordenTrabajo}/editar', [OrdenTrabajoController::class, 'editar'])->middleware('permiso:ordenes_trabajo.editar')->name('ordenes-trabajo.editar');
    Route::put('/ordenes-trabajo/{ordenTrabajo}', [OrdenTrabajoController::class, 'actualizar'])->middleware('permiso:ordenes_trabajo.editar')->name('ordenes-trabajo.actualizar');
    Route::patch('/ordenes-trabajo/{ordenTrabajo}/estado', [OrdenTrabajoController::class, 'actualizarEstado'])->middleware('permiso:ordenes_trabajo.editar')->name('ordenes-trabajo.estado');
    Route::put('/ordenes-trabajo/{ordenTrabajo}/tecnicos', [OrdenTrabajoController::class, 'sincronizarTecnicos'])->middleware('permiso:ordenes_trabajo.asignar_tecnicos')->name('ordenes-trabajo.tecnicos');
    Route::post('/ordenes-trabajo/{ordenTrabajo}/servicios', [OrdenTrabajoController::class, 'agregarServicio'])->middleware('permiso:ordenes_trabajo.editar')->name('ordenes-trabajo.servicios.agregar');
    Route::delete('/ordenes-trabajo/{ordenTrabajo}/servicios/{filaServicio}', [OrdenTrabajoController::class, 'quitarServicio'])->middleware('permiso:ordenes_trabajo.editar')->name('ordenes-trabajo.servicios.quitar');
    Route::post('/ordenes-trabajo/{ordenTrabajo}/repuestos', [OrdenTrabajoController::class, 'agregarRepuesto'])->middleware('permiso:ordenes_trabajo.editar')->name('ordenes-trabajo.repuestos.agregar');
    Route::delete('/ordenes-trabajo/{ordenTrabajo}/repuestos/{filaRepuesto}', [OrdenTrabajoController::class, 'quitarRepuesto'])->middleware('permiso:ordenes_trabajo.editar')->name('ordenes-trabajo.repuestos.quitar');
    Route::post('/ordenes-trabajo/{ordenTrabajo}/actividades', [OrdenTrabajoController::class, 'agregarActividad'])->middleware('permiso:ordenes_trabajo.registrar_actividades')->name('ordenes-trabajo.actividades.agregar');
    Route::delete('/ordenes-trabajo/{ordenTrabajo}', [OrdenTrabajoController::class, 'eliminar'])->middleware('permiso:ordenes_trabajo.eliminar')->name('ordenes-trabajo.eliminar');

    // Reportes (R19)
    Route::get('/reportes', [ReporteController::class, 'index'])->middleware('permiso:reportes.ver')->name('reportes.index');
    Route::get('/reportes/servicios/csv', [ReporteController::class, 'exportarServiciosCsv'])->middleware('permiso:reportes.ver')->name('reportes.servicios.csv');
    Route::get('/reportes/inventario/csv', [ReporteController::class, 'exportarInventarioCsv'])->middleware('permiso:reportes.ver')->name('reportes.inventario.csv');
});
