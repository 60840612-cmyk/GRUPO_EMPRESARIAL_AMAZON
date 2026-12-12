@extends('plantillas.app')

@section('title', "Herramienta: {$herramienta->nombre}")

@section('content_header')
    @php $insignia = \App\Support\InsigniaEstado::herramienta($herramienta->estado); @endphp
    <div class="d-flex flex-wrap justify-content-between align-items-center gap-2">
        <div class="d-flex align-items-center gap-2">
            <h1 class="m-0 text-amason-petrol fw-bold">{{ $herramienta->nombre }}</h1>
            <span class="badge {{ $insignia['clase'] }}">{{ $insignia['etiqueta'] }}</span>
        </div>
        <div class="d-flex flex-wrap gap-2">
            @can('herramientas.editar')
                <a href="{{ route('herramientas.editar', $herramienta) }}" class="btn btn-amason-petrol">
                    <i class="bi bi-pencil-square me-1"></i>Editar
                </a>
            @endcan
            <a href="{{ route('herramientas.index') }}" class="btn btn-outline-primary">
                <i class="bi bi-arrow-left me-1"></i>Volver
            </a>
        </div>
    </div>
@stop

@section('content')
    <div class="row g-4">
        <div class="col-lg-5">
            <div class="card card-outline card-primary shadow-sm h-100">
                <div class="card-header bg-amason-petrol text-white">
                    <h3 class="card-title fw-bold mb-0"><i class="bi bi-tools me-2"></i>Ficha de Herramienta</h3>
                </div>
                <div class="card-body">
                    <dl class="row mb-0 small">
                        <dt class="col-sm-5 text-muted">Código</dt>
                        <dd class="col-sm-7 fw-bold">{{ $herramienta->codigo }}</dd>

                        <dt class="col-sm-5 text-muted">Nombre</dt>
                        <dd class="col-sm-7 fw-semibold">{{ $herramienta->nombre }}</dd>

                        <dt class="col-sm-5 text-muted">Marca</dt>
                        <dd class="col-sm-7">{{ $herramienta->marca ?: '—' }}</dd>

                        <dt class="col-sm-5 text-muted">N° Serie</dt>
                        <dd class="col-sm-7">{{ $herramienta->numero_serie ?: '—' }}</dd>

                        <dt class="col-sm-5 text-muted">Categoría</dt>
                        <dd class="col-sm-7">{{ $herramienta->categoria ?: 'General' }}</dd>

                        <dt class="col-sm-5 text-muted">Ubicación</dt>
                        <dd class="col-sm-7">{{ $herramienta->ubicacion ?: '—' }}</dd>

                        <dt class="col-sm-5 text-muted">Observaciones</dt>
                        <dd class="col-sm-7 mb-0">{{ $herramienta->observaciones ?: 'Sin observaciones.' }}</dd>
                    </dl>
                </div>
            </div>
        </div>

        <div class="col-lg-7">
            <div class="card card-outline card-primary shadow-sm h-100">
                <div class="card-header bg-white">
                    <h3 class="card-title fw-bold text-amason-petrol mb-0"><i class="bi bi-arrow-left-right me-2"></i>Historial de Préstamos / Asignaciones</h3>
                </div>
                <div class="card-body p-0">
                    <div class="table-responsive">
                        <table class="table table-hover mb-0 align-middle">
                            <thead class="table-light">
                                <tr>
                                    <th>Técnico</th>
                                    <th>Orden Trabajo</th>
                                    <th>Asignación</th>
                                    <th>Devolución</th>
                                    <th>Estado</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse ($herramienta->asignaciones as $asignacion)
                                    @php $insigniaAsig = \App\Support\InsigniaEstado::asignacion($asignacion->estado); @endphp
                                    <tr>
                                        <td>
                                            @if ($asignacion->tecnico)
                                                <a href="{{ route('tecnicos.ver', $asignacion->tecnico) }}" class="text-decoration-none text-amason-petrol fw-semibold">
                                                    {{ $asignacion->tecnico->nombre_completo }}
                                                </a>
                                            @else
                                                —
                                            @endif
                                        </td>
                                        <td>
                                            @if ($asignacion->ordenTrabajo)
                                                <a href="{{ route('ordenes-trabajo.ver', $asignacion->ordenTrabajo) }}" class="text-decoration-none fw-semibold text-amason-petrol">
                                                    {{ $asignacion->ordenTrabajo->codigo }}
                                                </a>
                                            @else
                                                —
                                            @endif
                                        </td>
                                        <td>{{ $asignacion->fecha_asignacion?->format('d/m/Y H:i') }}</td>
                                        <td>{{ $asignacion->fecha_devolucion?->format('d/m/Y H:i') ?: 'Pendiente' }}</td>
                                        <td><span class="badge {{ $insigniaAsig['clase'] }}">{{ $insigniaAsig['etiqueta'] }}</span></td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="5" class="text-center py-4 text-muted">No existen asignaciones registradas para esta herramienta.</td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
@stop

