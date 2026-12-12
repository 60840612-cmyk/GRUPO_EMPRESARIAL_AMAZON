@extends('plantillas.app')

@section('title', ($esHistorial ?? false) ? 'Historial de Servicios' : "Vehículo: {$vehiculo->placa}")

@section('content_header')
    @if ($esHistorial ?? false)
        <div class="d-flex flex-wrap justify-content-between align-items-center gap-2">
            <h1 class="m-0 text-amason-petrol fw-bold">Historial de Servicios de Vehículos</h1>
            <a href="{{ route('vehiculos.index') }}" class="btn btn-outline-primary">
                <i class="bi bi-arrow-left me-1"></i>Volver
            </a>
        </div>
    @else
        <div class="d-flex flex-wrap justify-content-between align-items-center gap-2">
            <div class="d-flex align-items-center gap-2">
                <span class="badge badge-amason-petrol fs-5">{{ $vehiculo->placa }}</span>
                <h1 class="m-0 text-amason-petrol fw-bold">{{ $vehiculo->marca }} {{ $vehiculo->modelo }}</h1>
            </div>
            <div class="d-flex flex-wrap gap-2">
                @can('vehiculos.historial')
                    <a href="{{ route('vehiculos.historial', ['vehiculo_id' => $vehiculo->id]) }}" class="btn btn-outline-primary">
                        <i class="bi bi-clock-history me-1"></i>Historial Completo
                    </a>
                @endcan
                @can('vehiculos.editar')
                    <a href="{{ route('vehiculos.editar', $vehiculo) }}" class="btn btn-amason-petrol">
                        <i class="bi bi-pencil-square me-1"></i>Editar
                    </a>
                @endcan
                <a href="{{ route('vehiculos.index') }}" class="btn btn-outline-primary">
                    <i class="bi bi-arrow-left me-1"></i>Volver
                </a>
            </div>
        </div>
    @endif
@stop

