@extends('plantillas.app')

@section('title', "Rol: {$rol->name}")

@section('content_header')
    <div class="d-flex flex-wrap justify-content-between align-items-center gap-2">
        <h1 class="m-0 text-amason-petrol fw-bold">Rol: <span class="text-amason-red">{{ $rol->name }}</span></h1>
        <div class="d-flex flex-wrap gap-2">
            @can('roles.editar')
                <a href="{{ route('roles.editar', $rol) }}" class="btn btn-amason-petrol">
                    <i class="bi bi-sliders me-1"></i>Configurar Permisos
                </a>
            @endcan
            <a href="{{ route('roles.index') }}" class="btn btn-outline-primary">
                <i class="bi bi-arrow-left me-1"></i>Volver
            </a>
        </div>
    </div>
@stop

@section('content')
    @php
        $permisosRol = $rol->permissions->pluck('name')->all();
    @endphp

    <div class="row g-4">
        <div class="col-lg-8">
            <div class="card card-outline card-primary shadow-sm">
                <div class="card-header bg-amason-petrol text-white">
                    <h3 class="card-title fw-bold mb-0"><i class="bi bi-shield-check me-2"></i>Permisos Asignados ({{ count($permisosRol) }})</h3>
                </div>
                <div class="card-body">
                    <div class="row g-3">
                        @foreach ($permisosAgrupados as $grupo => $permisos)
                            @php
                                $activosGrupo = $permisos->filter(fn ($p) => in_array($p->name, $permisosRol, true));
                            @endphp
                            <div class="col-md-6">
                                <div class="border rounded p-3 h-100 bg-white">
                                    <div class="d-flex justify-content-between align-items-center mb-2">
                                        <span class="fw-bold text-amason-petrol small">{{ $etiquetasModulos[$grupo] ?? ucfirst($grupo) }}</span>
                                        <span class="badge badge-amason-petrol">{{ $activosGrupo->count() }}/{{ $permisos->count() }}</span>
                                    </div>
                                    <div class="d-flex flex-wrap gap-1">
                                        @forelse ($activosGrupo as $permiso)
                                            <span class="badge bg-light text-amason-petrol border border-primary">{{ $permiso->name }}</span>
                                        @empty
                                            <span class="text-muted small">Sin permisos en este módulo</span>
                                        @endforelse
                                    </div>
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>
            </div>
        </div>

        <div class="col-lg-4">
            <div class="card card-outline card-primary shadow-sm">
                <div class="card-header bg-white">
                    <h3 class="card-title fw-bold text-amason-petrol mb-0"><i class="bi bi-people me-2"></i>Usuarios con este Rol ({{ $rol->users->count() }})</h3>
                </div>
                <div class="card-body p-0">
                    <div class="table-responsive">
                        <table class="table table-sm table-hover mb-0 align-middle">
                            <tbody>
                                @forelse ($rol->users as $usuario)
                                    <tr>
                                        <td>
                                            <div class="fw-semibold">{{ $usuario->nombre }}</div>
                                            <div class="small text-muted">{{ $usuario->correo }}</div>
                                        </td>
                                        <td class="text-end">
                                            @if ($usuario->activo)
                                                <span class="badge badge-amason-petrol">Activo</span>
                                            @else
                                                <span class="badge badge-amason-red">Inactivo</span>
                                            @endif
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="2" class="text-center py-3 text-muted small">No hay usuarios asociados a este rol.</td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
@stop
