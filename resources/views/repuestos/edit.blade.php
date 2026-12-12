@extends('plantillas.app')

@section('title', 'Editar Repuesto')

@section('content_header')
    <div class="d-flex justify-content-between align-items-center">
        <h1 class="m-0 text-amason-petrol fw-bold">Editar Repuesto: {{ $repuesto->sku }}</h1>
        <a href="{{ route('repuestos.index') }}" class="btn btn-outline-primary"><i class="bi bi-arrow-left me-1"></i>Volver</a>
    </div>
@stop

@section('content')
    <div class="card card-outline card-primary shadow-sm">
        <form action="{{ route('repuestos.actualizar', $repuesto) }}" method="POST">
            @csrf
            @method('PUT')
            <div class="card-body">
                <div class="row g-3">
                    <div class="col-md-3">
                        <label for="sku" class="form-label">Código SKU <span class="text-danger">*</span></label>
                        <input type="text" name="sku" id="sku" class="form-control text-uppercase @error('sku') is-invalid @enderror" value="{{ old('sku', $repuesto->sku) }}" placeholder="REP-001" required>
                        @error('sku')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>

                    <div class="col-md-5">
                        <label for="nombre" class="form-label">Nombre del repuesto <span class="text-danger">*</span></label>
                        <input type="text" name="nombre" id="nombre" class="form-control @error('nombre') is-invalid @enderror" value="{{ old('nombre', $repuesto->nombre) }}" required>
                        @error('nombre')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>

                    <div class="col-md-4">
                        <label for="marca" class="form-label">Marca</label>
                        <input type="text" name="marca" id="marca" class="form-control @error('marca') is-invalid @enderror" value="{{ old('marca', $repuesto->marca) }}">
                        @error('marca')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>

                    <div class="col-md-3">
                        <label for="categoria" class="form-label">Categoría</label>
                        <input type="text" name="categoria" id="categoria" class="form-control @error('categoria') is-invalid @enderror" value="{{ old('categoria', $repuesto->categoria) }}" placeholder="Filtros, Frenos, Lubricantes...">
                        @error('categoria')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>

                    <div class="col-md-3">
                        <label for="unidad" class="form-label">Unidad de medida <span class="text-danger">*</span></label>
                        <input type="text" name="unidad" id="unidad" class="form-control @error('unidad') is-invalid @enderror" value="{{ old('unidad', $repuesto->unidad) }}" placeholder="UND, LT, JGO..." required>
                        @error('unidad')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>

                    <div class="col-md-3">
                        <label for="ubicacion" class="form-label">Ubicación en almacén</label>
                        <input type="text" name="ubicacion" id="ubicacion" class="form-control @error('ubicacion') is-invalid @enderror" value="{{ old('ubicacion', $repuesto->ubicacion) }}" placeholder="Estante B-04">
                        @error('ubicacion')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>

                    <div class="col-md-3">
                        <label for="vehiculos_compatibles" class="form-label">Compatibilidad</label>
                        <input type="text" name="vehiculos_compatibles" id="vehiculos_compatibles" class="form-control @error('vehiculos_compatibles') is-invalid @enderror" value="{{ old('vehiculos_compatibles', $repuesto->vehiculos_compatibles) }}" placeholder="Toyota, Hyundai...">
                        @error('vehiculos_compatibles')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>

                    <div class="col-md-3">
                        <label for="precio_costo" class="form-label">Precio de costo (S/) <span class="text-danger">*</span></label>
                        <input type="number" step="0.01" min="0" name="precio_costo" id="precio_costo" class="form-control @error('precio_costo') is-invalid @enderror" value="{{ old('precio_costo', $repuesto->precio_costo) }}" required>
                        @error('precio_costo')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>

                    <div class="col-md-3">
                        <label for="precio_venta" class="form-label">Precio de venta (S/) <span class="text-danger">*</span></label>
                        <input type="number" step="0.01" min="0" name="precio_venta" id="precio_venta" class="form-control @error('precio_venta') is-invalid @enderror" value="{{ old('precio_venta', $repuesto->precio_venta) }}" required>
                        @error('precio_venta')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>

                    <div class="col-md-3">
                        <label for="stock_minimo" class="form-label">Stock mínimo alerta <span class="text-danger">*</span></label>
                        <input type="number" min="0" name="stock_minimo" id="stock_minimo" class="form-control @error('stock_minimo') is-invalid @enderror" value="{{ old('stock_minimo', $repuesto->stock_minimo) }}" required>
                        @error('stock_minimo')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>

                    <div class="col-md-3">
                        <label class="form-label">Stock actual (vía Kardex)</label>
                        <input type="text" class="form-control bg-light fw-bold" value="{{ $repuesto->stock_actual }} {{ $repuesto->unidad }}" disabled>
                        <div class="form-text">Modifica el stock registrando un movimiento en Kardex.</div>
                    </div>

                    <div class="col-12">
                        <input type="hidden" name="activo" value="0">
                        <div class="form-check form-switch">
                            <input class="form-check-input" type="checkbox" name="activo" id="activo" value="1" @checked(old('activo', $repuesto->activo))>
                            <label class="form-check-label" for="activo">Repuesto activo en catálogo</label>
                        </div>
                    </div>
                </div>
            </div>
            <div class="card-footer bg-white text-end">
                <a href="{{ route('repuestos.index') }}" class="btn btn-outline-primary me-2">Cancelar</a>
                <button type="submit" class="btn btn-amason-petrol"><i class="bi bi-save me-1"></i>Actualizar Repuesto</button>
            </div>
        </form>
    </div>
@stop

