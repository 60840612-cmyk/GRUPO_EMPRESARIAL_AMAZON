@extends('plantillas.app')

@section('title', 'Servicios')

@section('content_header')
    <div class="row align-items-center">
        <div class="col-sm-6">
            <h1 class="m-0 text-amason-petrol fw-bold">Servicios</h1>
        </div>
        <div class="col-sm-6 text-sm-end mt-2 mt-sm-0">
            @can('servicios.crear')
                <a href="{{ route('servicios.crear') }}" class="btn btn-amason-petrol">
                    <i class="bi bi-plus-lg me-1"></i>Nuevo Servicio
                </a>
            @endcan
        </div>
    </div>
@stop

@section('content')
    <div class="card card-outline card-primary shadow-sm">
        <div class="card-header bg-white">
            <form action="{{ route('servicios.index') }}" method="GET" class="row g-2 align-items-center">
                <div class="col-md-5">
                    <div class="input-group">
                        <input
                            type="text"
                            name="buscar"
                            class="form-control"
                            placeholder="Buscar por código, nombre o categoría..."
                            value="{{ $busqueda }}"
                            data-filtro-tabla="#tablaServicios"
                        >
                        <button type="submit" class="btn btn-outline-primary"><i class="bi bi-search"></i></button>
                        @if ($busqueda !== '')
                            <a href="{{ route('servicios.index') }}" class="btn btn-outline-danger"><i class="bi bi-x-lg"></i></a>
                        @endif
                    </div>
                </div>
            </form>
        </div>

        <div class="card-body table-responsive p-0">
            <table class="table table-hover align-middle mb-0 amason-table" id="tablaServicios">
                <thead>
                    <tr>
                        <th>Código</th>
                        <th>Servicio</th>
                        <th>Categoría</th>
                        <th class="text-end">Precio Base</th>
                        <th class="text-center">Tiempo est.</th>
                        <th>Estado</th>
                        <th class="text-end">Acciones</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($servicios as $servicio)
                        <tr data-buscable>
                            <td><span class="badge badge-amason-petrol">{{ $servicio->codigo }}</span></td>
                            <td>
                                <div class="fw-semibold">{{ $servicio->nombre }}</div>
                                @if ($servicio->descripcion)
                                    <div class="small text-muted">{{ \Illuminate\Support\Str::limit($servicio->descripcion, 70) }}</div>
                                @endif
                            </td>
                            <td class="text-capitalize">{{ $servicio->categoria }}</td>
                            <td class="text-end fw-semibold">S/ {{ number_format((float) $servicio->precio_base, 2) }}</td>
                            <td class="text-center">{{ $servicio->minutos_estimados }} min</td>
                            <td>
                                @if ($servicio->activo)
                                    <span class="badge badge-amason-petrol">Activo</span>
                                @else
                                    <span class="badge badge-amason-red">Inactivo</span>
                                @endif
                            </td>
                            <td class="text-end text-nowrap">
                                @can('servicios.ver')
                                    <a href="{{ route('servicios.ver', $servicio) }}" class="btn btn-sm btn-outline-primary" title="Ver detalle">
                                        <i class="bi bi-eye"></i>
                                    </a>
                                @endcan
                                @can('servicios.editar')
                                    <a href="{{ route('servicios.editar', $servicio) }}" class="btn btn-sm btn-outline-primary" title="Editar">
                                        <i class="bi bi-pencil-square"></i>
                                    </a>
                                @endcan
                                @can('servicios.eliminar')
                                    <form
                                        action="{{ route('servicios.eliminar', $servicio) }}"
                                        method="POST"
                                        class="d-inline"
                                        data-confirmar="¿Eliminar el servicio {{ $servicio->nombre }}?"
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
                            <td colspan="7" class="text-center py-4 text-muted">No hay servicios registrados.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if ($servicios->hasPages())
            <div class="card-footer bg-white">{{ $servicios->links() }}</div>
        @endif
    </div>
@stop

