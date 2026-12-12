@extends('plantillas.app')

@section('title', "Servicio: {$servicio->nombre}")

@section('content_header')
    <div class="d-flex flex-wrap justify-content-between align-items-center gap-2">
        <div class="d-flex align-items-center gap-2">
            <h1 class="m-0 text-amason-petrol fw-bold">{{ $servicio->nombre }}</h1>
            @if ($servicio->activo)
                <span class="badge badge-amason-petrol">Activo</span>
            @else
                <span class="badge badge-amason-red">Inactivo</span>
            @endif
        </div>
        <div class="d-flex flex-wrap gap-2">
            @can('servicios.editar')
                <a href="{{ route('servicios.editar', $servicio) }}" class="btn btn-amason-petrol">
                    <i class="bi bi-pencil-square me-1"></i>Editar
                </a>
            @endcan
            <a href="{{ route('servicios.index') }}" class="btn btn-outline-primary">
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
                    <h3 class="card-title fw-bold mb-0"><i class="bi bi-wrench me-2"></i>Detalle del Servicio</h3>
                </div>
                <div class="card-body">
                    <dl class="row mb-0 small">
                        <dt class="col-sm-5 text-muted">Código</dt>
                        <dd class="col-sm-7 fw-bold">{{ $servicio->codigo }}</dd>

                        <dt class="col-sm-5 text-muted">Nombre</dt>
                        <dd class="col-sm-7 fw-semibold">{{ $servicio->nombre }}</dd>

                        <dt class="col-sm-5 text-muted">Categoría</dt>
                        <dd class="col-sm-7">{{ $servicio->categoria ?: 'General' }}</dd>

                        <dt class="col-sm-5 text-muted">Tarifa Base</dt>
                        <dd class="col-sm-7 fw-bold text-amason-petrol">S/ {{ number_format((float) $servicio->precio_base, 2) }}</dd>

                        <dt class="col-sm-5 text-muted">Tiempo Estimado</dt>
                        <dd class="col-sm-7">{{ $servicio->minutos_estimados }} minutos</dd>

                        <dt class="col-sm-5 text-muted">Descripción</dt>
                        <dd class="col-sm-7 mb-0">{{ $servicio->descripcion ?: 'Sin descripción registrada.' }}</dd>
                    </dl>
                </div>
            </div>
        </div>

        <div class="col-lg-7">
            <div class="card card-outline card-primary shadow-sm h-100">
                <div class="card-header bg-white">
                    <h3 class="card-title fw-bold text-amason-petrol mb-0"><i class="bi bi-receipt me-2"></i>Órdenes donde se Aplicó</h3>
                </div>
                <div class="card-body p-0">
                    <div class="table-responsive">
                        <table class="table table-hover mb-0 align-middle">
                            <thead class="table-light">
                                <tr>
                                    <th>Orden de Trabajo</th>
                                    <th class="text-end">Cantidad</th>
                                    <th class="text-end">Precio Unit.</th>
                                    <th class="text-end">Subtotal</th>
                                    <th class="text-end">Acción</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse ($servicio->ordenTrabajoServicios->take(12) as $detalle)
                                    <tr>
                                        <td class="fw-bold text-amason-petrol">{{ $detalle->ordenTrabajo?->codigo ?: '—' }}</td>
                                        <td class="text-end">{{ number_format((float) $detalle->cantidad, 2) }}</td>
                                        <td class="text-end">S/ {{ number_format((float) $detalle->precio_unitario, 2) }}</td>
                                        <td class="text-end fw-semibold">S/ {{ number_format((float) $detalle->subtotal, 2) }}</td>
                                        <td class="text-end">
                                            @if ($detalle->ordenTrabajo)
                                                <a href="{{ route('ordenes-trabajo.ver', $detalle->ordenTrabajo) }}" class="btn btn-sm btn-outline-primary" title="Ver orden">
                                                    <i class="bi bi-eye"></i>
                                                </a>
                                            @endif
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="5" class="text-center py-4 text-muted">Este servicio aún no ha sido incluido en ninguna orden.</td>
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
