@extends('plantillas.app')

@section('title', "Repuesto: {$repuesto->nombre}")

@section('content_header')
    <div class="d-flex flex-wrap justify-content-between align-items-center gap-2">
        <div class="d-flex align-items-center gap-2">
            <h1 class="m-0 text-amason-petrol fw-bold">{{ $repuesto->nombre }}</h1>
            @if ($repuesto->activo)
                <span class="badge badge-amason-petrol">Activo</span>
            @else
                <span class="badge badge-amason-red">Inactivo</span>
            @endif
        </div>
        <div class="d-flex flex-wrap gap-2">
            @can('inventario.mover')
                <a href="{{ route('movimientos-inventario.crear', ['repuesto_id' => $repuesto->id]) }}" class="btn btn-outline-primary">
                    <i class="bi bi-arrow-left-right me-1"></i>Mover Stock
                </a>
            @endcan
            @can('repuestos.editar')
                <a href="{{ route('repuestos.editar', $repuesto) }}" class="btn btn-amason-petrol">
                    <i class="bi bi-pencil-square me-1"></i>Editar
                </a>
            @endcan
            <a href="{{ route('repuestos.index') }}" class="btn btn-outline-primary">
                <i class="bi bi-arrow-left me-1"></i>Volver
            </a>
        </div>
    </div>
@stop

@section('content')
    <div class="row g-4">
        <div class="col-lg-5">
            <div class="card card-outline card-primary shadow-sm h-100">
                <div class="card-header bg-amason-petrol text-white">
                    <h3 class="card-title fw-bold mb-0"><i class="bi bi-box-seam me-2"></i>Ficha del Repuesto</h3>
                </div>
                <div class="card-body">
                    <dl class="row mb-0 small">
                        <dt class="col-sm-5 text-muted">SKU / Código</dt>
                        <dd class="col-sm-7 fw-bold">{{ $repuesto->sku }}</dd>

                        <dt class="col-sm-5 text-muted">Marca</dt>
                        <dd class="col-sm-7">{{ $repuesto->marca ?: '—' }}</dd>

                        <dt class="col-sm-5 text-muted">Categoría</dt>
                        <dd class="col-sm-7">{{ $repuesto->categoria ?: 'General' }}</dd>

                        <dt class="col-sm-5 text-muted">Vehículos Compatibles</dt>
                        <dd class="col-sm-7">{{ $repuesto->vehiculos_compatibles ?: 'Universal / No especificado' }}</dd>

                        <dt class="col-sm-5 text-muted">Ubicación en Almacén</dt>
                        <dd class="col-sm-7">{{ $repuesto->ubicacion ?: '—' }}</dd>

                        <dt class="col-sm-5 text-muted">Stock Actual / Mínimo</dt>
                        <dd class="col-sm-7">
                            <span class="fw-bold {{ $repuesto->stock_actual <= $repuesto->stock_minimo ? 'text-amason-red' : 'text-amason-petrol' }}">
                                {{ $repuesto->stock_actual }} {{ $repuesto->unidad }}
                            </span>
                            <span class="text-muted">/ Mín: {{ $repuesto->stock_minimo }}</span>
                        </dd>

                        <dt class="col-sm-5 text-muted">Precio Costo</dt>
                        <dd class="col-sm-7">S/ {{ number_format((float) $repuesto->precio_costo, 2) }}</dd>

                        <dt class="col-sm-5 text-muted">Precio Venta</dt>
                        <dd class="col-sm-7 mb-0 fw-bold text-amason-petrol">S/ {{ number_format((float) $repuesto->precio_venta, 2) }}</dd>
                    </dl>
                </div>
            </div>
        </div>

        <div class="col-lg-7">
            <div class="card card-outline card-primary shadow-sm h-100">
                <div class="card-header bg-white">
                    <h3 class="card-title fw-bold text-amason-petrol mb-0"><i class="bi bi-clock-history me-2"></i>Kardex / Últimos Movimientos</h3>
                </div>
                <div class="card-body p-0">
                    <div class="table-responsive">
                        <table class="table table-hover mb-0 align-middle">
                            <thead class="table-light">
                                <tr>
                                    <th>Fecha</th>
                                    <th>Tipo</th>
                                    <th>Motivo</th>
                                    <th class="text-end">Cantidad</th>
                                    <th class="text-end">Saldo</th>
                                    <th class="text-end">Acción</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse ($repuesto->movimientos as $movimiento)
                                    @php $insignia = \App\Support\InsigniaEstado::movimiento($movimiento->tipo); @endphp
                                    <tr>
                                        <td>{{ $movimiento->fecha_movimiento?->format('d/m/Y H:i') }}</td>
                                        <td><span class="badge {{ $insignia['clase'] }}">{{ $insignia['etiqueta'] }}</span></td>
                                        <td>{{ $movimiento->motivo ?: '—' }}</td>
                                        <td class="text-end fw-semibold">{{ number_format((float) $movimiento->cantidad, 2) }}</td>
                                        <td class="text-end">{{ number_format((float) $movimiento->stock_posterior, 2) }}</td>
                                        <td class="text-end">
                                            <a href="{{ route('movimientos-inventario.ver', $movimiento) }}" class="btn btn-sm btn-outline-primary" title="Ver movimiento">
                                                <i class="bi bi-eye"></i>
                                            </a>
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="6" class="text-center py-4 text-muted">No registra movimientos de inventario.</td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
@stop
