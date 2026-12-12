@extends('plantillas.app')

@section('title', 'Proveedores')

@section('content_header')
    <div class="row align-items-center">
        <div class="col-sm-6">
            <h1 class="m-0 text-amason-petrol fw-bold">Proveedores</h1>
        </div>
        <div class="col-sm-6 text-sm-end mt-2 mt-sm-0">
            @can('proveedores.crear')
                <a href="{{ route('proveedores.crear') }}" class="btn btn-amason-petrol">
                    <i class="bi bi-plus-lg me-1"></i>Nuevo Proveedor
                </a>
            @endcan
        </div>
    </div>
@stop

@section('content')
    <div class="card card-outline card-primary shadow-sm">
        <div class="card-header bg-white">
            <form action="{{ route('proveedores.index') }}" method="GET" class="row g-2 align-items-center">
                <div class="col-md-5">
                    <div class="input-group">
                        <input
                            type="text"
                            name="buscar"
                            class="form-control"
                            placeholder="Buscar por RUC, razón social o contacto..."
                            value="{{ $busqueda }}"
                            data-filtro-tabla="#tablaProveedores"
                        >
                        <button type="submit" class="btn btn-outline-primary"><i class="bi bi-search"></i></button>
                        @if ($busqueda !== '')
                            <a href="{{ route('proveedores.index') }}" class="btn btn-outline-danger"><i class="bi bi-x-lg"></i></a>
                        @endif
                    </div>
                </div>
            </form>
        </div>

        <div class="card-body table-responsive p-0">
            <table class="table table-hover align-middle mb-0 amason-table" id="tablaProveedores">
                <thead>
                    <tr>
                        <th>RUC</th>
                        <th>Razón Social</th>
                        <th>Contacto</th>
                        <th>Teléfono</th>
                        <th>Correo</th>
                        <th>Estado</th>
                        <th class="text-end">Acciones</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($proveedores as $proveedor)
                        <tr data-buscable>
                            <td class="fw-semibold">{{ $proveedor->ruc }}</td>
                            <td>
                                <div class="fw-semibold">{{ $proveedor->razon_social }}</div>
                                @if ($proveedor->direccion)
                                    <div class="small text-muted">{{ $proveedor->direccion }}</div>
                                @endif
                            </td>
                            <td>{{ $proveedor->nombre_contacto ?: '—' }}</td>
                            <td>{{ $proveedor->telefono ?: '—' }}</td>
                            <td>{{ $proveedor->correo ?: '—' }}</td>
                            <td>
                                @if ($proveedor->activo)
                                    <span class="badge badge-amason-petrol">Activo</span>
                                @else
                                    <span class="badge badge-amason-red">Inactivo</span>
                                @endif
                            </td>
                            <td class="text-end text-nowrap">
                                @can('proveedores.ver')
                                    <a href="{{ route('proveedores.ver', $proveedor) }}" class="btn btn-sm btn-outline-primary" title="Ver detalle">
                                        <i class="bi bi-eye"></i>
                                    </a>
                                @endcan
                                @can('proveedores.editar')
                                    <a href="{{ route('proveedores.editar', $proveedor) }}" class="btn btn-sm btn-outline-primary" title="Editar">
                                        <i class="bi bi-pencil-square"></i>
                                    </a>
                                @endcan
                                @can('proveedores.eliminar')
                                    <form
                                        action="{{ route('proveedores.eliminar', $proveedor) }}"
                                        method="POST"
                                        class="d-inline"
                                        data-confirmar="¿Eliminar al proveedor {{ $proveedor->razon_social }}?"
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
                            <td colspan="7" class="text-center py-4 text-muted">No hay proveedores registrados.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if ($proveedores->hasPages())
            <div class="card-footer bg-white">{{ $proveedores->links() }}</div>
        @endif
    </div>
@stop

