@extends('plantillas.app')

@section('title', "Orden {$ordenTrabajo->codigo}")

@section('content_header')
    @php $insigniaOrden = \App\Support\InsigniaEstado::ordenTrabajo($ordenTrabajo->estado); @endphp
    <div class="d-flex flex-wrap justify-content-between align-items-center gap-2">
        <div class="d-flex align-items-center gap-2">
            <h1 class="m-0 text-amason-petrol fw-bold">{{ $ordenTrabajo->codigo }}</h1>
            <span class="badge {{ $insigniaOrden['clase'] }} fs-6">{{ $insigniaOrden['etiqueta'] }}</span>
        </div>
        <div class="d-flex flex-wrap gap-2 no-print">
            @can('ordenes_trabajo.editar')
                <a href="{{ route('ordenes-trabajo.editar', $ordenTrabajo) }}" class="btn btn-amason-petrol">
                    <i class="bi bi-pencil-square me-1"></i>Editar
                </a>
            @endcan
            @can('vehiculos.historial')
                <a href="{{ route('vehiculos.historial', ['vehiculo_id' => $ordenTrabajo->vehiculo_id]) }}" class="btn btn-outline-primary">
                    <i class="bi bi-clock-history me-1"></i>Historial Vehículo
                </a>
            @endcan
            <button type="button" class="btn btn-outline-primary" onclick="window.print()">
                <i class="bi bi-printer me-1"></i>Imprimir
            </button>
            <a href="{{ route('ordenes-trabajo.index') }}" class="btn btn-outline-primary">
                <i class="bi bi-arrow-left me-1"></i>Volver
            </a>
        </div>
    </div>
@stop

