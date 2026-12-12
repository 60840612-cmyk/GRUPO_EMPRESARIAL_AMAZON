@extends('plantillas.app')

@section('title', 'Editar Técnico')

@section('content_header')
    <div class="row align-items-center">
        <div class="col-sm-6">
            <h1 class="m-0 text-amason-petrol fw-bold">Editar Técnico: {{ $tecnico->nombre_completo }}</h1>
        </div>
        <div class="col-sm-6 text-sm-end mt-2 mt-sm-0">
            <a href="{{ route('tecnicos.index') }}" class="btn btn-outline-primary">
                <i class="bi bi-arrow-left me-1"></i>Volver
            </a>
        </div>
    </div>
@stop

@section('content')
    <div class="card card-outline card-primary shadow-sm">
        <form action="{{ route('tecnicos.actualizar', $tecnico) }}" method="POST">
            @csrf
            @method('PUT')
            <div class="card-body">
                <div class="row g-3">
                    <div class="col-md-3">
                        <label for="dni" class="form-label">DNI <span class="text-danger">*</span></label>
                        <input type="text" name="dni" id="dni" maxlength="15" class="form-control @error('dni') is-invalid @enderror" value="{{ old('dni', $tecnico->dni) }}" required>
                        @error('dni')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>

                    <div class="col-md-5">
                        <label for="nombre_completo" class="form-label">Nombre Completo <span class="text-danger">*</span></label>
                        <input type="text" name="nombre_completo" id="nombre_completo" class="form-control @error('nombre_completo') is-invalid @enderror" value="{{ old('nombre_completo', $tecnico->nombre_completo) }}" required>
                        @error('nombre_completo')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>

                    <div class="col-md-4">
                        <label for="especialidad" class="form-label">Especialidad</label>
                        <input type="text" name="especialidad" id="especialidad" class="form-control @error('especialidad') is-invalid @enderror" value="{{ old('especialidad', $tecnico->especialidad) }}" placeholder="Ej. Mecánica general, Electricidad...">
                        @error('especialidad')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>

                    <div class="col-md-4">
                        <label for="telefono" class="form-label">Teléfono / Celular</label>
                        <input type="text" name="telefono" id="telefono" class="form-control @error('telefono') is-invalid @enderror" value="{{ old('telefono', $tecnico->telefono) }}">
                        @error('telefono')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>

                    <div class="col-md-4">
                        <label for="correo" class="form-label">Correo electrónico</label>
                        <input type="email" name="correo" id="correo" class="form-control @error('correo') is-invalid @enderror" value="{{ old('correo', $tecnico->correo) }}">
                        @error('correo')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>

                    <div class="col-md-4">
                        <label for="fecha_ingreso" class="form-label">Fecha de ingreso</label>
                        <input type="date" name="fecha_ingreso" id="fecha_ingreso" class="form-control @error('fecha_ingreso') is-invalid @enderror" value="{{ old('fecha_ingreso', $tecnico->fecha_ingreso ? $tecnico->fecha_ingreso->format('Y-m-d') : '') }}">
                        @error('fecha_ingreso')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>

                    <div class="col-md-6">
                        <label for="usuario_id" class="form-label">Usuario de acceso vinculado (opcional)</label>
                        <select name="usuario_id" id="usuario_id" class="form-select @error('usuario_id') is-invalid @enderror">
                            <option value="">-- Sin vínculo de usuario --</option>
                            @foreach ($usuariosDisponibles as $usuarioOpcion)
                                <option value="{{ $usuarioOpcion->id }}" @selected((int) old('usuario_id', $tecnico->usuario_id ?? 0) === $usuarioOpcion->id)>
                                    {{ $usuarioOpcion->nombre }} ({{ $usuarioOpcion->correo }})
                                </option>
                            @endforeach
                        </select>
                        @error('usuario_id')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>

                    <div class="col-12">
                        <input type="hidden" name="activo" value="0">
                        <div class="form-check form-switch">
                            <input class="form-check-input" type="checkbox" name="activo" id="activo" value="1" @checked(old('activo', $tecnico->activo))>
                            <label class="form-check-label" for="activo">Técnico activo</label>
                        </div>
                    </div>
                </div>
            </div>
            <div class="card-footer bg-white text-end">
                <a href="{{ route('tecnicos.index') }}" class="btn btn-outline-primary me-2">Cancelar</a>
                <button type="submit" class="btn btn-amason-petrol">
                    <i class="bi bi-save me-1"></i>Actualizar Técnico
                </button>
            </div>
        </form>
    </div>
@stop

