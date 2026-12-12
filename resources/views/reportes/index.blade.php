@extends('plantillas.app')

@section('title', 'Reportes Operativos')

@section('content_header')
    <div class="d-flex flex-wrap justify-content-between align-items-center gap-2">
        <h1 class="m-0 text-amason-petrol fw-bold">Reportes de Servicios e Inventario</h1>
        <div class="d-flex flex-wrap gap-2 no-print">
            <a href="{{ route('reportes.servicios.csv', ['desde' => $desde, 'hasta' => $hasta, 'estado' => $estado]) }}" class="btn btn-amason-petrol">
                <i class="bi bi-file-earmark-spreadsheet me-1"></i>Exportar Servicios CSV
            </a>
            <a href="{{ route('reportes.inventario.csv') }}" class="btn btn-amason-red">
                <i class="bi bi-file-earmark-arrow-down me-1"></i>Exportar Inventario CSV
            </a>
            <button type="button" class="btn btn-outline-primary" onclick="window.print()">
                <i class="bi bi-printer me-1"></i>Imprimir
            </button>
        </div>
    </div>
@stop

@section('content')
    <div class="card card-outline card-primary shadow-sm mb-4 no-print">
        <div class="card-body">
            <form action="{{ route('reportes.index') }}" method="GET" class="row g-3 align-items-end">
                <div class="col-md-3">
                    <label for="desde" class="form-label">Desde</label>
                    <input type="date" name="desde" id="desde" class="form-control" value="{{ $desde }}" required>
                </div>
                <div class="col-md-3">
                    <label for="hasta" class="form-label">Hasta</label>
                    <input type="date" name="hasta" id="hasta" class="form-control" value="{{ $hasta }}" required>
                </div>
                <div class="col-md-3">
                    <label for="estado" class="form-label">Estado de Orden</label>
                    <select name="estado" id="estado" class="form-select">
                        <option value="">Todos</option>
                        @foreach ([
                            'pendiente' => 'Pendiente',
                            'en_proceso' => 'En Proceso',
                            'pausada' => 'Pausada',
                            'finalizada' => 'Finalizada',
                            'facturada' => 'Facturada',
                            'anulada' => 'Anulada',
                        ] as $val => $lbl)
                            <option value="{{ $val }}" @selected($estado === $val)>{{ $lbl }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-3 d-flex gap-2">
                    <button type="submit" class="btn btn-amason-petrol flex-grow-1">
                        <i class="bi bi-funnel me-1"></i>Generar Reporte
                    </button>
                    <a href="{{ route('reportes.index') }}" class="btn btn-outline-primary">Hoy/Mes</a>
                </div>
            </form>
        </div>
    </div>

    <div class="row g-3 mb-4">
        <div class="col-sm-6 col-xl-3">
            <div class="card border-0 shadow-sm bg-amason-petrol text-white h-100">
                <div class="card-body">
                    <div class="small text-white-50 text-uppercase">Órdenes en el Período</div>
                    <div class="fs-3 fw-bold">{{ $resumen['cantidad_ordenes'] }}</div>
                    <div class="small">Facturación estimada: S/ {{ number_format($resumen['total_ordenes'], 2) }}</div>
                </div>
            </div>
        </div>
        <div class="col-sm-6 col-xl-3">
            <div class="card border-0 shadow-sm bg-amason-white-petrol h-100">
                <div class="card-body">
                    <div class="small text-muted text-uppercase">Desglose Servicios / Repuestos</div>
                    <div class="fs-5 fw-bold text-amason-petrol">Srv: S/ {{ number_format($resumen['total_servicios'], 2) }}</div>
                    <div class="small fw-semibold text-amason-red">Rep: S/ {{ number_format($resumen['total_repuestos'], 2) }}</div>
                </div>
            </div>
        </div>
        <div class="col-sm-6 col-xl-3">
            <div class="card border-0 shadow-sm bg-amason-white-petrol h-100">
                <div class="card-body">
                    <div class="small text-muted text-uppercase">Valorización Inventario</div>
                    <div class="fs-3 fw-bold text-amason-petrol">S/ {{ number_format($resumen['valor_inventario'], 2) }}</div>
                    <div class="small text-muted">Movimientos período: {{ $resumen['cantidad_movimientos'] }}</div>
                </div>
            </div>
        </div>
        <div class="col-sm-6 col-xl-3">
            <div class="card border-0 shadow-sm bg-amason-red text-white h-100">
                <div class="card-body">
                    <div class="small text-white-50 text-uppercase">Repuestos Stock Crítico</div>
                    <div class="fs-3 fw-bold">{{ $resumen['cantidad_stock_bajo'] }}</div>
                    <div class="small">En nivel mínimo o agotados</div>
                </div>
            </div>
        </div>
    </div>

    <div class="card card-outline card-primary shadow-sm mb-4">
        <div class="card-header bg-white d-flex justify-content-between align-items-center">
            <h3 class="card-title fw-bold text-amason-petrol mb-0">
                <i class="bi bi-wrench-adjustable-circle me-2"></i>Detalle de Órdenes de Trabajo ({{ $desde }} al {{ $hasta }})
            </h3>
            <span class="badge badge-amason-petrol">{{ $ordenesTrabajo->count() }} registros</span>
        </div>
        <div class="card-body table-responsive p-0">
            <table class="table table-hover align-middle mb-0 amason-table">
                <thead>
                    <tr>
                        <th>Código OT</th>
                        <th>Ingreso</th>
                        <th>Cliente</th>
                        <th>Placa</th>
                        <th>Técnicos</th>
                        <th>Estado</th>
                        <th class="text-end">Servicios</th>
                        <th class="text-end">Repuestos</th>
                        <th class="text-end">Total</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($ordenesTrabajo as $orden)
                        @php $insignia = \App\Support\InsigniaEstado::ordenTrabajo($orden->estado); @endphp
                        <tr>
                            <td><a href="{{ route('ordenes-trabajo.ver', $orden) }}" class="fw-bold text-amason-petrol text-decoration-none">{{ $orden->codigo }}</a></td>
                            <td class="small text-nowrap">{{ $orden->fecha_ingreso?->format('d/m/Y H:i') }}</td>
                            <td>{{ $orden->cliente?->nombre }}</td>
                            <td><span class="badge bg-white text-amason-petrol border border-primary">{{ $orden->vehiculo?->placa }}</span></td>
                            <td class="small">{{ $orden->tecnicos->pluck('nombre_completo')->implode(', ') ?: '—' }}</td>
                            <td><span class="badge {{ $insignia['clase'] }}">{{ $insignia['etiqueta'] }}</span></td>
                            <td class="text-end">S/ {{ number_format((float) $orden->total_servicios, 2) }}</td>
                            <td class="text-end">S/ {{ number_format((float) $orden->total_repuestos, 2) }}</td>
                            <td class="text-end fw-bold text-amason-petrol">S/ {{ number_format((float) $orden->total_general, 2) }}</td>
                        </tr>
                    @empty
                        <tr><td colspan="9" class="text-center py-4 text-muted">No hay órdenes de trabajo en el rango seleccionado.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <div class="card card-outline card-danger shadow-sm">
        <div class="card-header bg-white d-flex justify-content-between align-items-center">
            <h3 class="card-title fw-bold text-amason-red mb-0">
                <i class="bi bi-boxes me-2"></i>Situación Actual de Inventario de Repuestos
            </h3>
            <span class="badge badge-amason-red">{{ $repuestos->count() }} repuestos activos</span>
        </div>
        <div class="card-body table-responsive p-0">
            <table class="table table-hover align-middle mb-0 amason-table">
                <thead>
                    <tr>
                        <th>SKU</th>
                        <th>Repuesto</th>
                        <th class="text-center">Stock Actual</th>
                        <th class="text-center">Stock Mínimo</th>
                        <th class="text-end">Costo Unit.</th>
                        <th class="text-end">Valorizado</th>
                        <th>Alerta</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($repuestos as $repuesto)
                        @php $esStockBajo = $repuesto->stock_actual <= $repuesto->stock_minimo; @endphp
                        <tr class="{{ $esStockBajo ? 'bg-amason-white-red' : '' }}">
                            <td><span class="badge bg-white text-amason-petrol border">{{ $repuesto->sku }}</span></td>
                            <td class="fw-semibold">{{ $repuesto->nombre }} {{ $repuesto->marca ? "({$repuesto->marca})" : '' }}</td>
                            <td class="text-center fw-bold">{{ $repuesto->stock_actual }} {{ $repuesto->unidad }}</td>
                            <td class="text-center text-muted">{{ $repuesto->stock_minimo }} {{ $repuesto->unidad }}</td>
                            <td class="text-end">S/ {{ number_format((float) $repuesto->precio_costo, 2) }}</td>
                            <td class="text-end fw-semibold text-amason-petrol">S/ {{ number_format((float) ($repuesto->stock_actual * $repuesto->precio_costo), 2) }}</td>
                            <td>
                                @if ($esStockBajo)
                                    <span class="badge badge-amason-red">Reabastecer</span>
                                @else
                                    <span class="badge badge-amason-petrol">Óptimo</span>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="7" class="text-center py-4 text-muted">No hay repuestos activos en inventario.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
@stop