@section('content')
    <div class="row g-4 mb-4">
        <div class="col-lg-8">
            <div class="card card-outline card-primary shadow-sm h-100">
                <div class="card-header bg-amason-petrol text-white">
                    <h3 class="card-title fw-bold mb-0"><i class="bi bi-clipboard2-data me-2"></i>Información General de la Orden</h3>
                </div>
                <div class="card-body">
                    <div class="row g-3 small">
                        <div class="col-md-6">
                            <div class="text-muted">Cliente</div>
                            <div class="fw-bold fs-6 text-amason-petrol">{{ $ordenTrabajo->cliente?->nombre }}</div>
                            <div>{{ $ordenTrabajo->cliente?->tipo_documento }} {{ $ordenTrabajo->cliente?->numero_documento }} {{ $ordenTrabajo->cliente?->telefono ? "| Tel: {$ordenTrabajo->cliente->telefono}" : '' }}</div>
                        </div>
                        <div class="col-md-6">
                            <div class="text-muted">Vehículo</div>
                            <div class="fw-bold fs-6">
                                <span class="badge bg-white text-amason-petrol border border-primary">{{ $ordenTrabajo->vehiculo?->placa }}</span>
                                {{ $ordenTrabajo->vehiculo?->marca }} {{ $ordenTrabajo->vehiculo?->modelo }} {{ $ordenTrabajo->vehiculo?->anio }}
                            </div>
                            <div>Kilometraje ingreso: <strong>{{ number_format($ordenTrabajo->kilometraje_ingreso) }} km</strong></div>
                        </div>
                        <div class="col-md-4">
                            <div class="text-muted">Fecha de ingreso</div>
                            <div class="fw-semibold">{{ $ordenTrabajo->fecha_ingreso?->format('d/m/Y H:i') }}</div>
                        </div>
                        <div class="col-md-4">
                            <div class="text-muted">Entrega estimada</div>
                            <div class="fw-semibold">{{ $ordenTrabajo->fecha_salida_estimada?->format('d/m/Y H:i') ?: '—' }}</div>
                        </div>
                        <div class="col-md-4">
                            <div class="text-muted">Salida real / Cierre</div>
                            <div class="fw-semibold">{{ $ordenTrabajo->fecha_salida_real?->format('d/m/Y H:i') ?: 'En taller' }}</div>
                        </div>
                        <div class="col-md-4">
                            <div class="text-muted">Motivo de ingreso</div>
                            <div>{{ $ordenTrabajo->motivo_ingreso ?: '—' }}</div>
                        </div>
                        <div class="col-md-4">
                            <div class="text-muted">Diagnóstico</div>
                            <div>{{ $ordenTrabajo->diagnostico ?: '—' }}</div>
                        </div>
                        <div class="col-md-4">
                            <div class="text-muted">Observaciones</div>
                            <div>{{ $ordenTrabajo->observaciones ?: '—' }}</div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-lg-4">
            <div class="card card-outline card-danger shadow-sm h-100">
                <div class="card-header bg-white">
                    <h3 class="card-title fw-bold text-amason-petrol mb-0">Estado y Totales</h3>
                </div>
                <div class="card-body d-flex flex-column justify-content-between gap-3">
                    <div>
                        <div class="d-flex justify-content-between mb-2">
                            <span class="text-muted">Servicios:</span>
                            <span class="fw-semibold">S/ {{ number_format((float) $ordenTrabajo->total_servicios, 2) }}</span>
                        </div>
                        <div class="d-flex justify-content-between mb-2">
                            <span class="text-muted">Repuestos:</span>
                            <span class="fw-semibold">S/ {{ number_format((float) $ordenTrabajo->total_repuestos, 2) }}</span>
                        </div>
                        <hr class="my-2">
                        <div class="d-flex justify-content-between fs-5 fw-bold text-amason-petrol">
                            <span>Total Orden:</span>
                            <span>S/ {{ number_format((float) $ordenTrabajo->total_general, 2) }}</span>
                        </div>
                    </div>

                    @can('ordenes_trabajo.editar')
                        <form action="{{ route('ordenes-trabajo.estado', $ordenTrabajo) }}" method="POST" class="no-print border-top pt-3">
                            @csrf @method('PATCH')
                            <label for="estado" class="form-label small fw-bold">Cambiar estado de la OT</label>
                            <div class="input-group">
                                <select name="estado" id="estado" class="form-select">
                                    @foreach ([
                                        'pendiente' => 'Pendiente',
                                        'en_proceso' => 'En Proceso',
                                        'pausada' => 'Pausada',
                                        'finalizada' => 'Finalizada',
                                        'facturada' => 'Facturada',
                                        'anulada' => 'Anulada',
                                    ] as $val => $lbl)
                                        <option value="{{ $val }}" @selected($ordenTrabajo->estado === $val)>{{ $lbl }}</option>
                                    @endforeach
                                </select>
                                <button type="submit" class="btn btn-amason-red">Actualizar</button>
                            </div>
                        </form>
                    @endcan
                </div>
            </div>
        </div>
    </div>

    <div class="card card-outline card-primary shadow-sm mb-4">
        <div class="card-header bg-white d-flex justify-content-between align-items-center">
            <h3 class="card-title fw-bold text-amason-petrol mb-0"><i class="bi bi-people-fill me-2"></i>Técnicos Asignados</h3>
            <div>
                @forelse ($ordenTrabajo->tecnicos as $tecnicoAsignado)
                    <span class="badge badge-amason-petrol me-1">{{ $tecnicoAsignado->nombre_completo }}</span>
                @empty
                    <span class="badge badge-amason-red">Sin técnico asignado</span>
                @endforelse
            </div>
        </div>
        @can('ordenes_trabajo.asignar_tecnicos')
            <div class="card-body no-print">
                <form action="{{ route('ordenes-trabajo.tecnicos', $ordenTrabajo) }}" method="POST">
                    @csrf @method('PUT')
                    @php $idsAsignados = $ordenTrabajo->tecnicos->pluck('id')->all(); @endphp
                    <div class="row g-2 mb-3">
                        @foreach ($tecnicos as $tecnico)
                            <div class="col-md-4 col-lg-3">
                                <label class="border rounded p-2 d-flex align-items-center gap-2 bg-white h-100" style="cursor:pointer;">
                                    <input class="form-check-input mt-0" type="checkbox" name="tecnicos_ids[]" value="{{ $tecnico->id }}" @checked(in_array($tecnico->id, $idsAsignados, true))>
                                    <div>
                                        <div class="fw-semibold small">{{ $tecnico->nombre_completo }}</div>
                                        <div class="text-muted" style="font-size: 0.75rem;">{{ $tecnico->especialidad ?: 'General' }}</div>
                                    </div>
                                </label>
                            </div>
                        @endforeach
                    </div>
                    <div class="text-end">
                        <button type="submit" class="btn btn-sm btn-amason-petrol">
                            <i class="bi bi-check2 me-1"></i>Guardar Asignación de Técnicos
                        </button>
                    </div>
                </form>
            </div>
        @endcan
    </div>

    <div class="row g-4 mb-4">
        <div class="col-lg-6">
            <div class="card card-outline card-primary shadow-sm h-100">
                <div class="card-header bg-white">
                    <h3 class="card-title fw-bold text-amason-petrol mb-0"><i class="bi bi-wrench me-2"></i>Servicios de la Orden</h3>
                </div>
                <div class="card-body table-responsive p-0">
                    <table class="table table-hover align-middle mb-0 amason-table">
                        <thead>
                            <tr>
                                <th>Servicio</th>
                                <th class="text-center">Cant.</th>
                                <th class="text-end">P. Unit.</th>
                                <th class="text-end">Subtotal</th>
                                <th class="no-print"></th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse ($ordenTrabajo->servicios as $filaSrv)
                                <tr>
                                    <td>
                                        <span class="fw-semibold">{{ $filaSrv->descripcion }}</span>
                                        @if ($filaSrv->servicio)
                                            <div class="small text-muted">{{ $filaSrv->servicio->codigo }}</div>
                                        @endif
                                    </td>
                                    <td class="text-center">{{ $filaSrv->cantidad }}</td>
                                    <td class="text-end">S/ {{ number_format((float) $filaSrv->precio_unitario, 2) }}</td>
                                    <td class="text-end fw-semibold text-amason-petrol">S/ {{ number_format((float) $filaSrv->subtotal, 2) }}</td>
                                    <td class="text-end no-print">
                                        @can('ordenes_trabajo.editar')
                                            <form action="{{ route('ordenes-trabajo.servicios.quitar', [$ordenTrabajo, $filaSrv]) }}" method="POST" class="d-inline" data-confirmar="¿Retirar este servicio de la orden?">
                                                @csrf @method('DELETE')
                                                <button type="submit" class="btn btn-sm btn-outline-danger"><i class="bi bi-trash"></i></button>
                                            </form>
                                        @endcan
                                    </td>
                                </tr>
                            @empty
                                <tr><td colspan="5" class="text-center py-3 text-muted">Sin servicios agregados.</td></tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
                @can('ordenes_trabajo.editar')
                    <div class="card-footer bg-white no-print">
                        <form action="{{ route('ordenes-trabajo.servicios.agregar', $ordenTrabajo) }}" method="POST" class="row g-2 align-items-end">
                            @csrf
                            <div class="col-md-6">
                                <label class="form-label small mb-1">Agregar servicio</label>
                                <select name="servicio_id" id="selectAgregarServicio" class="form-select form-select-sm" required>
                                    <option value="">Seleccione...</option>
                                    @foreach ($servicios as $srv)
                                        <option value="{{ $srv->id }}" data-precio="{{ $srv->precio_base }}">{{ $srv->codigo }} - {{ $srv->nombre }}</option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="col-md-2">
                                <label class="form-label small mb-1">Cant.</label>
                                <input type="number" min="1" name="cantidad" class="form-control form-control-sm" value="1" required>
                            </div>
                            <div class="col-md-2">
                                <label class="form-label small mb-1">Precio</label>
                                <input type="number" step="0.01" min="0" name="precio_unitario" id="precioAgregarServicio" class="form-control form-control-sm" placeholder="Auto">
                            </div>
                            <div class="col-md-2">
                                <button type="submit" class="btn btn-sm btn-amason-petrol w-100"><i class="bi bi-plus-lg"></i></button>
                            </div>
                        </form>
                    </div>
                @endcan
            </div>
        </div>

        <div class="col-lg-6">
            <div class="card card-outline card-danger shadow-sm h-100">
                <div class="card-header bg-white">
                    <h3 class="card-title fw-bold text-amason-red mb-0"><i class="bi bi-box-seam me-2"></i>Repuestos Consumidos</h3>
                </div>
                <div class="card-body table-responsive p-0">
                    <table class="table table-hover align-middle mb-0 amason-table">
                        <thead>
                            <tr>
                                <th>Repuesto</th>
                                <th class="text-center">Cant.</th>
                                <th class="text-end">P. Unit.</th>
                                <th class="text-end">Subtotal</th>
                                <th class="no-print"></th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse ($ordenTrabajo->repuestos as $filaRep)
                                <tr>
                                    <td>
                                        <span class="fw-semibold">{{ $filaRep->repuesto?->nombre }}</span>
                                        <div class="small text-muted">{{ $filaRep->repuesto?->sku }}</div>
                                    </td>
                                    <td class="text-center">{{ $filaRep->cantidad }} {{ $filaRep->repuesto?->unidad }}</td>
                                    <td class="text-end">S/ {{ number_format((float) $filaRep->precio_unitario, 2) }}</td>
                                    <td class="text-end fw-semibold text-amason-red">S/ {{ number_format((float) $filaRep->subtotal, 2) }}</td>
                                    <td class="text-end no-print">
                                        @can('ordenes_trabajo.editar')
                                            <form action="{{ route('ordenes-trabajo.repuestos.quitar', [$ordenTrabajo, $filaRep]) }}" method="POST" class="d-inline" data-confirmar="¿Retirar este repuesto y devolverlo al stock del almacén?">
                                                @csrf @method('DELETE')
                                                <button type="submit" class="btn btn-sm btn-outline-danger" title="Retirar y devolver stock"><i class="bi bi-arrow-return-left"></i></button>
                                            </form>
                                        @endcan
                                    </td>
                                </tr>
                            @empty
                                <tr><td colspan="5" class="text-center py-3 text-muted">Sin repuestos asignados.</td></tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
                @can('ordenes_trabajo.editar')
                    <div class="card-footer bg-white no-print">
                        <form action="{{ route('ordenes-trabajo.repuestos.agregar', $ordenTrabajo) }}" method="POST" class="row g-2 align-items-end">
                            @csrf
                            <div class="col-md-6">
                                <label class="form-label small mb-1">Asignar repuesto (descuenta stock)</label>
                                <select name="repuesto_id" id="selectAgregarRepuesto" class="form-select form-select-sm" required>
                                    <option value="">Seleccione...</option>
                                    @foreach ($repuestos as $rep)
                                        <option value="{{ $rep->id }}" data-precio="{{ $rep->precio_venta }}" data-stock="{{ $rep->stock_actual }}">
                                            {{ $rep->sku }} - {{ $rep->nombre }} (Disp: {{ $rep->stock_actual }} {{ $rep->unidad }})
                                        </option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="col-md-2">
                                <label class="form-label small mb-1">Cant.</label>
                                <input type="number" min="1" name="cantidad" class="form-control form-control-sm" value="1" required>
                            </div>
                            <div class="col-md-2">
                                <label class="form-label small mb-1">Precio</label>
                                <input type="number" step="0.01" min="0" name="precio_unitario" id="precioAgregarRepuesto" class="form-control form-control-sm" placeholder="Auto">
                            </div>
                            <div class="col-md-2">
                                <button type="submit" class="btn btn-sm btn-amason-red w-100"><i class="bi bi-plus-lg"></i></button>
                            </div>
                        </form>
                    </div>
                @endcan
            </div>
        </div>
    </div>

    <div class="card card-outline card-primary shadow-sm">
        <div class="card-header bg-white">
            <h3 class="card-title fw-bold text-amason-petrol mb-0"><i class="bi bi-journal-check me-2"></i>Bitácora de Actividades de Técnicos</h3>
        </div>
        @can('ordenes_trabajo.registrar_actividades')
            <div class="card-body border-bottom no-print">
                <form action="{{ route('ordenes-trabajo.actividades.agregar', $ordenTrabajo) }}" method="POST" class="row g-3">
                    @csrf
                    <div class="col-md-4">
                        <label for="act_tecnico_id" class="form-label">Técnico <span class="text-danger">*</span></label>
                        <select name="tecnico_id" id="act_tecnico_id" class="form-select @error('tecnico_id') is-invalid @enderror" required>
                            <option value="">Seleccione técnico...</option>
                            @foreach ($tecnicos as $tecnico)
                                <option value="{{ $tecnico->id }}" @selected((string) old('tecnico_id') === (string) $tecnico->id)>{{ $tecnico->nombre_completo }}</option>
                            @endforeach
                        </select>
                        @error('tecnico_id')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>

                    <div class="col-md-4">
                        <label for="orden_trabajo_servicio_id" class="form-label">Servicio relacionado (opcional)</label>
                        <select name="orden_trabajo_servicio_id" id="orden_trabajo_servicio_id" class="form-select">
                            <option value="">Actividad general</option>
                            @foreach ($ordenTrabajo->servicios as $filaSrv)
                                <option value="{{ $filaSrv->id }}">{{ $filaSrv->descripcion }}</option>
                            @endforeach
                        </select>
                    </div>

                    <div class="col-md-4">
                        <label for="horas_trabajadas" class="form-label">Horas trabajadas</label>
                        <input type="number" step="0.25" min="0" name="horas_trabajadas" id="horas_trabajadas" class="form-control" value="{{ old('horas_trabajadas') }}" placeholder="Ej. 1.5">
                    </div>

                    <div class="col-md-6">
                        <label for="act_descripcion" class="form-label">Descripción del trabajo realizado <span class="text-danger">*</span></label>
                        <input type="text" name="descripcion" id="act_descripcion" class="form-control @error('descripcion') is-invalid @enderror" value="{{ old('descripcion') }}" required placeholder="Ej. Cambio de filtro de aceite y verificación de fugas...">
                        @error('descripcion')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>

                    <div class="col-md-3">
                        <label for="fecha_inicio" class="form-label">Inicio</label>
                        <input type="datetime-local" name="fecha_inicio" id="fecha_inicio" class="form-control" value="{{ old('fecha_inicio', now()->format('Y-m-d\TH:i')) }}">
                    </div>

                    <div class="col-md-3">
                        <label for="fecha_fin" class="form-label">Término</label>
                        <input type="datetime-local" name="fecha_fin" id="fecha_fin" class="form-control" value="{{ old('fecha_fin') }}">
                    </div>

                    <div class="col-md-9">
                        <label for="act_observaciones" class="form-label">Observaciones técnicas</label>
                        <input type="text" name="observaciones" id="act_observaciones" class="form-control" value="{{ old('observaciones') }}">
                    </div>

                    <div class="col-md-3 d-flex align-items-end">
                        <button type="submit" class="btn btn-amason-petrol w-100">
                            <i class="bi bi-plus-circle me-1"></i>Registrar Actividad
                        </button>
                    </div>
                </form>
            </div>
        @endcan
        <div class="card-body table-responsive p-0">
            <table class="table table-hover align-middle mb-0 amason-table">
                <thead>
                    <tr>
                        <th>Técnico</th>
                        <th>Actividad / Servicio</th>
                        <th>Horario</th>
                        <th class="text-center">Horas</th>
                        <th>Notas</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($ordenTrabajo->actividades as $actividad)
                        <tr>
                            <td class="fw-semibold text-amason-petrol">{{ $actividad->tecnico?->nombre_completo }}</td>
                            <td>
                                <div>{{ $actividad->descripcion }}</div>
                                @if ($actividad->ordenTrabajoServicio)
                                    <span class="badge bg-white text-amason-petrol border">{{ $actividad->ordenTrabajoServicio->descripcion }}</span>
                                @endif
                            </td>
                            <td class="small text-nowrap">
                                @if ($actividad->fecha_inicio)
                                    <div>Ini: {{ $actividad->fecha_inicio->format('d/m/Y H:i') }}</div>
                                @endif
                                @if ($actividad->fecha_fin)
                                    <div>Fin: {{ $actividad->fecha_fin->format('d/m/Y H:i') }}</div>
                                @endif
                            </td>
                            <td class="text-center">{{ $actividad->horas_trabajadas !== null ? number_format((float) $actividad->horas_trabajadas, 2) . ' h' : '—' }}</td>
                            <td class="small text-muted">{{ $actividad->observaciones ?: '—' }}</td>
                        </tr>
                    @empty
                        <tr><td colspan="5" class="text-center py-4 text-muted">Aún no se han registrado actividades técnicas en esta orden.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
@stop

@push('js')
<script>
document.addEventListener('DOMContentLoaded', function () {
    const selectServicio = document.getElementById('selectAgregarServicio');
    const precioServicio = document.getElementById('precioAgregarServicio');
    if (selectServicio && precioServicio) {
        selectServicio.addEventListener('change', function () {
            const opcion = selectServicio.options[selectServicio.selectedIndex];
            if (opcion && opcion.dataset.precio !== undefined) {
                precioServicio.value = parseFloat(opcion.dataset.precio).toFixed(2);
            }
        });
    }

    const selectRepuesto = document.getElementById('selectAgregarRepuesto');
    const precioRepuesto = document.getElementById('precioAgregarRepuesto');
    if (selectRepuesto && precioRepuesto) {
        selectRepuesto.addEventListener('change', function () {
            const opcion = selectRepuesto.options[selectRepuesto.selectedIndex];
            if (opcion && opcion.dataset.precio !== undefined) {
                precioRepuesto.value = parseFloat(opcion.dataset.precio).toFixed(2);
            }
        });
    }
});
</script>
@endpush

