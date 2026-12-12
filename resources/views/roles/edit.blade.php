@extends('plantillas.app')

@section('title', "Permisos - {$rol->name}")

@section('content_header')
    <div class="row align-items-center">
        <div class="col-sm-6">
            <h1 class="m-0 text-amason-petrol fw-bold">Permisos del Rol: <span class="text-amason-red">{{ $rol->name }}</span></h1>
        </div>
        <div class="col-sm-6 text-sm-end mt-2 mt-sm-0">
            <a href="{{ route('roles.index') }}" class="btn btn-outline-primary">
                <i class="bi bi-arrow-left me-1"></i>Volver
            </a>
        </div>
    </div>
@stop

@section('content')
    <form action="{{ route('roles.actualizar', $rol) }}" method="POST">
        @csrf
        @method('PUT')

        <div class="row g-3">
            @foreach ($permisosAgrupados as $grupo => $permisos)
                @php
                    $todosMarcados = $permisos->every(fn ($p) => in_array($p->name, $asignados, true));
                @endphp
                <div class="col-md-6 col-xl-4">
                    <div class="card card-outline card-primary h-100 shadow-sm">
                        <div class="card-header d-flex justify-content-between align-items-center bg-white">
                            <span class="fw-semibold text-amason-petrol">{{ $etiquetasModulos[$grupo] ?? ucfirst($grupo) }}</span>
                            <div class="form-check mb-0">
                                <input
                                    type="checkbox"
                                    class="form-check-input"
                                    id="grupo_{{ $grupo }}"
                                    data-marcar-grupo="{{ $grupo }}"
                                    @checked($todosMarcados)
                                >
                                <label class="form-check-label small" for="grupo_{{ $grupo }}">Todos</label>
                            </div>
                        </div>
                        <div class="card-body">
                            @foreach ($permisos as $permiso)
                                <div class="form-check mb-1">
                                    <input
                                        type="checkbox"
                                        class="form-check-input"
                                        name="permisos[]"
                                        id="perm_{{ $permiso->id }}"
                                        value="{{ $permiso->name }}"
                                        data-grupo-permiso="{{ $grupo }}"
                                        @checked(in_array($permiso->name, old('permisos', $asignados), true))
                                    >
                                    <label class="form-check-label" for="perm_{{ $permiso->id }}">
                                        <code>{{ $permiso->name }}</code>
                                    </label>
                                </div>
                            @endforeach
                        </div>
                    </div>
                </div>
            @endforeach
        </div>

        <div class="mt-4 text-end">
            <a href="{{ route('roles.index') }}" class="btn btn-outline-primary me-2">Cancelar</a>
            <button type="submit" class="btn btn-amason-petrol">
                <i class="bi bi-save me-1"></i>Guardar Permisos
            </button>
        </div>
    </form>
@stop

