@extends('plantillas.app')

@section('title', 'Nueva Herramienta')

@section('content_header')
    <div class="d-flex justify-content-between align-items-center">
        <h1 class="m-0 text-amason-petrol fw-bold">Registrar Herramienta</h1>
        <a href="{{ route('herramientas.index') }}" class="btn btn-outline-primary"><i class="bi bi-arrow-left me-1"></i>Volver</a>
    </div>
@stop

@section('content')
    <div class="card card-outline card-primary shadow-sm">
        <form action="{{ route('herramientas.guardar') }}" method="POST">
            @csrf
            <div class="card-body">
                <div class="row g-3">
                    <div class="col-md-4">
                        <label for="codigo" class="form-label">Código <span class="text-danger">*</span></label>
                        <input type="text" name="codigo" id="codigo" class="form-control text-uppercase @error('codigo') is-invalid @enderror" value="{{ old('codigo') }}" placeholder="HER-001" required>
                        @error('codigo')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>

                    <div class="col-md-5">
                        <label for="nombre" class="form-label">Nombre de la herramienta <span class="text-danger">*</span></label>
                        <input type="text" name="nombre" id="nombre" class="form-control @error('nombre') is-invalid @enderror" value="{{ old('nombre') }}" placeholder="Llave dinamométrica 1/2" required>
                        @error('nombre')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>

                    <div class="col-md-3">
                        <label for="estado" class="form-label">Estado <span class="text-danger">*</span></label>
                        <select name="estado" id="estado" class="form-select @error('estado') is-invalid @enderror" required>
                            @foreach (['disponible' => 'Disponible', 'asignada' => 'Asignada', 'mantenimiento' => 'En mantenimiento', 'danada' => 'Dañada', 'baja' => 'De baja'] as $valor => $etiqueta)
                                <option value="{{ $valor }}" @selected(old('estado', 'disponible') === $valor)>{{ $etiqueta }}</option>
                            @endforeach
                        </select>
                        @error('estado')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>

                    <div class="col-md-3">
                        <label for="marca" class="form-label">Marca</label>
                        <input type="text" name="marca" id="marca" class="form-control @error('marca') is-invalid @enderror" value="{{ old('marca') }}">
                        @error('marca')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>

                    <div class="col-md-3">
                        <label for="numero_serie" class="form-label">N° de Serie</label>
                        <input type="text" name="numero_serie" id="numero_serie" class="form-control @error('numero_serie') is-invalid @enderror" value="{{ old('numero_serie') }}">
                        @error('numero_serie')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>

                    <div class="col-md-3">
                        <label for="categoria" class="form-label">Categoría</label>
                        <input type="text" name="categoria" id="categoria" class="form-control @error('categoria') is-invalid @enderror" value="{{ old('categoria') }}" placeholder="Diagnóstico / Mecánica">
                        @error('categoria')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>

                    <div class="col-md-3">
                        <label for="ubicacion" class="form-label">Ubicación en taller</label>
                        <input type="text" name="ubicacion" id="ubicacion" class="form-control @error('ubicacion') is-invalid @enderror" value="{{ old('ubicacion') }}" placeholder="Tablero A-2">
                        @error('ubicacion')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>

                    <div class="col-12">
                        <label for="observaciones" class="form-label">Observaciones</label>
                        <textarea name="observaciones" id="observaciones" rows="2" class="form-control @error('observaciones') is-invalid @enderror">{{ old('observaciones') }}</textarea>
                        @error('observaciones')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>
                </div>
            </div>
            <div class="card-footer bg-white text-end">
                <a href="{{ route('herramientas.index') }}" class="btn btn-outline-primary me-2">Cancelar</a>
                <button type="submit" class="btn btn-amason-petrol"><i class="bi bi-save me-1"></i>Guardar Herramienta</button>
            </div>
        </form>
    </div>
@stop

