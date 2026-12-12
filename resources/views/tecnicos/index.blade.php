@extends('plantillas.app')

@section('title', 'Técnicos')

@section('content_header')
    <div class="row align-items-center">
        <div class="col-sm-6">
            <h1 class="m-0 text-amason-petrol fw-bold">Técnicos</h1>
        </div>
        <div class="col-sm-6 text-sm-end mt-2 mt-sm-0">
            @can('tecnicos.crear')
                <a href="{{ route('tecnicos.crear') }}" class="btn btn-amason-petrol">
                    <i class="bi bi-plus-lg me-1"></i>Nuevo Técnico
                </a>
            @endcan
        </div>
    </div>
@stop

@section('content')
    <div class="card card-outline card-primary shadow-sm">
        <div class="card-header bg-white">
            <form action="{{ route('tecnicos.index') }}" method="GET" class="row g-2 align-items-center">
                <div class="col-md-5">
                    <div class="input-group">
                        <input
                            type="text"
                            name="buscar"
                            class="form-control"
                            placeholder="Buscar por DNI, nombre o especialidad..."
                            value="{{ $busqueda }}"
                            data-filtro-tabla="#tablaTecnicos"
                        >
                        <button type="submit" class="btn btn-outline-primary"><i class="bi bi-search"></i></button>
                        @if ($busqueda !== '')
                            <a href="{{ route('tecnicos.index') }}" class="btn btn-outline-danger"><i class="bi bi-x-lg"></i></a>
                        @endif
                    </div>
                </div>
            </form>
        </div>

        <div class="card-body table-responsive p-0">
            <table class="table table-hover align-middle mb-0 amason-table" id="tablaTecnicos">
                <thead>
                    <tr>
                        <th>DNI</th>
                        <th>Técnico</th>
                        <th>Especialidad</th>
                        <th>Teléfono</th>
                        <th>Usuario vinculado</th>
                        <th>Estado</th>
                        <th class="text-end">Acciones</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($tecnicos as $tecnico)
                        <tr data-buscable>
                            <td class="fw-semibold">{{ $tecnico->dni }}</td>
                            <td>
                                <div class="fw-semibold">{{ $tecnico->nombre_completo }}</div>
                                @if ($tecnico->correo)
                                    <div class="small text-muted">{{ $tecnico->correo }}</div>
                                @endif
                            </td>
                            <td>{{ $tecnico->especialidad ?: '—' }}</td>
                            <td>{{ $tecnico->telefono ?: '—' }}</td>
                            <td>
                                @if ($tecnico->usuario)
                                    <span class="badge bg-white text-amason-petrol border">{{ $tecnico->usuario->correo }}</span>
                                @else
                                    <span class="text-muted small">Sin vínculo</span>
                                @endif
                            </td>
                            <td>
                                @if ($tecnico->activo)
                                    <span class="badge badge-amason-petrol">Activo</span>
                                @else
                                    <span class="badge badge-amason-red">Inactivo</span>
                                @endif
                            </td>
                            <td class="text-end text-nowrap">
                                @can('tecnicos.ver')
                                    <a href="{{ route('tecnicos.ver', $tecnico) }}" class="btn btn-sm btn-outline-primary" title="Ver detalle">
                                        <i class="bi bi-eye"></i>
                                    </a>
                                @endcan
                                @can('tecnicos.editar')
                                    <a href="{{ route('tecnicos.editar', $tecnico) }}" class="btn btn-sm btn-outline-primary" title="Editar">
                                        <i class="bi bi-pencil-square"></i>
                                    </a>
                                @endcan
                                @can('tecnicos.eliminar')
                                    <form
                                        action="{{ route('tecnicos.eliminar', $tecnico) }}"
                                        method="POST"
                                        class="d-inline"
                                        data-confirmar="¿Eliminar al técnico {{ $tecnico->nombre_completo }}?"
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
                            <td colspan="7" class="text-center py-4 text-muted">No hay técnicos registrados.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if ($tecnicos->hasPages())
            <div class="card-footer bg-white">{{ $tecnicos->links() }}</div>
        @endif
    </div>
@stop

