@extends('plantillas.app')

@section('title', "Editar Orden {$ordenTrabajo->codigo}")

@section('content_header')
    @php $insigniaOrden = \App\Support\InsigniaEstado::ordenTrabajo($ordenTrabajo->estado); @endphp
    <div class="d-flex flex-wrap justify-content-between align-items-center gap-2">
        <div class="d-flex align-items-center gap-2">
            <h1 class="m-0 text-amason-petrol fw-bold">Editar Orden: {{ $ordenTrabajo->codigo }}</h1>
            <span class="badge {{ $insigniaOrden['clase'] }} fs-6">{{ $insigniaOrden['etiqueta'] }}</span>
        </div>
        <div class="d-flex flex-wrap gap-2">
            <a href="{{ route('ordenes-trabajo.ver', $ordenTrabajo) }}" class="btn btn-outline-primary">
                <i class="bi bi-eye me-1"></i>Ver Orden
            </a>
            <a href="{{ route('ordenes-trabajo.index') }}" class="btn btn-outline-primary">
                <i class="bi bi-arrow-left me-1"></i>Volver
            </a>
        </div>
    </div>
@stop

@section('content')
    <form action="{{ route('ordenes-trabajo.actualizar', $ordenTrabajo) }}" method="POST">
        @csrf
        @method('PUT')

        <div class="card card-outline card-primary shadow-sm mb-4">
            <div class="card-header bg-amason-petrol text-white">
                <h3 class="card-title fw-bold mb-0"><i class="bi bi-car-front-fill me-2"></i>Datos Generales de la Orden</h3>
            </div>
            <div class="card-body">
                <div class="row g-3">
                    <div class="col-md-6">
                        <label for="vehiculo_id" class="form-label">Vehículo / Placa <span class="text-danger">*</span></label>
                        <select name="vehiculo_id" id="vehiculo_id" class="form-select @error('vehiculo_id') is-invalid @enderror" required>
                            <option value="">Seleccione un vehículo...</option>
                            @foreach ($vehiculos as $vehiculo)
                                <option value="{{ $vehiculo->id }}"
                                    data-kilometraje="{{ $vehiculo->kilometraje_actual }}"
                                    data-cliente="{{ $vehiculo->cliente?->nombre }} ({{ $vehiculo->cliente?->numero_documento }})"
                                    @selected((string) old('vehiculo_id', $ordenTrabajo->vehiculo_id) === (string) $vehiculo->id)>
                                    {{ $vehiculo->placa }} - {{ $vehiculo->marca }} {{ $vehiculo->modelo }} | {{ $vehiculo->cliente?->nombre }}
                                </option>
                            @endforeach
                        </select>
                        @error('vehiculo_id')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        <div class="form-text text-amason-petrol fw-semibold" id="etiquetaClienteSeleccionado">
                            @if ($ordenTrabajo->cliente)
                                Cliente actual: {{ $ordenTrabajo->cliente->nombre }} ({{ $ordenTrabajo->cliente->numero_documento }})
                            @endif
                        </div>
                    </div>

                    <div class="col-md-2">
                        <label for="kilometraje_ingreso" class="form-label">Kilometraje <span class="text-danger">*</span></label>
                        <input type="number" min="0" name="kilometraje_ingreso" id="kilometraje_ingreso" class="form-control @error('kilometraje_ingreso') is-invalid @enderror" value="{{ old('kilometraje_ingreso', $ordenTrabajo->kilometraje_ingreso) }}" required>
                        @error('kilometraje_ingreso')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>

                    <div class="col-md-2">
                        <label for="fecha_ingreso" class="form-label">Fecha Ingreso <span class="text-danger">*</span></label>
                        <input type="datetime-local" name="fecha_ingreso" id="fecha_ingreso" class="form-control @error('fecha_ingreso') is-invalid @enderror" value="{{ old('fecha_ingreso', $ordenTrabajo->fecha_ingreso?->format('Y-m-d\TH:i')) }}" required>
                        @error('fecha_ingreso')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>

                    <div class="col-md-2">
                        <label for="fecha_salida_estimada" class="form-label">Entrega Estimada</label>
                        <input type="datetime-local" name="fecha_salida_estimada" id="fecha_salida_estimada" class="form-control @error('fecha_salida_estimada') is-invalid @enderror" value="{{ old('fecha_salida_estimada', $ordenTrabajo->fecha_salida_estimada?->format('Y-m-d\TH:i')) }}">
                        @error('fecha_salida_estimada')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>

                    <div class="col-md-4">
                        <label for="estado" class="form-label">Estado de la Orden <span class="text-danger">*</span></label>
                        <select name="estado" id="estado" class="form-select @error('estado') is-invalid @enderror" required>
                            @foreach ([
                                'pendiente' => 'Pendiente',
                                'en_proceso' => 'En Proceso',
                                'pausada' => 'Pausada',
                                'finalizada' => 'Finalizada',
                                'facturada' => 'Facturada',
                                'anulada' => 'Anulada',
                            ] as $valor => $etiqueta)
                                <option value="{{ $valor }}" @selected(old('estado', $ordenTrabajo->estado) === $valor)>{{ $etiqueta }}</option>
                            @endforeach
                        </select>
                        @error('estado')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>

                    <div class="col-md-8">
                        <label for="motivo_ingreso" class="form-label">Motivo de ingreso / Falla reportada</label>
                        <textarea name="motivo_ingreso" id="motivo_ingreso" rows="2" class="form-control @error('motivo_ingreso') is-invalid @enderror">{{ old('motivo_ingreso', $ordenTrabajo->motivo_ingreso) }}</textarea>
                        @error('motivo_ingreso')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>

                    <div class="col-md-6">
                        <label for="diagnostico" class="form-label">Diagnóstico técnico</label>
                        <textarea name="diagnostico" id="diagnostico" rows="3" class="form-control @error('diagnostico') is-invalid @enderror">{{ old('diagnostico', $ordenTrabajo->diagnostico) }}</textarea>
                        @error('diagnostico')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>

                    <div class="col-md-6">
                        <label for="observaciones" class="form-label">Observaciones</label>
                        <textarea name="observaciones" id="observaciones" rows="3" class="form-control @error('observaciones') is-invalid @enderror">{{ old('observaciones', $ordenTrabajo->observaciones) }}</textarea>
                        @error('observaciones')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>
                </div>
            </div>
        </div>

        <div class="card card-outline card-primary shadow-sm mb-4">
            <div class="card-header bg-white">
                <h3 class="card-title fw-bold text-amason-petrol mb-0"><i class="bi bi-people-fill me-2"></i>Técnicos Asignados</h3>
            </div>
            <div class="card-body">
                @php
                    $tecnicosSeleccionados = collect(old('tecnicos_ids', $ordenTrabajo->tecnicos->pluck('id')->all()))
                        ->map(fn ($id) => (string) $id)
                        ->all();
                @endphp
                <div class="row g-2">
                    @forelse ($tecnicos as $tecnico)
                        <div class="col-md-4 col-lg-3">
                            <label class="border rounded p-2 d-flex align-items-center gap-2 bg-white h-100" style="cursor:pointer;">
                                <input class="form-check-input mt-0" type="checkbox" name="tecnicos_ids[]" value="{{ $tecnico->id }}" @checked(in_array((string) $tecnico->id, $tecnicosSeleccionados, true))>
                                <div>
                                    <div class="fw-semibold small">{{ $tecnico->nombre_completo }}</div>
                                    <div class="text-muted" style="font-size: 0.75rem;">{{ $tecnico->especialidad ?: 'General' }}</div>
                                </div>
                            </label>
                        </div>
                    @empty
                        <div class="col-12 text-muted small">No hay técnicos activos registrados.</div>
                    @endforelse
                </div>
            </div>
            <div class="card-footer bg-white d-flex justify-content-between align-items-center flex-wrap gap-2">
                <div class="small text-muted">
                    Para agregar o quitar servicios, repuestos y bitácora, utiliza la vista de detalle de la orden.
                </div>
                <div>
                    <a href="{{ route('ordenes-trabajo.ver', $ordenTrabajo) }}" class="btn btn-outline-primary me-2">Cancelar</a>
                    <button type="submit" class="btn btn-amason-petrol">
                        <i class="bi bi-save me-1"></i>Guardar Cambios
                    </button>
                </div>
            </div>
        </div>
    </form>
@stop

@push('js')
<script>
document.addEventListener('DOMContentLoaded', function () {
    const selectorVehiculo = document.getElementById('vehiculo_id');
    const campoKilometraje = document.getElementById('kilometraje_ingreso');
    const etiquetaCliente = document.getElementById('etiquetaClienteSeleccionado');

    selectorVehiculo?.addEventListener('change', function () {
        const opcion = selectorVehiculo.options[selectorVehiculo.selectedIndex];
        etiquetaCliente.textContent = opcion?.dataset?.cliente ? ('Cliente: ' + opcion.dataset.cliente) : '';
        if (opcion?.dataset?.kilometraje && !campoKilometraje.value) {
            campoKilometraje.value = opcion.dataset.kilometraje;
        }
    });
});
</script>
@endpush

