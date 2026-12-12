@extends('plantillas.app')

@section('title', "Cliente: {$cliente->nombre}")

@section('content_header')
    <div class="d-flex flex-wrap justify-content-between align-items-center gap-2">
        <div class="d-flex align-items-center gap-2">
            <h1 class="m-0 text-amason-petrol fw-bold">{{ $cliente->nombre }}</h1>
            @if ($cliente->activo)
                <span class="badge badge-amason-petrol">Activo</span>
            @else
                <span class="badge badge-amason-red">Inactivo</span>
            @endif
        </div>
        <div class="d-flex flex-wrap gap-2">
            @can('clientes.editar')
                <a href="{{ route('clientes.editar', $cliente) }}" class="btn btn-amason-petrol">
                    <i class="bi bi-pencil-square me-1"></i>Editar
                </a>
            @endcan
            <a href="{{ route('clientes.index') }}" class="btn btn-outline-primary">
                <i class="bi bi-arrow-left me-1"></i>Volver
            </a>
        </div>
    </div>
@stop

@section('content')
    <div class="row g-4 mb-4">
        <div class="col-lg-5">
            <div class="card card-outline card-primary shadow-sm h-100">
                <div class="card-header bg-amason-petrol text-white">
                    <h3 class="card-title fw-bold mb-0"><i class="bi bi-person-vcard me-2"></i>Datos del Cliente</h3>
                </div>
                <div class="card-body">
                    <dl class="row mb-0 small">
                        <dt class="col-sm-4 text-muted">Documento</dt>
                        <dd class="col-sm-8 fw-semibold">{{ $cliente->tipo_documento }}: {{ $cliente->numero_documento }}</dd>

                        <dt class="col-sm-4 text-muted">Razón Social / Nombre</dt>
                        <dd class="col-sm-8">{{ $cliente->nombre }}</dd>

                        <dt class="col-sm-4 text-muted">Nombre Comercial</dt>
                        <dd class="col-sm-8">{{ $cliente->nombre_comercial ?: '—' }}</dd>

                        <dt class="col-sm-4 text-muted">Teléfono</dt>
                        <dd class="col-sm-8">{{ $cliente->telefono ?: '—' }}</dd>

                        <dt class="col-sm-4 text-muted">Correo</dt>
                        <dd class="col-sm-8">{{ $cliente->correo ?: '—' }}</dd>

                        <dt class="col-sm-4 text-muted">Dirección</dt>
                        <dd class="col-sm-8">{{ $cliente->direccion ?: '—' }}</dd>

                        <dt class="col-sm-4 text-muted">Observaciones</dt>
                        <dd class="col-sm-8 mb-0">{{ $cliente->observaciones ?: 'Sin observaciones.' }}</dd>
                    </dl>
                </div>
            </div>
        </div>

        <div class="col-lg-7">
            <div class="card card-outline card-primary shadow-sm h-100">
                <div class="card-header bg-white d-flex justify-content-between align-items-center">
                    <h3 class="card-title fw-bold text-amason-petrol mb-0"><i class="bi bi-car-front-fill me-2"></i>Vehículos Registrados ({{ $cliente->vehiculos->count() }})</h3>
                </div>
                <div class="card-body p-0">
                    <div class="table-responsive">
                        <table class="table table-hover table-sm mb-0 align-middle">
                            <thead class="table-light">
                                <tr>
                                    <th>Placa</th>
                                    <th>Marca / Modelo</th>
                                    <th>Año</th>
                                    <th>Kilometraje</th>
                                    <th class="text-end">Acción</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse ($cliente->vehiculos as $vehiculo)
                                    <tr>
                                        <td class="fw-bold text-amason-petrol">{{ $vehiculo->placa }}</td>
                                        <td>{{ $vehiculo->marca }} {{ $vehiculo->modelo }}</td>
                                        <td>{{ $vehiculo->anio ?: '—' }}</td>
                                        <td>{{ number_format($vehiculo->kilometraje_actual) }} km</td>
                                        <td class="text-end">
                                            <a href="{{ route('vehiculos.ver', $vehiculo) }}" class="btn btn-sm btn-outline-primary" title="Ver vehículo">
                                                <i class="bi bi-eye"></i>
                                            </a>
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="5" class="text-center py-3 text-muted small">Este cliente aún no tiene vehículos registrados.</td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="card card-outline card-primary shadow-sm">
        <div class="card-header bg-white">
            <h3 class="card-title fw-bold text-amason-petrol mb-0"><i class="bi bi-wrench-adjustable-circle me-2"></i>Últimas Órdenes de Trabajo</h3>
        </div>
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-hover mb-0 align-middle">
                    <thead class="table-light">
                        <tr>
                            <th>Código</th>
                            <th>Vehículo</th>
                            <th>Ingreso</th>
                            <th>Estado</th>
                            <th class="text-end">Total</th>
                            <th class="text-end">Acción</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($cliente->ordenesTrabajo as $orden)
                            @php $insignia = \App\Support\InsigniaEstado::ordenTrabajo($orden->estado); @endphp
                            <tr>
                                <td class="fw-bold text-amason-petrol">{{ $orden->codigo }}</td>
                                <td>{{ $orden->vehiculo?->placa }} {{ $orden->vehiculo ? "({$orden->vehiculo->marca})" : '' }}</td>
                                <td>{{ $orden->fecha_ingreso?->format('d/m/Y H:i') }}</td>
                                <td><span class="badge {{ $insignia['clase'] }}">{{ $insignia['etiqueta'] }}</span></td>
                                <td class="text-end fw-semibold">S/ {{ number_format((float) $orden->total_general, 2) }}</td>
                                <td class="text-end">
                                    <a href="{{ route('ordenes-trabajo.ver', $orden) }}" class="btn btn-sm btn-outline-primary" title="Ver orden">
                                        <i class="bi bi-eye"></i>
                                    </a>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="text-center py-4 text-muted">No registra órdenes de trabajo recientes.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
@stop
