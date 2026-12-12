@extends('plantillas.app')

@section('title', 'Editar Servicio')

@section('content_header')
    <div class="row align-items-center">
        <div class="col-sm-6">
            <h1 class="m-0 text-amason-petrol fw-bold">Editar Servicio: {{ $servicio->nombre }}</h1>
        </div>
        <div class="col-sm-6 text-sm-end mt-2 mt-sm-0">
            <a href="{{ route('servicios.index') }}" class="btn btn-outline-primary">
                <i class="bi bi-arrow-left me-1"></i>Volver
            </a>
        </div>
    </div>
@stop

@section('content')
    <div class="card card-outline card-primary shadow-sm">
        <form action="{{ route('servicios.actualizar', $servicio) }}" method="POST">
            @csrf
            @method('PUT')
            <div class="card-body">
                <div class="row g-3">
                    <div class="col-md-3">
                        <label for="codigo" class="form-label">Código <span class="text-danger">*</span></label>
                        <input type="text" name="codigo" id="codigo" class="form-control text-uppercase @error('codigo') is-invalid @enderror" value="{{ old('codigo', $servicio->codigo) }}" placeholder="Ej. SRV-001" required>
                        @error('codigo')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>

                    <div class="col-md-5">
                        <label for="nombre" class="form-label">Nombre del Servicio <span class="text-danger">*</span></label>
                        <input type="text" name="nombre" id="nombre" class="form-control @error('nombre') is-invalid @enderror" value="{{ old('nombre', $servicio->nombre) }}" required>
                        @error('nombre')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>

                    <div class="col-md-4">
                        <label for="categoria" class="form-label">Categoría <span class="text-danger">*</span></label>
                        <select name="categoria" id="categoria" class="form-select @error('categoria') is-invalid @enderror" required>
                            @foreach (['preventivo' => 'Preventivo', 'correctivo' => 'Correctivo', 'diagnostico' => 'Diagnóstico', 'otro' => 'Otro'] as $valorCat => $etiquetaCat)
                                <option value="{{ $valorCat }}" @selected(old('categoria', $servicio->categoria) === $valorCat)>{{ $etiquetaCat }}</option>
                            @endforeach
                        </select>
                        @error('categoria')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>

                    <div class="col-md-4">
                        <label for="precio_base" class="form-label">Precio Base (S/) <span class="text-danger">*</span></label>
                        <input type="number" step="0.01" min="0" name="precio_base" id="precio_base" class="form-control @error('precio_base') is-invalid @enderror" value="{{ old('precio_base', $servicio->precio_base) }}" required>
                        @error('precio_base')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>

                    <div class="col-md-4">
                        <label for="minutos_estimados" class="form-label">Duración estimada (min) <span class="text-danger">*</span></label>
                        <input type="number" min="5" name="minutos_estimados" id="minutos_estimados" class="form-control @error('minutos_estimados') is-invalid @enderror" value="{{ old('minutos_estimados', $servicio->minutos_estimados) }}" required>
                        @error('minutos_estimados')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>

                    <div class="col-12">
                        <label for="descripcion" class="form-label">Descripción</label>
                        <textarea name="descripcion" id="descripcion" rows="2" class="form-control @error('descripcion') is-invalid @enderror">{{ old('descripcion', $servicio->descripcion) }}</textarea>
                        @error('descripcion')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>

                    <div class="col-12">
                        <input type="hidden" name="activo" value="0">
                        <div class="form-check form-switch">
                            <input class="form-check-input" type="checkbox" name="activo" id="activo" value="1" @checked(old('activo', $servicio->activo))>
                            <label class="form-check-label" for="activo">Servicio activo en catálogo</label>
                        </div>
                    </div>
                </div>
            </div>
            <div class="card-footer bg-white text-end">
                <a href="{{ route('servicios.index') }}" class="btn btn-outline-primary me-2">Cancelar</a>
                <button type="submit" class="btn btn-amason-petrol">
                    <i class="bi bi-save me-1"></i>Actualizar Servicio
                </button>
            </div>
        </form>
    </div>
@stop

