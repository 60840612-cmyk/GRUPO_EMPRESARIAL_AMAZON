@extends('plantillas.app')

@section('title', 'Roles y Permisos')

@section('content_header')
    <h1 class="m-0 text-amason-petrol fw-bold">Roles y Permisos</h1>
@stop

@section('content')
    <div class="row g-3">
        @foreach ($roles as $rol)
            <div class="col-md-6 col-xl-4">
                <div class="card card-outline card-primary h-100 shadow-sm">
                    <div class="card-header bg-white d-flex justify-content-between align-items-center">
                        <h3 class="card-title mb-0 fw-semibold text-amason-petrol">
                            <i class="bi bi-shield-lock me-1 text-amason-red"></i>{{ $rol->name }}
                        </h3>
                        <span class="badge badge-amason-red">{{ $rol->users_count }} usuario(s)</span>
                    </div>
                    <div class="card-body">
                        <p class="text-muted small mb-2">
                            Permisos asignados: <strong>{{ $rol->permissions->count() }}</strong>
                        </p>
                        <div class="d-flex flex-wrap gap-1">
                            @foreach ($rol->permissions->take(8) as $permiso)
                                <span class="badge bg-white text-amason-petrol border">{{ $permiso->name }}</span>
                            @endforeach
                            @if ($rol->permissions->count() > 8)
                                <span class="badge badge-amason-petrol">+{{ $rol->permissions->count() - 8 }} más</span>
                            @endif
                        </div>
                    </div>
                    @canany(['roles.ver', 'roles.editar'])
                        <div class="card-footer bg-white text-end d-flex justify-content-end gap-2">
                            @can('roles.ver')
                                <a href="{{ route('roles.ver', $rol) }}" class="btn btn-sm btn-outline-primary">
                                    <i class="bi bi-eye me-1"></i>Ver
                                </a>
                            @endcan
                            @can('roles.editar')
                                <a href="{{ route('roles.editar', $rol) }}" class="btn btn-sm btn-outline-primary">
                                    <i class="bi bi-sliders me-1"></i>Configurar Permisos
                                </a>
                            @endcan
                        </div>
                    @endcanany
                </div>
            </div>
        @endforeach
    </div>
@stop
