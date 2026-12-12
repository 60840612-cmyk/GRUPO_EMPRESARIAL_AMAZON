@extends('plantillas.app')

@section('title', "Técnico: {$tecnico->nombre_completo}")

@section('content_header')
    <div class="d-flex flex-wrap justify-content-between align-items-center gap-2">
        <div class="d-flex align-items-center gap-2">
            <h1 class="m-0 text-amason-petrol fw-bold">{{ $tecnico->nombre_completo }}</h1>
            @if ($tecnico->activo)
                <span class="badge badge-amason-petrol">Activo</span>
            @else
                <span class="badge badge-amason-red">Inactivo</span>
            @endif
        </div>
        <div class="d-flex flex-wrap gap-2">
            @can('tecnicos.editar')
                <a href="{{ route('tecnicos.editar', $tecnico) }}" class="btn btn-amason-petrol">
                    <i class="bi bi-pencil-square me-1"></i>Editar
                </a>
            @endcan
            <a href="{{ route('tecnicos.index') }}" class="btn btn-outline-primary">
                <i class="bi bi-arrow-left me-1"></i>Volver
            </a>
        </div>
    </div>
@stop

@section('content')
    <div class="row g-4 mb-4">
        <div class="col-lg-4">
            <div class="card card-outline card-primary shadow-sm h-100">
                <div class="card-header bg-amason-petrol text-white">
                    <h3 class="card-title fw-bold mb-0"><i class="bi bi-person-gear me-2"></i>Ficha del Técnico</h3>
                </div>
                <div class="card-body">
                    <dl class="row mb-0 small">
                        <dt class="col-sm-5 text-muted">DNI</dt>
                        <dd class="col-sm-7 fw-bold">{{ $tecnico->dni }}</dd>

                        <dt class="col-sm-5 text-muted">Especialidad</dt>
                        <dd class="col-sm-7">{{ $tecnico->especialidad ?: 'General' }}</dd>

                        <dt class="col-sm-5 text-muted">Teléfono</dt>
                        <dd class="col-sm-7">{{ $tecnico->telefono ?: '—' }}</dd>

                        <dt class="col-sm-5 text-muted">Correo</dt>
                        <dd class="col-sm-7">{{ $tecnico->correo ?: '—' }}</dd>

                        <dt class="col-sm-5 text-muted">Fecha Ingreso</dt>
                        <dd class="col-sm-7">{{ $tecnico->fecha_ingreso?->format('d/m/Y') ?: '—' }}</dd>

                        <dt class="col-sm-5 text-muted">Usuario Sistema</dt>
                        <dd class="col-sm-7 mb-0">
                            @if ($tecnico->usuario)
                                <a href="{{ route('usuarios.ver', $tecnico->usuario) }}" class="text-decoration-none text-amason-petrol fw-semibold">
                                    {{ $tecnico->usuario->nombre }}
                                </a>
                            @else
                                <span class="text-muted">Sin usuario vinculado</span>
                            @endif
                        </dd>
                    </dl>
                </div>
            </div>
        </div>

        <div class="col-lg-8">
            <div class="card card-outline card-primary shadow-sm h-100">
                <div class="card-header bg-white">
                    <h3 class="card-title fw-bold text-amason-petrol mb-0"><i class="bi bi-clipboard-check me-2"></i>Órdenes de Trabajo Asignadas ({{ $tecnico->ordenesTrabajo->count() }})</h3>
                </div>
                <div class="card-body p-0">
                    <div class="table-responsive">
                        <table class="table table-hover mb-0 align-middle">
                            <thead class="table-light">
                                <tr>
                                    <th>Orden</th>
                                    <th>Vehículo</th>
                                    <th>Fecha Ingreso</th>
                                    <th>Estado</th>
                                    <th class="text-end">Acción</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse ($tecnico->ordenesTrabajo->take(10) as $orden)
                                    @php $insignia = \App\Support\InsigniaEstado::ordenTrabajo($orden->estado); @endphp
                                    <tr>
                                        <td class="fw-bold text-amason-petrol">{{ $orden->codigo }}</td>
                                        <td>{{ $orden->vehiculo?->placa ?: '—' }}</td>
                                        <td>{{ $orden->fecha_ingreso?->format('d/m/Y') }}</td>
                                        <td><span class="badge {{ $insignia['clase'] }}">{{ $insignia['etiqueta'] }}</span></td>
                                        <td class="text-end">
                                            <a href="{{ route('ordenes-trabajo.ver', $orden) }}" class="btn btn-sm btn-outline-primary" title="Ver orden">
                                                <i class="bi bi-eye"></i>
                                            </a>
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="5" class="text-center py-4 text-muted">No tiene órdenes de trabajo asignadas.</td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="card card-outline card-primary shadow-sm">
        <div class="card-header bg-white">
            <h3 class="card-title fw-bold text-amason-petrol mb-0"><i class="bi bi-tools me-2"></i>Historial de Herramientas Asignadas</h3>
        </div>
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-hover mb-0 align-middle">
                    <thead class="table-light">
                        <tr>
                            <th>Herramienta</th>
                            <th>Asignación</th>
                            <th>Devolución</th>
                            <th>Estado</th>
                            <th class="text-end">Acción</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($tecnico->asignacionesHerramientas->take(10) as $asignacion)
                            @php $insigniaAsig = \App\Support\InsigniaEstado::asignacion($asignacion->estado); @endphp
                            <tr>
                                <td class="fw-semibold">{{ $asignacion->herramienta?->nombre ?: '—' }}</td>
                                <td>{{ $asignacion->fecha_asignacion?->format('d/m/Y H:i') }}</td>
                                <td>{{ $asignacion->fecha_devolucion?->format('d/m/Y H:i') ?: 'Pendiente' }}</td>
                                <td><span class="badge {{ $insigniaAsig['clase'] }}">{{ $insigniaAsig['etiqueta'] }}</span></td>
                                <td class="text-end">
                                    @if ($asignacion->herramienta)
                                        <a href="{{ route('herramientas.ver', $asignacion->herramienta) }}" class="btn btn-sm btn-outline-primary" title="Ver herramienta">
                                            <i class="bi bi-eye"></i>
                                        </a>
                                    @endif
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="text-center py-4 text-muted">No registra asignaciones de herramientas.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
@stop
