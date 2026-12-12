@extends('plantillas.app')

@section('title', 'Asignación y Devolución de Herramientas')

@section('content_header')
    <div class="row align-items-center">
        <div class="col-sm-6">
            <h1 class="m-0 text-amason-petrol fw-bold">Préstamos y Devoluciones</h1>
        </div>
        <div class="col-sm-6 text-sm-end mt-2 mt-sm-0">
            <a href="{{ route('herramientas.index') }}" class="btn btn-outline-primary">
                <i class="bi bi-tools me-1"></i>Catálogo de Herramientas
            </a>
        </div>
    </div>
@stop

@section('content')
    @can('herramientas.asignar')
        <div class="card card-outline card-primary shadow-sm mb-4">
            <div class="card-header bg-amason-petrol text-white">
                <h3 class="card-title fw-bold mb-0"><i class="bi bi-box-arrow-up-right me-2"></i>Asignar Herramienta a Técnico</h3>
            </div>
            <div class="card-body">
                @if ($herramientasDisponibles->isEmpty())
                    <div class="alert bg-white border border-danger text-amason-red mb-0">
                        <i class="bi bi-exclamation-circle me-1"></i>No hay herramientas con estado <strong>Disponible</strong> para asignar en este momento.
                    </div>
                @else
                    <form action="{{ route('asignaciones-herramientas.guardar') }}" method="POST" class="row g-3">
                        @csrf
                        <div class="col-md-4">
                            <label for="herramienta_id" class="form-label">Herramienta disponible <span class="text-danger">*</span></label>
                            <select name="herramienta_id" id="herramienta_id" class="form-select @error('herramienta_id') is-invalid @enderror" required>
                                <option value="">Seleccione herramienta...</option>
                                @foreach ($herramientasDisponibles as $herramienta)
                                    <option value="{{ $herramienta->id }}" @selected((string) old('herramienta_id') === (string) $herramienta->id)>
                                        {{ $herramienta->codigo }} - {{ $herramienta->nombre }} {{ $herramienta->marca ? "({$herramienta->marca})" : '' }}
                                    </option>
                                @endforeach
                            </select>
                            @error('herramienta_id')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>

                        <div class="col-md-4">
                            <label for="tecnico_id" class="form-label">Técnico responsable <span class="text-danger">*</span></label>
                            <select name="tecnico_id" id="tecnico_id" class="form-select @error('tecnico_id') is-invalid @enderror" required>
                                <option value="">Seleccione técnico...</option>
                                @foreach ($tecnicos as $tecnico)
                                    <option value="{{ $tecnico->id }}" @selected((string) old('tecnico_id') === (string) $tecnico->id)>
                                        {{ $tecnico->nombre_completo }} ({{ $tecnico->especialidad ?: 'General' }})
                                    </option>
                                @endforeach
                            </select>
                            @error('tecnico_id')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>

                        <div class="col-md-4">
                            <label for="orden_trabajo_id" class="form-label">Orden de trabajo (opcional)</label>
                            <select name="orden_trabajo_id" id="orden_trabajo_id" class="form-select @error('orden_trabajo_id') is-invalid @enderror">
                                <option value="">Uso general / Sin OT</option>
                                @foreach ($ordenesAbiertas as $orden)
                                    <option value="{{ $orden->id }}" @selected((string) old('orden_trabajo_id') === (string) $orden->id)>{{ $orden->codigo }}</option>
                                @endforeach
                            </select>
                            @error('orden_trabajo_id')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>

                        <div class="col-md-5">
                            <label for="condicion_entrega" class="form-label">Condición al entregar</label>
                            <input type="text" name="condicion_entrega" id="condicion_entrega" class="form-control @error('condicion_entrega') is-invalid @enderror" value="{{ old('condicion_entrega', 'Operativa y completa') }}">
                            @error('condicion_entrega')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>

                        <div class="col-md-5">
                            <label for="observaciones" class="form-label">Observaciones</label>
                            <input type="text" name="observaciones" id="observaciones" class="form-control @error('observaciones') is-invalid @enderror" value="{{ old('observaciones') }}" placeholder="Observaciones del préstamo...">
                            @error('observaciones')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>

                        <div class="col-md-2 d-flex align-items-end">
                            <button type="submit" class="btn btn-amason-petrol w-100">
                                <i class="bi bi-check2-circle me-1"></i>Asignar
                            </button>
                        </div>
                    </form>
                @endif
            </div>
        </div>
    @endcan

    <div class="card card-outline card-primary shadow-sm">
        <div class="card-header bg-white d-flex flex-wrap justify-content-between align-items-center gap-2">
            <h3 class="card-title fw-bold text-amason-petrol mb-0">Historial de Préstamos</h3>
            <form action="{{ route('asignaciones-herramientas.index') }}" method="GET" class="d-flex gap-2">
                <select name="estado" class="form-select form-select-sm" onchange="this.form.submit()">
                    <option value="">Todos los estados</option>
                    @foreach (['prestada' => 'Prestadas (Activas)', 'devuelta' => 'Devueltas', 'danada' => 'Devueltas con daño', 'perdida' => 'Perdidas'] as $val => $lbl)
                        <option value="{{ $val }}" @selected($estado === $val)>{{ $lbl }}</option>
                    @endforeach
                </select>
                @if ($estado !== '')
                    <a href="{{ route('asignaciones-herramientas.index') }}" class="btn btn-sm btn-outline-danger">Todas</a>
                @endif
            </form>
        </div>
        <div class="card-body table-responsive p-0">
            <table class="table table-hover align-middle mb-0 amason-table">
                <thead>
                    <tr>
                        <th>Herramienta</th>
                        <th>Técnico</th>
                        <th>Orden</th>
                        <th>Entrega / Retorno</th>
                        <th>Condición</th>
                        <th>Estado</th>
                        <th class="text-end">Acción</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($asignaciones as $asignacion)
                        @php $insignia = \App\Support\InsigniaEstado::asignacion($asignacion->estado); @endphp
                        <tr>
                            <td>
                                <span class="badge bg-white text-amason-petrol border border-primary">{{ $asignacion->herramienta?->codigo }}</span>
                                <span class="fw-semibold">{{ $asignacion->herramienta?->nombre }}</span>
                            </td>
                            <td>{{ $asignacion->tecnico?->nombre_completo }}</td>
                            <td>
                                @if ($asignacion->ordenTrabajo)
                                    <a href="{{ route('ordenes-trabajo.ver', $asignacion->ordenTrabajo) }}" class="badge badge-amason-petrol text-decoration-none">
                                        {{ $asignacion->ordenTrabajo->codigo }}
                                    </a>
                                @else
                                    <span class="text-muted">—</span>
                                @endif
                            </td>
                            <td class="small">
                                <div><strong class="text-amason-petrol">Salida:</strong> {{ $asignacion->fecha_asignacion?->format('d/m/Y H:i') }}</div>
                                @if ($asignacion->fecha_devolucion)
                                    <div><strong class="text-amason-red">Retorno:</strong> {{ $asignacion->fecha_devolucion->format('d/m/Y H:i') }}</div>
                                @endif
                            </td>
                            <td class="small">
                                <div>Ent.: {{ $asignacion->condicion_entrega ?: '—' }}</div>
                                @if ($asignacion->condicion_devolucion)
                                    <div class="text-muted">Dev.: {{ $asignacion->condicion_devolucion }}</div>
                                @endif
                            </td>
                            <td><span class="badge {{ $insignia['clase'] }}">{{ $insignia['etiqueta'] }}</span></td>
                            <td class="text-end text-nowrap">
                                @if ($asignacion->estado === 'prestada')
                                    @can('herramientas.asignar')
                                        <button type="button"
                                            class="btn btn-sm btn-amason-red js-btn-devolver-herramienta"
                                            data-bs-toggle="modal"
                                            data-bs-target="#modalDevolverHerramienta"
                                            data-accion="{{ route('asignaciones-herramientas.devolver', $asignacion) }}"
                                            data-herramienta="{{ $asignacion->herramienta?->codigo }} - {{ $asignacion->herramienta?->nombre }}"
                                            data-tecnico="{{ $asignacion->tecnico?->nombre_completo }}">
                                            <i class="bi bi-box-arrow-in-left me-1"></i>Devolver
                                        </button>
                                    @endcan
                                @else
                                    <span class="text-muted small">Cerrada</span>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="7" class="text-center py-4 text-muted">No hay asignaciones de herramientas registradas.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        @if ($asignaciones->hasPages())
            <div class="card-footer bg-white">{{ $asignaciones->links() }}</div>
        @endif
    </div>

    @can('herramientas.asignar')
        <div class="modal fade" id="modalDevolverHerramienta" tabindex="-1" aria-hidden="true">
            <div class="modal-dialog">
                <form method="POST" id="formularioDevolverHerramienta" class="modal-content border-0 shadow">
                    @csrf
                    <div class="modal-header bg-amason-petrol text-white">
                        <h5 class="modal-title fw-bold">Registrar Devolución de Herramienta</h5>
                        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Cerrar"></button>
                    </div>
                    <div class="modal-body">
                        <p class="mb-3 small">
                            Herramienta: <strong id="nombreHerramientaDevolver" class="text-amason-petrol"></strong><br>
                            Técnico: <strong id="nombreTecnicoDevolver"></strong>
                        </p>
                        <div class="mb-3">
                            <label for="estado_devolucion" class="form-label">Resultado de la devolución <span class="text-danger">*</span></label>
                            <select name="estado_devolucion" id="estado_devolucion" class="form-select" required>
                                <option value="devuelta">Devuelta operativa (pasa a Disponible)</option>
                                <option value="danada">Devuelta con daño (pasa a Dañada)</option>
                                <option value="perdida">Reportada como perdida (pasa a Baja)</option>
                            </select>
                        </div>
                        <div class="mb-3">
                            <label for="condicion_devolucion" class="form-label">Condición al recibir</label>
                            <input type="text" name="condicion_devolucion" id="condicion_devolucion" class="form-control" value="Completa y operativa">
                        </div>
                        <div class="mb-0">
                            <label for="observaciones_devolucion" class="form-label">Observaciones</label>
                            <textarea name="observaciones" id="observaciones_devolucion" rows="2" class="form-control"></textarea>
                        </div>
                    </div>
                    <div class="modal-footer bg-white">
                        <button type="button" class="btn btn-outline-primary" data-bs-dismiss="modal">Cancelar</button>
                        <button type="submit" class="btn btn-amason-red"><i class="bi bi-check-lg me-1"></i>Confirmar Devolución</button>
                    </div>
                </form>
            </div>
        </div>
    @endcan
@stop

@push('js')
<script>
document.addEventListener('DOMContentLoaded', function () {
    document.querySelectorAll('.js-btn-devolver-herramienta').forEach(function (boton) {
        boton.addEventListener('click', function () {
            document.getElementById('formularioDevolverHerramienta').setAttribute('action', boton.dataset.accion);
            document.getElementById('nombreHerramientaDevolver').textContent = boton.dataset.herramienta || '';
            document.getElementById('nombreTecnicoDevolver').textContent = boton.dataset.tecnico || '';
        });
    });
});
</script>
@endpush

