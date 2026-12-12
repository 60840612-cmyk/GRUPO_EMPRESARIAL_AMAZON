@extends('plantillas.app')

@section('title', 'Editar Vehículo')

@section('content_header')
    <div class="row align-items-center">
        <div class="col-sm-6">
            <h1 class="m-0 text-amason-petrol fw-bold">Editar Vehículo: {{ $vehiculo->placa }}</h1>
        </div>
        <div class="col-sm-6 text-sm-end mt-2 mt-sm-0">
            <a href="{{ route('vehiculos.index') }}" class="btn btn-outline-primary">
                <i class="bi bi-arrow-left me-1"></i>Volver
            </a>
        </div>
    </div>
@stop

@section('content')
    <div class="card card-outline card-primary shadow-sm">
        <form action="{{ route('vehiculos.actualizar', $vehiculo) }}" method="POST">
            @csrf
            @method('PUT')
            <div class="card-body">
                <div class="row g-3">
                    <div class="col-md-6">
                        <label for="cliente_id" class="form-label">Propietario (Cliente) <span class="text-danger">*</span></label>
                        <select name="cliente_id" id="cliente_id" class="form-select @error('cliente_id') is-invalid @enderror" required>
                            <option value="">-- Selecciona un cliente --</option>
                            @foreach ($clientes as $cli)
                                <option value="{{ $cli->id }}" @selected((int) old('cliente_id', $vehiculo->cliente_id) === $cli->id)>
                                    {{ $cli->nombre }} ({{ $cli->numero_documento }})
                                </option>
                            @endforeach
                        </select>
                        @error('cliente_id')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>

                    <div class="col-md-3">
                        <label for="placa" class="form-label">Placa <span class="text-danger">*</span></label>
                        <input type="text" name="placa" id="placa" class="form-control text-uppercase @error('placa') is-invalid @enderror" value="{{ old('placa', $vehiculo->placa) }}" placeholder="Ej. ABC-123" required>
                        @error('placa')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>

                    <div class="col-md-3">
                        <label for="anio" class="form-label">Año</label>
                        <input type="number" name="anio" id="anio" min="1950" max="{{ date('Y') + 1 }}" class="form-control @error('anio') is-invalid @enderror" value="{{ old('anio', $vehiculo->anio) }}">
                        @error('anio')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>

                    <div class="col-md-4">
                        <label for="marca" class="form-label">Marca <span class="text-danger">*</span></label>
                        <input type="text" name="marca" id="marca" class="form-control @error('marca') is-invalid @enderror" value="{{ old('marca', $vehiculo->marca) }}" required>
                        @error('marca')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>

                    <div class="col-md-4">
                        <label for="modelo" class="form-label">Modelo <span class="text-danger">*</span></label>
                        <input type="text" name="modelo" id="modelo" class="form-control @error('modelo') is-invalid @enderror" value="{{ old('modelo', $vehiculo->modelo) }}" required>
                        @error('modelo')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>

                    <div class="col-md-4">
                        <label for="color" class="form-label">Color</label>
                        <input type="text" name="color" id="color" class="form-control @error('color') is-invalid @enderror" value="{{ old('color', $vehiculo->color) }}">
                        @error('color')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>

                    <div class="col-md-4">
                        <label for="vin" class="form-label">N° Chasis / VIN</label>
                        <input type="text" name="vin" id="vin" class="form-control text-uppercase @error('vin') is-invalid @enderror" value="{{ old('vin', $vehiculo->vin) }}">
                        @error('vin')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>

                    <div class="col-md-3">
                        <label for="numero_motor" class="form-label">N° Motor</label>
                        <input type="text" name="numero_motor" id="numero_motor" class="form-control text-uppercase @error('numero_motor') is-invalid @enderror" value="{{ old('numero_motor', $vehiculo->numero_motor) }}">
                        @error('numero_motor')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>

                    <div class="col-md-3">
                        <label for="tipo_combustible" class="form-label">Combustible</label>
                        <select name="tipo_combustible" id="tipo_combustible" class="form-select @error('tipo_combustible') is-invalid @enderror">
                            <option value="">-- Seleccionar --</option>
                            @foreach (['Gasolina', 'Diésel', 'GLP', 'GNV', 'Híbrido', 'Eléctrico'] as $combustible)
                                <option value="{{ $combustible }}" @selected(old('tipo_combustible', $vehiculo->tipo_combustible) === $combustible)>{{ $combustible }}</option>
                            @endforeach
                        </select>
                        @error('tipo_combustible')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>

                    <div class="col-md-2">
                        <label for="kilometraje_actual" class="form-label">Kilometraje <span class="text-danger">*</span></label>
                        <input type="number" name="kilometraje_actual" id="kilometraje_actual" min="0" class="form-control @error('kilometraje_actual') is-invalid @enderror" value="{{ old('kilometraje_actual', $vehiculo->kilometraje_actual) }}" required>
                        @error('kilometraje_actual')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>

                    <div class="col-12">
                        <label for="observaciones" class="form-label">Observaciones</label>
                        <textarea name="observaciones" id="observaciones" rows="2" class="form-control @error('observaciones') is-invalid @enderror">{{ old('observaciones', $vehiculo->observaciones) }}</textarea>
                        @error('observaciones')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>
                </div>
            </div>
            <div class="card-footer bg-white text-end">
                <a href="{{ route('vehiculos.index') }}" class="btn btn-outline-primary me-2">Cancelar</a>
                <button type="submit" class="btn btn-amason-petrol">
                    <i class="bi bi-save me-1"></i>Actualizar Vehículo
                </button>
            </div>
        </form>
    </div>
@stop

