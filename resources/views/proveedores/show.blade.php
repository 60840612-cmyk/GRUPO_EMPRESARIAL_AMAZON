@extends('plantillas.app')

@section('title', "Proveedor: {$proveedor->razon_social}")

@section('content_header')
    <div class="d-flex flex-wrap justify-content-between align-items-center gap-2">
        <div class="d-flex align-items-center gap-2">
            <h1 class="m-0 text-amason-petrol fw-bold">{{ $proveedor->razon_social }}</h1>
            @if ($proveedor->activo)
                <span class="badge badge-amason-petrol">Activo</span>
            @else
                <span class="badge badge-amason-red">Inactivo</span>
            @endif
        </div>
        <div class="d-flex flex-wrap gap-2">
            @can('proveedores.editar')
                <a href="{{ route('proveedores.editar', $proveedor) }}" class="btn btn-amason-petrol">
                    <i class="bi bi-pencil-square me-1"></i>Editar
                </a>
            @endcan
            <a href="{{ route('proveedores.index') }}" class="btn btn-outline-primary">
                <i class="bi bi-arrow-left me-1"></i>Volver
            </a>
        </div>
    </div>
@stop

@section('content')
    <div class="row g-4">
        <div class="col-lg-4">
            <div class="card card-outline card-primary shadow-sm h-100">
                <div class="card-header bg-amason-petrol text-white">
                    <h3 class="card-title fw-bold mb-0"><i class="bi bi-truck me-2"></i>Información del Proveedor</h3>
                </div>
                <div class="card-body">
                    <dl class="row mb-0 small">
                        <dt class="col-sm-4 text-muted">RUC</dt>
                        <dd class="col-sm-8 fw-bold">{{ $proveedor->ruc ?: '—' }}</dd>

                        <dt class="col-sm-4 text-muted">Razón Social</dt>
                        <dd class="col-sm-8">{{ $proveedor->razon_social }}</dd>

                        <dt class="col-sm-4 text-muted">Contacto</dt>
                        <dd class="col-sm-8">{{ $proveedor->nombre_contacto ?: '—' }}</dd>

                        <dt class="col-sm-4 text-muted">Teléfono</dt>
                        <dd class="col-sm-8">{{ $proveedor->telefono ?: '—' }}</dd>

                        <dt class="col-sm-4 text-muted">Correo</dt>
                        <dd class="col-sm-8">{{ $proveedor->correo ?: '—' }}</dd>

                        <dt class="col-sm-4 text-muted">Dirección</dt>
                        <dd class="col-sm-8 mb-0">{{ $proveedor->direccion ?: '—' }}</dd>
                    </dl>
                </div>
            </div>
        </div>

        <div class="col-lg-8">
            <div class="card card-outline card-primary shadow-sm h-100">
                <div class="card-header bg-white">
                    <h3 class="card-title fw-bold text-amason-petrol mb-0"><i class="bi bi-box-seam me-2"></i>Últimos Movimientos de Inventario Asociados</h3>
                </div>
                <div class="card-body p-0">
                    <div class="table-responsive">
                        <table class="table table-hover mb-0 align-middle">
                            <thead class="table-light">
                                <tr>
                                    <th>Fecha</th>
                                    <th>Repuesto</th>
                                    <th>Tipo</th>
                                    <th class="text-end">Cantidad</th>
                                    <th class="text-end">Costo Unit.</th>
                                    <th class="text-end">Acción</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse ($proveedor->movimientosInventario as $movimiento)
                                    @php $insignia = \App\Support\InsigniaEstado::movimiento($movimiento->tipo); @endphp
                                    <tr>
                                        <td>{{ $movimiento->fecha_movimiento?->format('d/m/Y H:i') }}</td>
                                        <td class="fw-semibold">{{ $movimiento->repuesto?->nombre ?: '—' }}</td>
                                        <td><span class="badge {{ $insignia['clase'] }}">{{ $insignia['etiqueta'] }}</span></td>
                                        <td class="text-end">{{ number_format((float) $movimiento->cantidad, 2) }}</td>
                                        <td class="text-end">S/ {{ number_format((float) $movimiento->costo_unitario, 2) }}</td>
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
