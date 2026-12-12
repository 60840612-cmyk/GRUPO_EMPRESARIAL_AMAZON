@extends('plantillas.app')

@section('title', 'Editar Usuario')

@section('content_header')
    <div class="row align-items-center">
        <div class="col-sm-6">
            <h1 class="m-0 text-amason-petrol fw-bold">Editar Usuario: {{ $usuario->nombre }}</h1>
        </div>
        <div class="col-sm-6 text-sm-end mt-2 mt-sm-0">
            <a href="{{ route('usuarios.index') }}" class="btn btn-outline-primary">
                <i class="bi bi-arrow-left me-1"></i>Volver al listado
            </a>
        </div>
    </div>
@stop

@section('content')
    <div class="card card-outline card-primary shadow-sm">
        <form action="{{ route('usuarios.actualizar', $usuario) }}" method="POST">
            @csrf
            @method('PUT')
            <div class="card-body">
                <div class="row g-3">
                    <div class="col-md-6">
                        <label for="nombre" class="form-label">Nombre completo <span class="text-danger">*</span></label>
                        <input type="text" name="nombre" id="nombre" class="form-control @error('nombre') is-invalid @enderror" value="{{ old('nombre', $usuario->nombre) }}" required>
                        @error('nombre')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>

                    <div class="col-md-6">
                        <label for="correo" class="form-label">Correo electrónico <span class="text-danger">*</span></label>
                        <input type="email" name="correo" id="correo" class="form-control @error('correo') is-invalid @enderror" value="{{ old('correo', $usuario->correo) }}" required>
                        @error('correo')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>

                    <div class="col-md-6">
                        <label for="telefono" class="form-label">Teléfono / Celular</label>
                        <input type="text" name="telefono" id="telefono" class="form-control @error('telefono') is-invalid @enderror" value="{{ old('telefono', $usuario->telefono) }}" placeholder="Ej. 999888777">
                        @error('telefono')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>

                    <div class="col-md-6">
                        <label for="rol" class="form-label">Rol en el sistema <span class="text-danger">*</span></label>
                        <select name="rol" id="rol" class="form-select @error('rol') is-invalid @enderror" required>
                            <option value="">-- Selecciona un rol --</option>
                            @foreach ($roles as $nombreRol)
                                <option value="{{ $nombreRol }}" @selected(old('rol', $rolActual ?? '') === $nombreRol)>{{ $nombreRol }}</option>
                            @endforeach
                        </select>
                        @error('rol')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>

                    <div class="col-md-6">
                        <label for="contrasena" class="form-label">
                            Contraseña <span class="text-muted small">(dejar vacío para mantener la actual)</span>
                        </label>
                        <div class="input-group">
                            <input type="password" name="contrasena" id="contrasena" class="form-control @error('contrasena') is-invalid @enderror" minlength="8">
                            <button type="button" class="btn btn-outline-primary" data-alternar-contrasena="contrasena">
                                <i class="bi bi-eye"></i>
                            </button>
                            @error('contrasena')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>
                    </div>

                    <div class="col-md-6">
                        <label for="confirmar_contrasena" class="form-label">Confirmar contraseña</label>
                        <div class="input-group">
                            <input type="password" name="confirmar_contrasena" id="confirmar_contrasena" class="form-control @error('confirmar_contrasena') is-invalid @enderror" minlength="8">
                            <button type="button" class="btn btn-outline-primary" data-alternar-contrasena="confirmar_contrasena">
                                <i class="bi bi-eye"></i>
                            </button>
                            @error('confirmar_contrasena')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>
                    </div>

                    <div class="col-12">
                        <input type="hidden" name="activo" value="0">
                        <div class="form-check form-switch">
                            <input class="form-check-input" type="checkbox" name="activo" id="activo" value="1" @checked(old('activo', $usuario->activo))>
                            <label class="form-check-label" for="activo">Usuario activo (habilitado para iniciar sesión)</label>
                        </div>
                    </div>
                </div>
            </div>
            <div class="card-footer bg-white text-end">
                <a href="{{ route('usuarios.index') }}" class="btn btn-outline-primary me-2">Cancelar</a>
                <button type="submit" class="btn btn-amason-petrol">
                    <i class="bi bi-save me-1"></i>Actualizar Usuario
                </button>
            </div>
        </form>
    </div>
@stop

