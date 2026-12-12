@extends('plantillas.app')

@section('title', 'Herramientas')

@section('content_header')
    <div class="row align-items-center">
        <div class="col-sm-6">
            <h1 class="m-0 text-amason-petrol fw-bold">Catálogo de Herramientas</h1>
        </div>
        <div class="col-sm-6 text-sm-end mt-2 mt-sm-0 d-flex justify-content-sm-end gap-2">
            @can('herramientas.asignar')
                <a href="{{ route('asignaciones-herramientas.index') }}" class="btn btn-outline-primary">
                    <i class="bi bi-clipboard-check me-1"></i>Préstamos / Devoluciones
                </a>
            @endcan
            @can('herramientas.crear')
                <a href="{{ route('herramientas.crear') }}" class="btn btn-amason-petrol">
                    <i class="bi bi-plus-lg me-1"></i>Nueva Herramienta
                </a>
            @endcan
        </div>
    </div>
@stop

@section('content')
    <div class="card card-outline card-primary shadow-sm">
        <div class="card-header bg-white">
            <form action="{{ route('herramientas.index') }}" method="GET" class="row g-2 align-items-center">
                <div class="col-md-5">
                    <div class="input-group">
                        <input type="text" name="buscar" class="form-control" placeholder="Buscar por código, nombre, serie o marca..." value="{{ $busqueda }}" data-filtro-tabla="#tablaHerramientas">
                        <button type="submit" class="btn btn-outline-primary"><i class="bi bi-search"></i></button>
                    </div>
                </div>
                <div class="col-md-3">
                    <select name="estado" class="form-select" onchange="this.form.submit()">
                        <option value="">Todos los estados</option>
                        @foreach (['disponible' => 'Disponible', 'asignada' => 'Asignada', 'mantenimiento' => 'Mantenimiento', 'danada' => 'Dañada', 'baja' => 'De baja'] as $val => $etiqueta)
                            <option value="{{ $val }}" @selected($estado === $val)>{{ $etiqueta }}</option>
                        @endforeach
                    </select>
                </div>
                @if ($busqueda !== '' || $estado !== '')
                    <div class="col-auto">
                        <a href="{{ route('herramientas.index') }}" class="btn btn-outline-danger"><i class="bi bi-x-lg"></i> Limpiar</a>
                    </div>
                @endif
            </form>
        </div>
        <div class="card-body table-responsive p-0">
            <table class="table table-hover align-middle mb-0 amason-table" id="tablaHerramientas">
                <thead>
                    <tr>
                        <th>Código</th>
                        <th>Herramienta</th>
                        <th>Categoría</th>
                        <th>Serie</th>
                        <th>Ubicación</th>
                        <th>Estado</th>
                        <th class="text-end">Acciones</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($herramientas as $herramienta)
                        @php $insignia = \App\Support\InsigniaEstado::herramienta($herramienta->estado); @endphp
                        <tr data-buscable>
                            <td><span class="badge badge-amason-petrol">{{ $herramienta->codigo }}</span></td>
                            <td>
                                <div class="fw-semibold">{{ $herramienta->nombre }}</div>
                                @if ($herramienta->marca)
                                    <div class="small text-muted">{{ $herramienta->marca }}</div>
                                @endif
                            </td>
                            <td>{{ $herramienta->categoria ?: '—' }}</td>
                            <td class="small">{{ $herramienta->numero_serie ?: '—' }}</td>
                            <td>{{ $herramienta->ubicacion ?: '—' }}</td>
                            <td><span class="badge {{ $insignia['clase'] }}">{{ $insignia['etiqueta'] }}</span></td>
                            <td class="text-end text-nowrap">
                                @can('herramientas.ver')
                                    <a href="{{ route('herramientas.ver', $herramienta) }}" class="btn btn-sm btn-outline-primary" title="Ver detalle">
                                        <i class="bi bi-eye"></i>
                                    </a>
                                @endcan
                                @can('herramientas.editar')
                                    <a href="{{ route('herramientas.editar', $herramienta) }}" class="btn btn-sm btn-outline-primary" title="Editar">
                                        <i class="bi bi-pencil-square"></i>
                                    </a>
                                @endcan
                                @can('herramientas.eliminar')
                                    <form action="{{ route('herramientas.eliminar', $herramienta) }}" method="POST" class="d-inline" data-confirmar="¿Eliminar la herramienta {{ $herramienta->nombre }}?">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-sm btn-outline-danger" title="Eliminar"><i class="bi bi-trash"></i></button>
                                    </form>
                                @endcan
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="7" class="text-center py-4 text-muted">No hay herramientas registradas.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        @if ($herramientas->hasPages())
            <div class="card-footer bg-white">{{ $herramientas->links() }}</div>
        @endif
    </div>
@stop