@section('content')
    @if ($esHistorial ?? false)
        <div class="card card-outline card-primary shadow-sm mb-4">
            <div class="card-body">
                <form action="{{ route('vehiculos.historial') }}" method="GET" class="row g-3 align-items-end">
                    <div class="col-md-5">
                        <label for="vehiculo_id" class="form-label">Seleccionar vehículo</label>
                        <select name="vehiculo_id" id="vehiculo_id" class="form-select">
                            <option value="">-- Selecciona un vehículo --</option>
                            @foreach ($listaVehiculos as $v)
                                <option value="{{ $v->id }}" @selected(request('vehiculo_id') == $v->id || ($vehiculo && $vehiculo->id === $v->id))>
                                    {{ $v->placa }} — {{ $v->marca }} {{ $v->modelo }} ({{ $v->cliente?->nombre }})
                                </option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-md-4">
                        <label for="placa" class="form-label">O buscar por placa / VIN</label>
                        <input type="text" name="placa" id="placa" class="form-control text-uppercase" value="{{ $consultaPlaca }}" placeholder="Ej. ABC-123">
                    </div>
                    <div class="col-md-3 d-grid">
                        <button type="submit" class="btn btn-amason-petrol">
                            <i class="bi bi-search me-1"></i>Consultar Historial
                        </button>
                    </div>
                </form>
            </div>
        </div>

        @if ($vehiculo)
            <div class="card card-outline card-danger shadow-sm mb-4">
                <div class="card-header bg-white d-flex justify-content-between align-items-center">
                    <div>
                        <span class="badge badge-amason-petrol fs-6 me-2">{{ $vehiculo->placa }}</span>
                        <strong class="text-amason-petrol">{{ $vehiculo->marca }} {{ $vehiculo->modelo }} {{ $vehiculo->anio }}</strong>
                    </div>
                    <span class="text-muted small">Propietario: <strong>{{ $vehiculo->cliente?->nombre }}</strong> ({{ $vehiculo->cliente?->numero_documento }})</span>
                </div>
                <div class="card-body">
                    <div class="row g-2 small">
                        <div class="col-md-3"><strong>VIN:</strong> {{ $vehiculo->vin ?: '—' }}</div>
                        <div class="col-md-3"><strong>Motor:</strong> {{ $vehiculo->numero_motor ?: '—' }}</div>
                        <div class="col-md-3"><strong>Combustible:</strong> {{ $vehiculo->tipo_combustible ?: '—' }}</div>
                        <div class="col-md-3"><strong>Kilometraje actual:</strong> {{ number_format($vehiculo->kilometraje_actual) }} km</div>
                    </div>
                </div>
            </div>

            @forelse ($ordenesTrabajo as $orden)
                @php $insignia = \App\Support\InsigniaEstado::ordenTrabajo($orden->estado); @endphp
                <div class="card shadow-sm mb-3 border-start border-4 border-primary">
                    <div class="card-header bg-white d-flex flex-wrap justify-content-between align-items-center gap-2">
                        <div>
                            <a href="{{ route('ordenes-trabajo.ver', $orden) }}" class="fw-bold text-amason-petrol text-decoration-none me-2">
                                {{ $orden->codigo }}
                            </a>
                            <span class="badge {{ $insignia['clase'] }}">{{ $insignia['etiqueta'] }}</span>
                        </div>
                        <div class="small text-muted">
                            Ingreso: {{ $orden->fecha_ingreso?->format('d/m/Y H:i') }} · Km: {{ number_format($orden->kilometraje_ingreso) }} · Total: <strong class="text-amason-red">S/ {{ number_format((float) $orden->total_general, 2) }}</strong>
                        </div>
                    </div>
                    <div class="card-body">
                        <div class="row g-3">
                            <div class="col-md-4">
                                <h6 class="text-amason-petrol fw-semibold">Servicios aplicados</h6>
                                <ul class="small mb-0 ps-3">
                                    @forelse ($orden->servicios as $s)
                                        <li>{{ $s->servicio?->nombre }} (x{{ $s->cantidad }}) — S/ {{ number_format((float) $s->subtotal, 2) }}</li>
                                    @empty
                                        <li class="text-muted">Sin servicios</li>
                                    @endforelse
                                </ul>
                            </div>
                            <div class="col-md-4">
                                <h6 class="text-amason-petrol fw-semibold">Repuestos utilizados</h6>
                                <ul class="small mb-0 ps-3">
                                    @forelse ($orden->repuestos as $r)
                                        <li>{{ $r->repuesto?->nombre }} (x{{ $r->cantidad }}) — S/ {{ number_format((float) $r->subtotal, 2) }}</li>
                                    @empty
                                        <li class="text-muted">Sin repuestos</li>
                                    @endforelse
                                </ul>
                            </div>
                            <div class="col-md-4">
                                <h6 class="text-amason-petrol fw-semibold">Técnicos y actividades</h6>
                                <p class="small mb-1">
                                    <strong>Técnicos:</strong> {{ $orden->tecnicos->pluck('nombre_completo')->implode(', ') ?: 'Sin asignar' }}
                                </p>
                                <ul class="small mb-0 ps-3">
                                    @forelse ($orden->actividades as $act)
                                        <li>{{ $act->tecnico?->nombre_completo }}: {{ $act->descripcion }}</li>
                                    @empty
                                        <li class="text-muted">Sin actividades registradas</li>
                                    @endforelse
                                </ul>
                            </div>
                        </div>
                    </div>
                </div>
            @empty
                <div class="alert border border-primary border-start border-4 bg-white text-amason-petrol shadow-sm">
                    Este vehículo aún no registra órdenes de trabajo.
                </div>
            @endforelse
        @elseif ($consultaPlaca !== '' || request('vehiculo_id'))
            <div class="alert bg-amason-red text-white shadow-sm">
                No se encontró ningún vehículo con ese criterio.
            </div>
        @else
            <div class="alert border border-primary border-start border-4 bg-white text-amason-petrol shadow-sm">
                Selecciona un vehículo o busca una placa para visualizar su historial de servicios.
            </div>
        @endif
    @else
        <div class="row g-4 mb-4">
            <div class="col-lg-5">
                <div class="card card-outline card-primary shadow-sm h-100">
                    <div class="card-header bg-amason-petrol text-white">
                        <h3 class="card-title fw-bold mb-0"><i class="bi bi-car-front-fill me-2"></i>Ficha Técnica del Vehículo</h3>
                    </div>
                    <div class="card-body">
                        <dl class="row mb-0 small">
                            <dt class="col-sm-5 text-muted">Propietario</dt>
                            <dd class="col-sm-7 fw-semibold">
                                @if ($vehiculo->cliente)
                                    <a href="{{ route('clientes.ver', $vehiculo->cliente) }}" class="text-decoration-none text-amason-petrol">
                                        {{ $vehiculo->cliente->nombre }}
                                    </a>
                                @else
                                    —
                                @endif
                            </dd>

                            <dt class="col-sm-5 text-muted">Placa</dt>
                            <dd class="col-sm-7 fw-bold">{{ $vehiculo->placa }}</dd>

                            <dt class="col-sm-5 text-muted">Marca / Modelo</dt>
                            <dd class="col-sm-7">{{ $vehiculo->marca }} {{ $vehiculo->modelo }}</dd>

                            <dt class="col-sm-5 text-muted">Año / Color</dt>
                            <dd class="col-sm-7">{{ $vehiculo->anio ?: '—' }} {{ $vehiculo->color ? "/ {$vehiculo->color}" : '' }}</dd>

                            <dt class="col-sm-5 text-muted">Combustible</dt>
                            <dd class="col-sm-7">{{ $vehiculo->tipo_combustible ?: '—' }}</dd>

                            <dt class="col-sm-5 text-muted">VIN / Chasis</dt>
                            <dd class="col-sm-7">{{ $vehiculo->vin ?: '—' }}</dd>

                            <dt class="col-sm-5 text-muted">N° Motor</dt>
                            <dd class="col-sm-7">{{ $vehiculo->numero_motor ?: '—' }}</dd>

                            <dt class="col-sm-5 text-muted">Kilometraje actual</dt>
                            <dd class="col-sm-7 fw-bold text-amason-petrol">{{ number_format($vehiculo->kilometraje_actual) }} km</dd>

                            <dt class="col-sm-5 text-muted">Observaciones</dt>
                            <dd class="col-sm-7 mb-0">{{ $vehiculo->observaciones ?: 'Sin observaciones.' }}</dd>
                        </dl>
                    </div>
                </div>
            </div>

            <div class="col-lg-7">
                <div class="card card-outline card-primary shadow-sm h-100">
                    <div class="card-header bg-white">
                        <h3 class="card-title fw-bold text-amason-petrol mb-0"><i class="bi bi-wrench-adjustable-circle me-2"></i>Últimas Órdenes de Trabajo</h3>
                    </div>
                    <div class="card-body p-0">
                        <div class="table-responsive">
                            <table class="table table-hover mb-0 align-middle">
                                <thead class="table-light">
                                    <tr>
                                        <th>Código</th>
                                        <th>Fecha Ingreso</th>
                                        <th>Kilometraje</th>
                                        <th>Estado</th>
                                        <th class="text-end">Total</th>
                                        <th class="text-end">Acción</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @forelse ($vehiculo->ordenesTrabajo as $orden)
                                        @php $insignia = \App\Support\InsigniaEstado::ordenTrabajo($orden->estado); @endphp
                                        <tr>
                                            <td class="fw-bold text-amason-petrol">{{ $orden->codigo }}</td>
                                            <td>{{ $orden->fecha_ingreso?->format('d/m/Y') }}</td>
                                            <td>{{ number_format($orden->kilometraje_ingreso) }} km</td>
                                            <td><span class="badge {{ $insignia['clase'] }}">{{ $insignia['etiqueta'] }}</span></td>
                                            <td class="text-end fw-semibold">S/ {{ number_format((float) $orden->total_general, 2) }}</td>
                                            <td class="text-end">
                                                <a href="{{ route('ordenes-trabajo.ver', $orden) }}" class="btn btn-sm btn-outline-primary" title="Ver orden">
                                                    <i class="bi bi-eye"></i>
                                                </a>
                                            </td>
                                        </tr>
                                    @empty
                                        <tr>
                                            <td colspan="6" class="text-center py-4 text-muted">Este vehículo aún no registra órdenes de trabajo.</td>
                                        </tr>
                                    @endforelse
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    @endif
@stop
