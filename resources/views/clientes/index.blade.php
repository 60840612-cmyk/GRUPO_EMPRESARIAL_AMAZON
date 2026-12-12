@extends('plantillas.app')

@section('title', 'Clientes')

@section('content_header')
    <div class="row align-items-center">
        <div class="col-sm-6">
            <h1 class="m-0 text-amason-petrol fw-bold">Clientes</h1>
        </div>
        <div class="col-sm-6 text-sm-end mt-2 mt-sm-0">
            @can('clientes.crear')
                <a href="{{ route('clientes.crear') }}" class="btn btn-amason-petrol">
                    <i class="bi bi-plus-lg me-1"></i>Nuevo Cliente
                </a>
            @endcan
        </div>
    </div>
@stop

@section('content')
    <div class="card card-outline card-primary shadow-sm">
        <div class="card-header bg-white">
            <form action="{{ route('clientes.index') }}" method="GET" class="row g-2 align-items-center">
                <div class="col-md-5">
                    <div class="input-group">
                        <input
                            type="text"
                            name="buscar"
                            class="form-control"
                            placeholder="Buscar por documento, nombre, teléfono o correo..."
                            value="{{ $busqueda }}"
                            data-filtro-tabla="#tablaClientes"
                        >
                        <button type="submit" class="btn btn-outline-primary"><i class="bi bi-search"></i></button>
                        @if ($busqueda !== '')
                            <a href="{{ route('clientes.index') }}" class="btn btn-outline-danger"><i class="bi bi-x-lg"></i></a>
                        @endif
                    </div>
                </div>
            </form>
        </div>

        <div class="card-body table-responsive p-0">
            <table class="table table-hover align-middle mb-0 amason-table" id="tablaClientes">
                <thead>
                    <tr>
                        <th>Documento</th>
                        <th>Cliente</th>
                        <th>Teléfono</th>
                        <th>Correo</th>
                        <th class="text-center">Vehículos</th>
                        <th>Estado</th>
                        <th class="text-end">Acciones</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($clientes as $cliente)
                        <tr data-buscable>
                            <td>
                                <span class="badge bg-white text-amason-petrol border me-1">{{ $cliente->tipo_documento }}</span>
                                <span class="fw-semibold">{{ $cliente->numero_documento }}</span>
                            </td>
                            <td>
                                <div class="fw-semibold">{{ $cliente->nombre }}</div>
                                @if ($cliente->nombre_comercial)
                                    <div class="small text-muted">{{ $cliente->nombre_comercial }}</div>
                                @endif
                            </td>
                            <td>{{ $cliente->telefono ?: '—' }}</td>
                            <td>{{ $cliente->correo ?: '—' }}</td>
                            <td class="text-center">
                                <span class="badge badge-amason-petrol">{{ $cliente->vehiculos_count }}</span>
                            </td>
                            <td>
                                @if ($cliente->activo)
                                    <span class="badge badge-amason-petrol">Activo</span>
                                @else
                                    <span class="badge badge-amason-red">Inactivo</span>
                                @endif
                            </td>
                            <td class="text-end text-nowrap">
                                @can('clientes.ver')
                                    <a href="{{ route('clientes.ver', $cliente) }}" class="btn btn-sm btn-outline-primary" title="Ver detalle">
                                        <i class="bi bi-eye"></i>
                                    </a>
                                @endcan
                                @can('clientes.editar')
                                    <a href="{{ route('clientes.editar', $cliente) }}" class="btn btn-sm btn-outline-primary" title="Editar">
                                        <i class="bi bi-pencil-square"></i>
                                    </a>
                                @endcan
                                @can('clientes.eliminar')
                                    <form
                                        action="{{ route('clientes.eliminar', $cliente) }}"
                                        method="POST"
                                        class="d-inline"
                                        data-confirmar="¿Eliminar al cliente {{ $cliente->nombre }}?"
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
                            <td colspan="7" class="text-center py-4 text-muted">No hay clientes registrados.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if ($clientes->hasPages())
            <div class="card-footer bg-white">{{ $clientes->links() }}</div>
        @endif
    </div>
@stop

