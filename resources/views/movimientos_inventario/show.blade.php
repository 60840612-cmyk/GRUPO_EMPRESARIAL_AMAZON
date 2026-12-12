@extends('plantillas.app')

@section('title', "Movimiento de Inventario #{$movimiento->id}")

@section('content_header')
    @php $insignia = \App\Support\InsigniaEstado::movimiento($movimiento->tipo); @endphp
    <div class="d-flex flex-wrap justify-content-between align-items-center gap-2">
        <div class="d-flex align-items-center gap-2">
            <h1 class="m-0 text-amason-petrol fw-bold">Movimiento #{{ $movimiento->id }}</h1>
            <span class="badge {{ $insignia['clase'] }} fs-6">{{ $insignia['etiqueta'] }}</span>
        </div>
        <a href="{{ route('movimientos-inventario.index') }}" class="btn btn-outline-primary">
            <i class="bi bi-arrow-left me-1"></i>Volver
        </a>
    </div>
@stop

@section('content')
    <div class="row g-4">
        <div class="col-lg-6">
            <div class="card card-outline card-primary shadow-sm h-100">
                <div class="card-header bg-amason-petrol text-white">
                    <h3 class="card-title fw-bold mb-0"><i class="bi bi-arrow-left-right me-2"></i>Detalle del Movimiento</h3>
                </div>
                <div class="card-body">
                    <dl class="row mb-0 small">
                        <dt class="col-sm-5 text-muted">Fecha y Hora</dt>
                        <dd class="col-sm-7 fw-semibold">{{ $movimiento->fecha_movimiento?->format('d/m/Y H:i') }}</dd>

                        <dt class="col-sm-5 text-muted">Repuesto</dt>
                        <dd class="col-sm-7">
                            @if ($movimiento->repuesto)
                                <a href="{{ route('repuestos.ver', $movimiento->repuesto) }}" class="text-decoration-none text-amason-petrol fw-bold">
                                    {{ $movimiento->repuesto->sku }} - {{ $movimiento->repuesto->nombre }}
                                </a>
                            @else
                                —
                            @endif
                        </dd>

                        <dt class="col-sm-5 text-muted">Tipo / Motivo</dt>
                        <dd class="col-sm-7">{{ $insignia['etiqueta'] }} ({{ $movimiento->motivo ?: 'Sin especificar' }})</dd>

                        <dt class="col-sm-5 text-muted">Cantidad Movida</dt>
                        <dd class="col-sm-7 fw-bold text-amason-petrol">{{ number_format((float) $movimiento->cantidad, 2) }}</dd>

                        <dt class="col-sm-5 text-muted">Costo Unitario</dt>
                        <dd class="col-sm-7">S/ {{ number_format((float) $movimiento->costo_unitario, 2) }}</dd>

                        <dt class="col-sm-5 text-muted">Stock Anterior -> Posterior</dt>
                        <dd class="col-sm-7">
                            {{ number_format((float) $movimiento->stock_anterior, 2) }} ->
                            <strong class="text-amason-petrol">{{ number_format((float) $movimiento->stock_posterior, 2) }}</strong>
                        </dd>
                    </dl>
                </div>
            </div>
        </div>

        <div class="col-lg-6">
            <div class="card card-outline card-primary shadow-sm h-100">
                <div class="card-header bg-white">
                    <h3 class="card-title fw-bold text-amason-petrol mb-0"><i class="bi bi-link-45deg me-2"></i>Referencias y Trazabilidad</h3>
                </div>
                <div class="card-body">
                    <dl class="row mb-0 small">
                        <dt class="col-sm-5 text-muted">Documento de Referencia</dt>
                        <dd class="col-sm-7">{{ $movimiento->documento_referencia ?: '—' }}</dd>

                        <dt class="col-sm-5 text-muted">Proveedor</dt>
                        <dd class="col-sm-7">
                            @if ($movimiento->proveedor)
                                <a href="{{ route('proveedores.ver', $movimiento->proveedor) }}" class="text-decoration-none text-amason-petrol fw-semibold">
                                    {{ $movimiento->proveedor->razon_social }}
                                </a>
                            @else
                                —
                            @endif
                        </dd>

                        <dt class="col-sm-5 text-muted">Orden de Trabajo</dt>
                        <dd class="col-sm-7">
                            @if ($movimiento->ordenTrabajo)
                                <a href="{{ route('ordenes-trabajo.ver', $movimiento->ordenTrabajo) }}" class="text-decoration-none text-amason-petrol fw-bold">
                                    {{ $movimiento->ordenTrabajo->codigo }}
                                </a>
                            @else
                                —
                            @endif
                        </dd>

                        <dt class="col-sm-5 text-muted">Registrado por</dt>
                        <dd class="col-sm-7">{{ $movimiento->usuario?->nombre ?: 'Sistema' }}</dd>

                        <dt class="col-sm-5 text-muted">Observaciones</dt>
                        <dd class="col-sm-7 mb-0">{{ $movimiento->observaciones ?: 'Sin observaciones adicionales.' }}</dd>
                    </dl>
                </div>
            </div>
        </div>
    </div>
@stop

