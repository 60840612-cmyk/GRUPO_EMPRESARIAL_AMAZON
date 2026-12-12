@extends('plantillas.app')

@section('title', 'Órdenes de Trabajo')

@section('content_header')
    <div class="row align-items-center">
        <div class="col-sm-6">
            <h1 class="m-0 text-amason-petrol fw-bold">Órdenes de Trabajo</h1>
        </div>
        <div class="col-sm-6 text-sm-end mt-2 mt-sm-0">
            @can('ordenes_trabajo.crear')
                <a href="{{ route('ordenes-trabajo.crear') }}" class="btn btn-amason-petrol">
                    <i class="bi bi-plus-lg me-1"></i>Nueva Orden de Trabajo
                </a>
            @endcan
        </div>
    </div>
@stop

@section('content')
    <div class="card card-outline card-primary shadow-sm">
        <div class="card-header bg-white">
            <form action="{{ route('ordenes-trabajo.index') }}" method="GET" class="row g-2 align-items-center">
                <div class="col-md-5">
                    <div class="input-group">
                        <input type="text" name="buscar" class="form-control" placeholder="Buscar por código OT, placa o cliente..." value="{{ $busqueda }}" data-filtro-tabla="#tablaOrdenesTrabajo">
                        <button type="submit" class="btn btn-outline-primary"><i class="bi bi-search"></i></button>
                    </div>
                </div>
                <div class="col-md-3">
                    <select name="estado" class="form-select" onchange="this.form.submit()">
                        <option value="">Todos los estados</option>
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
                @if ($busqueda !== '' || $estado !== '')
                    <div class="col-auto">
                        <a href="{{ route('ordenes-trabajo.index') }}" class="btn btn-outline-danger"><i class="bi bi-x-lg me-1"></i>Limpiar</a>
                    </div>
                @endif
            </form>
        </div>
        <div class="card-body table-responsive p-0">
            <table class="table table-hover align-middle mb-0 amason-table" id="tablaOrdenesTrabajo">
                <thead>
                    <tr>
                        <th>Código OT</th>
                        <th>Ingreso</th>
                        <th>Vehículo</th>
                        <th>Cliente</th>
                        <th>Técnicos</th>
                        <th class="text-end">Total</th>
                        <th>Estado</th>
                        <th class="text-end">Acciones</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($ordenesTrabajo as $orden)
                        @php $insignia = \App\Support\InsigniaEstado::ordenTrabajo($orden->estado); @endphp
                        <tr data-buscable>
                            <td>
                                <a href="{{ route('ordenes-trabajo.ver', $orden) }}" class="badge badge-amason-petrol text-decoration-none fs-6">
                                    {{ $orden->codigo }}
                                </a>
                            </td>
                            <td class="small text-nowrap">{{ $orden->fecha_ingreso?->format('d/m/Y H:i') }}</td>
                            <td>
                                <span class="badge bg-white text-amason-petrol border border-primary">{{ $orden->vehiculo?->placa }}</span>
                                <div class="small text-muted">{{ $orden->vehiculo?->marca }} {{ $orden->vehiculo?->modelo }}</div>
                            </td>
                            <td class="fw-semibold">{{ $orden->cliente?->nombre }}</td>
                            <td>
                                @forelse ($orden->tecnicos as $tecnico)
                                    <span class="badge bg-white text-amason-petrol border mb-1">{{ $tecnico->nombre_completo }}</span>
                                @empty
                                    <span class="text-muted small">Sin asignar</span>
                                @endforelse
                            </td>
                            <td class="text-end fw-bold text-amason-petrol text-nowrap">
                                S/ {{ number_format((float) $orden->total_general, 2) }}
                            </td>
                            <td><span class="badge {{ $insignia['clase'] }}">{{ $insignia['etiqueta'] }}</span></td>
                            <td class="text-end text-nowrap">
                                <a href="{{ route('ordenes-trabajo.ver', $orden) }}" class="btn btn-sm btn-amason-petrol" title="Gestionar orden">
                                    <i class="bi bi-eye me-1"></i>Ver / Gestionar
                                </a>
                                @can('ordenes_trabajo.editar')
                                    <a href="{{ route('ordenes-trabajo.editar', $orden) }}" class="btn btn-sm btn-outline-primary" title="Editar orden">
                                        <i class="bi bi-pencil-square"></i>
                                    </a>
                                @endcan
                                @can('ordenes_trabajo.eliminar')
                                    <form action="{{ route('ordenes-trabajo.eliminar', $orden) }}" method="POST" class="d-inline" data-confirmar="¿Eliminar la orden {{ $orden->codigo }}?">
                                        @csrf @method('DELETE')
                                        <button type="submit" class="btn btn-sm btn-outline-danger" title="Eliminar orden"><i class="bi bi-trash"></i></button>
                                    </form>
                                @endcan
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="8" class="text-center py-4 text-muted">No hay órdenes de trabajo registradas.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        @if ($ordenesTrabajo->hasPages())
            <div class="card-footer bg-white">{{ $ordenesTrabajo->links() }}</div>
        @endif
    </div>
@stop

