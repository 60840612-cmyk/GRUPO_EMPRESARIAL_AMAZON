@extends('plantillas.app')

@section('title', 'Vehículos')

@section('content_header')
    <div class="row align-items-center">
        <div class="col-sm-6">
            <h1 class="m-0 text-amason-petrol fw-bold">Vehículos</h1>
        </div>
        <div class="col-sm-6 text-sm-end mt-2 mt-sm-0">
            @can('vehiculos.historial')
                <a href="{{ route('vehiculos.historial') }}" class="btn btn-outline-primary me-2">
                    <i class="bi bi-clock-history me-1"></i>Historial
                </a>
            @endcan
            @can('vehiculos.crear')
                <a href="{{ route('vehiculos.crear') }}" class="btn btn-amason-petrol">
                    <i class="bi bi-plus-lg me-1"></i>Nuevo Vehículo
                </a>
            @endcan
        </div>
    </div>
@stop

@section('content')
    <div class="card card-outline card-primary shadow-sm">
        <div class="card-header bg-white">
            <form action="{{ route('vehiculos.index') }}" method="GET" class="row g-2 align-items-center">
                <div class="col-md-5">
                    <div class="input-group">
                        <input
                            type="text"
                            name="buscar"
                            class="form-control"
                            placeholder="Buscar por placa, marca, modelo, VIN o cliente..."
                            value="{{ $busqueda }}"
                            data-filtro-tabla="#tablaVehiculos"
                        >
                        <button type="submit" class="btn btn-outline-primary"><i class="bi bi-search"></i></button>
                        @if ($busqueda !== '')
                            <a href="{{ route('vehiculos.index') }}" class="btn btn-outline-danger"><i class="bi bi-x-lg"></i></a>
                        @endif
                    </div>
                </div>
            </form>
        </div>

        <div class="card-body table-responsive p-0">
            <table class="table table-hover align-middle mb-0 amason-table" id="tablaVehiculos">
                <thead>
                    <tr>
                        <th>Placa</th>
                        <th>Marca / Modelo</th>
                        <th>Año</th>
                        <th>Propietario</th>
                        <th>Combustible</th>
                        <th class="text-end">Kilometraje</th>
                        <th class="text-end">Acciones</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($vehiculos as $vehiculo)
                        <tr data-buscable>
                            <td><span class="badge badge-amason-petrol">{{ $vehiculo->placa }}</span></td>
                            <td>
                                <div class="fw-semibold">{{ $vehiculo->marca }} {{ $vehiculo->modelo }}</div>
                                @if ($vehiculo->vin)
                                    <div class="small text-muted">VIN: {{ $vehiculo->vin }}</div>
                                @endif
                            </td>
                            <td>{{ $vehiculo->anio ?: '—' }}</td>
                            <td>{{ $vehiculo->cliente?->nombre }}</td>
                            <td>{{ $vehiculo->tipo_combustible ?: '—' }}</td>
                            <td class="text-end">{{ number_format($vehiculo->kilometraje_actual) }} km</td>
                            <td class="text-end text-nowrap">
                                @can('vehiculos.ver')
                                    <a href="{{ route('vehiculos.ver', $vehiculo) }}" class="btn btn-sm btn-outline-primary" title="Ver detalle">
                                        <i class="bi bi-eye"></i>
                                    </a>
                                @endcan
                                @can('vehiculos.historial')
                                    <a href="{{ route('vehiculos.historial', ['vehiculo_id' => $vehiculo->id]) }}" class="btn btn-sm btn-outline-primary" title="Ver historial">
                                        <i class="bi bi-clock-history"></i>
                                    </a>
                                @endcan
                                @can('vehiculos.editar')
                                    <a href="{{ route('vehiculos.editar', $vehiculo) }}" class="btn btn-sm btn-outline-primary" title="Editar">
                                        <i class="bi bi-pencil-square"></i>
                                    </a>
                                @endcan
                                @can('vehiculos.eliminar')
                                    <form
                                        action="{{ route('vehiculos.eliminar', $vehiculo) }}"
                                        method="POST"
                                        class="d-inline"
                                        data-confirmar="¿Eliminar el vehículo {{ $vehiculo->placa }}?"
                                    >
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-sm btn-outline-danger" title="Eliminar">
                                            <i class="bi bi-trash"></i>
                                        </button>
                                    </form>
                                @endcan
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="text-center py-4 text-muted">No hay vehículos registrados.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if ($vehiculos->hasPages())
            <div class="card-footer bg-white">{{ $vehiculos->links() }}</div>
        @endif
    </div>
@stop

