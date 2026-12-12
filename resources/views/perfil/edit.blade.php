@extends('plantillas.app')

@section('title', 'Mi Perfil')

@section('content_header')
    <h1 class="m-0 text-amason-petrol fw-bold">Mi Perfil</h1>
@stop

@section('content')
    <div class="row">
        <div class="col-lg-8">
            <div class="card card-outline card-primary shadow-sm">
                <form action="{{ route('perfil.actualizar') }}" method="POST">
                    @csrf
                    @method('PUT')
                    <div class="card-body">
                        <div class="row g-3">
                            <div class="col-md-6">
                                <label for="nombre" class="form-label">Nombre completo</label>
                                <input
                                    type="text"
                                    name="nombre"
                                    id="nombre"
                                    class="form-control @error('nombre') is-invalid @enderror"
                                    value="{{ old('nombre', $usuario->nombre) }}"
                                    required
                                >
                                @error('nombre')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="col-md-6">
                                <label class="form-label">Correo electrónico</label>
                                <input type="email" class="form-control" value="{{ $usuario->correo }}" disabled>
                            </div>

                            <div class="col-md-6">
                                <label for="telefono" class="form-label">Teléfono</label>
                                <input
                                    type="text"
                                    name="telefono"
                                    id="telefono"
                                    class="form-control @error('telefono') is-invalid @enderror"
                                    value="{{ old('telefono', $usuario->telefono) }}"
                                >
                                @error('telefono')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="col-md-6">
                                <label class="form-label">Rol asignado</label>
                                <input type="text" class="form-control" value="{{ $usuario->getRoleNames()->implode(', ') }}" disabled>
                            </div>

                            <hr class="my-2">
                            <div class="col-12">
                                <h6 class="text-muted mb-0">Cambiar contraseña (opcional)</h6>
                            </div>

                            <div class="col-md-4">
                                <label for="contrasena_actual" class="form-label">Contraseña actual</label>
                                <input
                                    type="password"
                                    name="contrasena_actual"
                                    id="contrasena_actual"
                                    class="form-control @error('contrasena_actual') is-invalid @enderror"
                                >
                                @error('contrasena_actual')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="col-md-4">
                                <label for="contrasena" class="form-label">Nueva contraseña</label>
                                <input
                                    type="password"
                                    name="contrasena"
                                    id="contrasena"
                                    class="form-control @error('contrasena') is-invalid @enderror"
                                    minlength="8"
                                >
                                @error('contrasena')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="col-md-4">
                                <label for="confirmar_contrasena" class="form-label">Confirmar nueva</label>
                                <input
                                    type="password"
                                    name="confirmar_contrasena"
                                    id="confirmar_contrasena"
                                    class="form-control @error('confirmar_contrasena') is-invalid @enderror"
                                    minlength="8"
                                >
                                @error('confirmar_contrasena')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>
                    </div>
                    <div class="card-footer bg-white text-end">
                        <a href="{{ route('panel') }}" class="btn btn-outline-primary me-2">Volver</a>
                        <button type="submit" class="btn btn-amason-petrol">
                            <i class="bi bi-save me-1"></i>Guardar Cambios
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
@stop

