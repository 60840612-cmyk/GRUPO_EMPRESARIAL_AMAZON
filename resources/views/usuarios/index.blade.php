@extends('plantillas.app')

@section('title', 'Usuarios')

@section('content_header')
    <div class="row align-items-center">
        <div class="col-sm-6">
            <h1 class="m-0 text-amason-petrol fw-bold">Gestión de Usuarios</h1>
        </div>
        <div class="col-sm-6 text-sm-end mt-2 mt-sm-0">
            @can('usuarios.crear')
                <a href="{{ route('usuarios.crear') }}" class="btn btn-amason-petrol">
                    <i class="bi bi-person-plus me-1"></i>Nuevo Usuario
                </a>
            @endcan
        </div>
    </div>
@stop

@section('content')
    <div class="card card-outline card-primary shadow-sm">
        <div class="card-header bg-white">
            <form action="{{ route('usuarios.index') }}" method="GET" class="row g-2 align-items-center">
                <div class="col-md-5">
                    <div class="input-group">
                        <input
                            type="text"
                            name="buscar"
                            class="form-control"
                            placeholder="Buscar por nombre, correo o teléfono..."
                            value="{{ $busqueda }}"
                            data-filtro-tabla="#tablaUsuarios"
                        >
                        <button type="submit" class="btn btn-outline-primary">
                            <i class="bi bi-search"></i>
                        </button>
                        @if ($busqueda !== '')
                            <a href="{{ route('usuarios.index') }}" class="btn btn-outline-danger" title="Limpiar">
                                <i class="bi bi-x-lg"></i>
                            </a>
                        @endif
                    </div>
                </div>
            </form>
        </div>

        <div class="card-body table-responsive p-0">
            <table class="table table-hover align-middle mb-0 amason-table" id="tablaUsuarios">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Nombre</th>
                        <th>Correo</th>
                        <th>Teléfono</th>
                        <th>Rol</th>
                        <th>Estado</th>
                        <th class="text-end">Acciones</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($usuarios as $usuario)
                        <tr data-buscable>
                            <td>#{{ $usuario->id }}</td>
                            <td class="fw-semibold">{{ $usuario->nombre }}</td>
                            <td>{{ $usuario->correo }}</td>
                            <td>{{ $usuario->telefono ?: '—' }}</td>
                            <td>
                                @foreach ($usuario->roles as $rol)
                                    <span class="badge badge-amason-petrol amason-badge-role">{{ $rol->name }}</span>
                                @endforeach
                            </td>
                            <td>
                                @if ($usuario->activo)
                                    <span class="badge badge-amason-petrol">Activo</span>
                                @else
                                    <span class="badge badge-amason-red">Inactivo</span>
                                @endif
                            </td>
                            <td class="text-end text-nowrap">
                                @can('usuarios.ver')
                                    <a href="{{ route('usuarios.ver', $usuario) }}" class="btn btn-sm btn-outline-primary" title="Ver detalle">
                                        <i class="bi bi-eye"></i>
                                    </a>
                                @endcan
                                @can('usuarios.editar')
                                    <a href="{{ route('usuarios.editar', $usuario) }}" class="btn btn-sm btn-outline-primary" title="Editar">
                                        <i class="bi bi-pencil-square"></i>
                                    </a>
                                @endcan
                                @can('usuarios.eliminar')
                                    @if ($usuario->id !== auth()->id())
                                        <form
                                            action="{{ route('usuarios.eliminar', $usuario) }}"
                                            method="POST"
                                            class="d-inline"
                                            data-confirmar="¿Seguro que deseas eliminar al usuario {{ $usuario->nombre }}?"
                                        >
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-sm btn-outline-danger" title="Eliminar">
                                                <i class="bi bi-trash"></i>
                                            </button>
                                        </form>
                                    @endif
                                @endcan
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="text-center py-4 text-muted">
                                No se encontraron usuarios registrados.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if ($usuarios->hasPages())
            <div class="card-footer bg-white">
                {{ $usuarios->links() }}
            </div>
        @endif
    </div>
@stop

