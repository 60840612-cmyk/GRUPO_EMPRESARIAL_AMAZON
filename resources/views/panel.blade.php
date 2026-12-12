@extends('plantillas.app')

@section('title', 'Panel Principal')

@section('content_header')
    <div class="row align-items-center">
        <div class="col-sm-6">
            <h1 class="m-0 text-amason-petrol fw-bold">Panel Principal</h1>
        </div>
        <div class="col-sm-6 text-sm-end mt-2 mt-sm-0">
            <span class="badge badge-amason-petrol amason-badge-role px-3 py-2">
                <i class="bi bi-person-badge me-1"></i>
                Rol: {{ auth()->user()->getRoleNames()->implode(', ') ?: 'Sin rol asignado' }}
            </span>
        </div>
    </div>
@stop

@section('content')
    <div class="row g-3 mb-4">
        <div class="col-12 col-sm-6 col-xl-3">
            <div class="small-box bg-amason-petrol amason-kpi-card shadow-sm">
                <div class="inner">
                    <h3>{{ $estadisticas['ordenes_abiertas'] }}</h3>
                    <p>Órdenes de Trabajo Activas</p>
                </div>
                <i class="small-box-icon bi bi-wrench-adjustable-circle"></i>
                @can('ordenes_trabajo.ver')
                    <a href="{{ route('ordenes-trabajo.index') }}" class="small-box-footer text-white text-decoration-none">
                        Ver órdenes <i class="bi bi-arrow-right-circle"></i>
                    </a>
                @else
                    <span class="small-box-footer opacity-75">Órdenes de taller</span>
                @endcan
            </div>
        </div>

        <div class="col-12 col-sm-6 col-xl-3">
            <div class="small-box bg-amason-white-petrol amason-kpi-card shadow-sm">
                <div class="inner">
                    <h3>{{ $estadisticas['clientes'] }}</h3>
                    <p>Clientes Activos</p>
                </div>
                <i class="small-box-icon bi bi-person-vcard text-amason-petrol"></i>
                @can('clientes.ver')
                    <a href="{{ route('clientes.index') }}" class="small-box-footer text-amason-petrol fw-semibold text-decoration-none">
                        Ver clientes <i class="bi bi-arrow-right-circle"></i>
                    </a>
                @else
                    <span class="small-box-footer text-amason-petrol">Catálogo de clientes</span>
                @endcan
            </div>
        </div>

        <div class="col-12 col-sm-6 col-xl-3">
            <div class="small-box bg-amason-red amason-kpi-card shadow-sm">
                <div class="inner">
                    <h3>{{ $estadisticas['repuestos_stock_bajo'] }}</h3>
                    <p>Repuestos en Stock Mínimo</p>
                </div>
                <i class="small-box-icon bi bi-exclamation-triangle"></i>
                @can('repuestos.ver')
                    <a href="{{ route('repuestos.index', ['solo_stock_bajo' => 1]) }}" class="small-box-footer text-white text-decoration-none">
                        Revisar alertas <i class="bi bi-arrow-right-circle"></i>
                    </a>
                @else
                    <span class="small-box-footer opacity-75">Alertas de almacén</span>
                @endcan
            </div>
        </div>

        <div class="col-12 col-sm-6 col-xl-3">
            <div class="small-box bg-amason-white-red amason-kpi-card shadow-sm">
                <div class="inner">
                    <h3>{{ $estadisticas['herramientas_asignadas'] }}</h3>
                    <p>Herramientas Prestadas</p>
                </div>
                <i class="small-box-icon bi bi-clipboard-check text-amason-red"></i>
                @can('herramientas.ver')
                    <a href="{{ route('asignaciones-herramientas.index') }}" class="small-box-footer text-amason-red fw-semibold text-decoration-none">
                        Ver préstamos <i class="bi bi-arrow-right-circle"></i>
                    </a>
                @else
                    <span class="small-box-footer text-amason-petrol">Control de herramientas</span>
                @endcan
            </div>
        </div>
    </div>

    <div class="row g-3 mb-3">
        <div class="col-lg-7">
            <div class="card card-outline card-primary shadow-sm h-100">
                <div class="card-header bg-white d-flex justify-content-between align-items-center">
                    <h3 class="card-title mb-0 text-amason-petrol fw-semibold">
                        <i class="bi bi-wrench-adjustable me-2 text-amason-red"></i>Últimas Órdenes de Trabajo
                    </h3>
                    @can('ordenes_trabajo.crear')
                        <a href="{{ route('ordenes-trabajo.crear') }}" class="btn btn-sm btn-amason-petrol">
                            <i class="bi bi-plus-lg me-1"></i>Nueva OT
                        </a>
                    @endcan
                </div>
                <div class="card-body table-responsive p-0">
                    <table class="table table-hover align-middle mb-0 amason-table">
                        <thead>
                            <tr>
                                <th>Código</th>
                                <th>Placa</th>
                                <th>Cliente</th>
                                <th>Estado</th>
                                <th class="text-end">Total</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse ($ultimasOrdenes as $orden)
                                @php $insignia = \App\Support\InsigniaEstado::ordenTrabajo($orden->estado); @endphp
                                <tr>
                                    <td class="fw-semibold">
                                        @can('ordenes_trabajo.ver')
                                            <a href="{{ route('ordenes-trabajo.ver', $orden) }}" class="text-decoration-none text-amason-petrol">
                                                {{ $orden->codigo }}
                                            </a>
                                        @else
                                            {{ $orden->codigo }}
                                        @endcan
                                    </td>
                                    <td>{{ $orden->vehiculo?->placa }}</td>
                                    <td>{{ $orden->cliente?->nombre }}</td>
                                    <td><span class="badge {{ $insignia['clase'] }}">{{ $insignia['etiqueta'] }}</span></td>
                                    <td class="text-end">S/ {{ number_format((float) $orden->total_general, 2) }}</td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="5" class="text-center py-4 text-muted">Aún no hay órdenes de trabajo registradas.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        <div class="col-lg-5">
            <div class="card card-outline card-danger shadow-sm h-100">
                <div class="card-header bg-white d-flex justify-content-between align-items-center">
                    <h3 class="card-title mb-0 text-amason-petrol fw-semibold">
                        <i class="bi bi-exclamation-triangle-fill me-2 text-amason-red"></i>Alertas de Stock Mínimo
                    </h3>
                    @can('inventario.mover')
                        <a href="{{ route('movimientos-inventario.crear') }}" class="btn btn-sm btn-amason-red">
                            <i class="bi bi-plus-lg me-1"></i>Ingreso
                        </a>
                    @endcan
                </div>
                <div class="card-body table-responsive p-0">
                    <table class="table table-hover align-middle mb-0 amason-table">
                        <thead>
                            <tr>
                                <th>Repuesto</th>
                                <th class="text-center">Stock</th>
                                <th class="text-center">Mínimo</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse ($repuestosStockBajo as $repuesto)
                                <tr>
                                    <td>
                                        <div class="fw-semibold">{{ $repuesto->nombre }}</div>
                                        <div class="small text-muted">{{ $repuesto->sku }}</div>
                                    </td>
                                    <td class="text-center">
                                        <span class="badge badge-amason-red">{{ $repuesto->stock_actual }} {{ $repuesto->unidad }}</span>
                                    </td>
                                    <td class="text-center">{{ $repuesto->stock_minimo }} {{ $repuesto->unidad }}</td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="3" class="text-center py-4 text-muted">Todos los repuestos superan su stock mínimo.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>

    <div class="row g-3">
        <div class="col-md-4">
            <div class="border rounded p-3 bg-white border-start border-4 border-primary shadow-sm">
                <div class="text-muted small">Vehículos registrados</div>
                <div class="fs-4 fw-bold text-amason-petrol">{{ $estadisticas['vehiculos'] }}</div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="border rounded p-3 bg-white border-start border-4 border-primary shadow-sm">
                <div class="text-muted small">Técnicos activos</div>
                <div class="fs-4 fw-bold text-amason-petrol">{{ $estadisticas['tecnicos'] }}</div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="border rounded p-3 bg-white border-start border-4 border-danger shadow-sm">
                <div class="text-muted small">Usuarios activos</div>
                <div class="fs-4 fw-bold text-amason-red">{{ $estadisticas['usuarios_activos'] }}</div>
            </div>
        </div>
    </div>
@stop
