@extends('plantillas.app')

@section('title', "Usuario: {$usuario->nombre}")

@section('content_header')
    <div class="d-flex flex-wrap justify-content-between align-items-center gap-2">
        <div class="d-flex align-items-center gap-2">
            <h1 class="m-0 text-amason-petrol fw-bold">{{ $usuario->nombre }}</h1>
            @if ($usuario->activo)
                <span class="badge badge-amason-petrol">Activo</span>
            @else
                <span class="badge badge-amason-red">Inactivo</span>
            @endif
        </div>
        <div class="d-flex flex-wrap gap-2">
            @can('usuarios.editar')
                <a href="{{ route('usuarios.editar', $usuario) }}" class="btn btn-amason-petrol">
                    <i class="bi bi-pencil-square me-1"></i>Editar
                </a>
            @endcan
            <a href="{{ route('usuarios.index') }}" class="btn btn-outline-primary">
                <i class="bi bi-arrow-left me-1"></i>Volver
            </a>
        </div>
    </div>
@stop

@section('content')
    <div class="row g-4">
        <div class="col-lg-6">
            <div class="card card-outline card-primary shadow-sm h-100">
                <div class="card-header bg-amason-petrol text-white">
                    <h3 class="card-title fw-bold mb-0"><i class="bi bi-person-badge me-2"></i>Información del Usuario</h3>
                </div>
                <div class="card-body">
                    <dl class="row mb-0 small">
                        <dt class="col-sm-4 text-muted">Nombre completo</dt>
                        <dd class="col-sm-8 fw-semibold">{{ $usuario->nombre }}</dd>

                        <dt class="col-sm-4 text-muted">Correo electrónico</dt>
                        <dd class="col-sm-8">{{ $usuario->correo }}</dd>

                        <dt class="col-sm-4 text-muted">Teléfono</dt>
                        <dd class="col-sm-8">{{ $usuario->telefono ?: '—' }}</dd>

                        <dt class="col-sm-4 text-muted">Roles asignados</dt>
                        <dd class="col-sm-8">
                            @forelse ($usuario->roles as $rol)
                                <span class="badge badge-amason-petrol me-1">{{ $rol->name }}</span>
                            @empty
                                <span class="text-muted">Sin roles asignados</span>
                            @endforelse
                        </dd>

                        <dt class="col-sm-4 text-muted">Perfil de Técnico</dt>
                        <dd class="col-sm-8 mb-0">
                            @if ($usuario->tecnico)
                                <a href="{{ route('tecnicos.ver', $usuario->tecnico) }}" class="text-decoration-none fw-semibold text-amason-petrol">
                                    {{ $usuario->tecnico->nombre_completo }} ({{ $usuario->tecnico->especialidad ?: 'General' }})
                                </a>
                            @else
                                <span class="text-muted">No vinculado a ficha técnica</span>
                            @endif
                        </dd>
                    </dl>
                </div>
            </div>
        </div>

        <div class="col-lg-6">
            <div class="card card-outline card-primary shadow-sm h-100">
                <div class="card-header bg-white">
                    <h3 class="card-title fw-bold text-amason-petrol mb-0"><i class="bi bi-shield-lock me-2"></i>Permisos Directos y por Rol</h3>
                </div>
                <div class="card-body">
                    @php
                        $todosPermisos = $usuario->getAllPermissions();
                    @endphp
                    @if ($todosPermisos->isNotEmpty())
                        <div class="d-flex flex-wrap gap-1">
                            @foreach ($todosPermisos as $permiso)
                                <span class="badge bg-light text-amason-petrol border border-primary">{{ $permiso->name }}</span>
                            @endforeach
                        </div>
                    @else
                        <div class="text-muted small">Este usuario no cuenta con permisos efectivos asignados.</div>
                    @endif
                </div>
            </div>
        </div>
    </div>
@stop
