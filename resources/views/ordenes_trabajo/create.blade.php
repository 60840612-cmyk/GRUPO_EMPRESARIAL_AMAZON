@extends('plantillas.app')

@section('title', 'Nueva Orden de Trabajo')

@section('content_header')
    <div class="d-flex justify-content-between align-items-center">
        <h1 class="m-0 text-amason-petrol fw-bold">Generar Orden de Trabajo</h1>
        <a href="{{ route('ordenes-trabajo.index') }}" class="btn btn-outline-primary"><i class="bi bi-arrow-left me-1"></i>Volver</a>
    </div>
@stop

@section('content')
    <form action="{{ route('ordenes-trabajo.guardar') }}" method="POST" id="formularioCrearOrdenTrabajo">
        @csrf

        <div class="card card-outline card-primary shadow-sm mb-4">
            <div class="card-header bg-amason-petrol text-white">
                <h3 class="card-title fw-bold mb-0"><i class="bi bi-car-front-fill me-2"></i>1. Datos del Vehículo y Recepción</h3>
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
                                    @selected((string) old('vehiculo_id') === (string) $vehiculo->id)>
                                    {{ $vehiculo->placa }} - {{ $vehiculo->marca }} {{ $vehiculo->modelo }} | {{ $vehiculo->cliente?->nombre }}
                                </option>
                            @endforeach
                        </select>
                        @error('vehiculo_id')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        <div class="form-text text-amason-petrol fw-semibold" id="etiquetaClienteSeleccionado"></div>
                    </div>

                    <div class="col-md-2">
                        <label for="kilometraje_ingreso" class="form-label">Kilometraje <span class="text-danger">*</span></label>
                        <input type="number" min="0" name="kilometraje_ingreso" id="kilometraje_ingreso" class="form-control @error('kilometraje_ingreso') is-invalid @enderror" value="{{ old('kilometraje_ingreso', 0) }}" required>
                        @error('kilometraje_ingreso')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>

                    <div class="col-md-2">
                        <label for="fecha_ingreso" class="form-label">Fecha Ingreso <span class="text-danger">*</span></label>
                        <input type="datetime-local" name="fecha_ingreso" id="fecha_ingreso" class="form-control @error('fecha_ingreso') is-invalid @enderror" value="{{ old('fecha_ingreso', now()->format('Y-m-d\TH:i')) }}" required>
                        @error('fecha_ingreso')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>

                    <div class="col-md-2">
                        <label for="fecha_salida_estimada" class="form-label">Entrega Estimada</label>
                        <input type="datetime-local" name="fecha_salida_estimada" id="fecha_salida_estimada" class="form-control @error('fecha_salida_estimada') is-invalid @enderror" value="{{ old('fecha_salida_estimada') }}">
                        @error('fecha_salida_estimada')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>

                    <div class="col-md-4">
                        <label for="motivo_ingreso" class="form-label">Motivo de ingreso / Falla reportada</label>
                        <textarea name="motivo_ingreso" id="motivo_ingreso" rows="2" class="form-control @error('motivo_ingreso') is-invalid @enderror">{{ old('motivo_ingreso') }}</textarea>
                        @error('motivo_ingreso')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>

                    <div class="col-md-4">
                        <label for="diagnostico" class="form-label">Diagnóstico inicial</label>
                        <textarea name="diagnostico" id="diagnostico" rows="2" class="form-control @error('diagnostico') is-invalid @enderror">{{ old('diagnostico') }}</textarea>
                        @error('diagnostico')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>

                    <div class="col-md-4">
                        <label for="observaciones" class="form-label">Observaciones de recepción</label>
                        <textarea name="observaciones" id="observaciones" rows="2" class="form-control @error('observaciones') is-invalid @enderror">{{ old('observaciones') }}</textarea>
                        @error('observaciones')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>
                </div>
            </div>
        </div>

        <div class="card card-outline card-primary shadow-sm mb-4">
            <div class="card-header bg-white">
                <h3 class="card-title fw-bold text-amason-petrol mb-0"><i class="bi bi-people-fill me-2"></i>2. Técnicos Asignados</h3>
            </div>
            <div class="card-body">
                @php $tecnicosAnteriores = collect(old('tecnicos_ids', []))->map(fn ($id) => (string) $id)->all(); @endphp
                <div class="row g-2">
                    @forelse ($tecnicos as $tecnico)
                        <div class="col-md-4 col-lg-3">
                            <label class="border rounded p-2 d-flex align-items-center gap-2 bg-white h-100" style="cursor:pointer;">
                                <input class="form-check-input mt-0" type="checkbox" name="tecnicos_ids[]" value="{{ $tecnico->id }}" @checked(in_array((string) $tecnico->id, $tecnicosAnteriores, true))>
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
        </div>

        <div class="row g-4 mb-4">
            <div class="col-lg-6">
                <div class="card card-outline card-primary shadow-sm h-100">
                    <div class="card-header bg-white d-flex justify-content-between align-items-center">
                        <h3 class="card-title fw-bold text-amason-petrol mb-0"><i class="bi bi-wrench me-2"></i>3. Servicios</h3>
                        <button type="button" class="btn btn-sm btn-amason-petrol" id="btnAgregarFilaServicio">
                            <i class="bi bi-plus-lg me-1"></i>Agregar Servicio
                        </button>
                    </div>
                    <div class="card-body table-responsive p-0">
                        <table class="table align-middle mb-0 amason-table" id="tablaCrearServicios">
                            <thead>
                                <tr>
                                    <th>Servicio</th>
                                    <th style="width: 90px;">Cant.</th>
                                    <th style="width: 120px;">P. Unit.</th>
                                    <th class="text-end" style="width: 110px;">Subtotal</th>
                                    <th style="width: 45px;"></th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach (old('servicios', []) as $idx => $srvAnterior)
                                    <tr>
                                        <td>
                                            <select name="servicios[{{ $idx }}][servicio_id]" class="form-select form-select-sm js-select-servicio" required>
                                                <option value="">Seleccione...</option>
                                                @foreach ($servicios as $servicio)
                                                    <option value="{{ $servicio->id }}" data-precio="{{ $servicio->precio_base }}" @selected((string) ($srvAnterior['servicio_id'] ?? '') === (string) $servicio->id)>
                                                        {{ $servicio->codigo }} - {{ $servicio->nombre }}
                                                    </option>
                                                @endforeach
                                            </select>
                                        </td>
                                        <td><input type="number" min="1" name="servicios[{{ $idx }}][cantidad]" class="form-control form-control-sm js-fila-cantidad" value="{{ $srvAnterior['cantidad'] ?? 1 }}" required></td>
                                        <td><input type="number" step="0.01" min="0" name="servicios[{{ $idx }}][precio_unitario]" class="form-control form-control-sm js-fila-precio" value="{{ $srvAnterior['precio_unitario'] ?? 0 }}"></td>
                                        <td class="text-end fw-semibold js-fila-subtotal">S/ 0.00</td>
                                        <td><button type="button" class="btn btn-sm btn-outline-danger js-quitar-fila"><i class="bi bi-x-lg"></i></button></td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                    <div class="card-footer bg-white text-end fw-bold text-amason-petrol">
                        Subtotal Servicios: <span id="vistaTotalServicios">S/ 0.00</span>
                    </div>
                </div>
            </div>

            <div class="col-lg-6">
                <div class="card card-outline card-danger shadow-sm h-100">
                    <div class="card-header bg-white d-flex justify-content-between align-items-center">
                        <h3 class="card-title fw-bold text-amason-red mb-0"><i class="bi bi-box-seam me-2"></i>4. Repuestos a Consumir</h3>
                        <button type="button" class="btn btn-sm btn-amason-red" id="btnAgregarFilaRepuesto">
                            <i class="bi bi-plus-lg me-1"></i>Agregar Repuesto
                        </button>
                    </div>
                    <div class="card-body table-responsive p-0">
                        <table class="table align-middle mb-0 amason-table" id="tablaCrearRepuestos">
                            <thead>
                                <tr>
                                    <th>Repuesto (Stock)</th>
                                    <th style="width: 90px;">Cant.</th>
                                    <th style="width: 120px;">P. Unit.</th>
                                    <th class="text-end" style="width: 110px;">Subtotal</th>
                                    <th style="width: 45px;"></th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach (old('repuestos', []) as $idx => $repAnterior)
                                    <tr>
                                        <td>
                                            <select name="repuestos[{{ $idx }}][repuesto_id]" class="form-select form-select-sm js-select-repuesto" required>
                                                <option value="">Seleccione...</option>
                                                @foreach ($repuestos as $repuesto)
                                                    <option value="{{ $repuesto->id }}" data-precio="{{ $repuesto->precio_venta }}" data-stock="{{ $repuesto->stock_actual }}" @selected((string) ($repAnterior['repuesto_id'] ?? '') === (string) $repuesto->id)>
                                                        {{ $repuesto->sku }} - {{ $repuesto->nombre }} (Disp: {{ $repuesto->stock_actual }} {{ $repuesto->unidad }})
                                                    </option>
                                                @endforeach
                                            </select>
                                        </td>
                                        <td><input type="number" min="1" name="repuestos[{{ $idx }}][cantidad]" class="form-control form-control-sm js-fila-cantidad" value="{{ $repAnterior['cantidad'] ?? 1 }}" required></td>
                                        <td><input type="number" step="0.01" min="0" name="repuestos[{{ $idx }}][precio_unitario]" class="form-control form-control-sm js-fila-precio" value="{{ $repAnterior['precio_unitario'] ?? 0 }}"></td>
                                        <td class="text-end fw-semibold js-fila-subtotal">S/ 0.00</td>
                                        <td><button type="button" class="btn btn-sm btn-outline-danger js-quitar-fila"><i class="bi bi-x-lg"></i></button></td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                    <div class="card-footer bg-white text-end fw-bold text-amason-red">
                        Subtotal Repuestos: <span id="vistaTotalRepuestos">S/ 0.00</span>
                    </div>
                </div>
            </div>
        </div>

        <div class="card shadow-sm border-primary">
            <div class="card-body d-flex flex-wrap justify-content-between align-items-center gap-3 bg-white">
                <div>
                    <span class="text-muted me-2">Total Estimado de la Orden:</span>
                    <span class="fs-4 fw-bold text-amason-petrol" id="vistaTotalGeneral">S/ 0.00</span>
                </div>
                <div>
                    <a href="{{ route('ordenes-trabajo.index') }}" class="btn btn-outline-primary me-2">Cancelar</a>
                    <button type="submit" class="btn btn-amason-petrol btn-lg">
                        <i class="bi bi-check2-square me-1"></i>Generar Orden de Trabajo
                    </button>
                </div>
            </div>
        </div>
    </form>

    <template id="plantillaFilaServicio">
        <tr>
            <td>
                <select name="servicios[__IDX__][servicio_id]" class="form-select form-select-sm js-select-servicio" required>
                    <option value="">Seleccione...</option>
                    @foreach ($servicios as $servicio)
                        <option value="{{ $servicio->id }}" data-precio="{{ $servicio->precio_base }}">
                            {{ $servicio->codigo }} - {{ $servicio->nombre }}
                        </option>
                    @endforeach
                </select>
            </td>
            <td><input type="number" min="1" name="servicios[__IDX__][cantidad]" class="form-control form-control-sm js-fila-cantidad" value="1" required></td>
            <td><input type="number" step="0.01" min="0" name="servicios[__IDX__][precio_unitario]" class="form-control form-control-sm js-fila-precio" value="0.00"></td>
            <td class="text-end fw-semibold js-fila-subtotal">S/ 0.00</td>
            <td><button type="button" class="btn btn-sm btn-outline-danger js-quitar-fila"><i class="bi bi-x-lg"></i></button></td>
        </tr>
    </template>

    <template id="plantillaFilaRepuesto">
        <tr>
            <td>
                <select name="repuestos[__IDX__][repuesto_id]" class="form-select form-select-sm js-select-repuesto" required>
                    <option value="">Seleccione...</option>
                    @foreach ($repuestos as $repuesto)
                        <option value="{{ $repuesto->id }}" data-precio="{{ $repuesto->precio_venta }}" data-stock="{{ $repuesto->stock_actual }}">
                            {{ $repuesto->sku }} - {{ $repuesto->nombre }} (Disp: {{ $repuesto->stock_actual }} {{ $repuesto->unidad }})
                        </option>
                    @endforeach
                </select>
            </td>
            <td><input type="number" min="1" name="repuestos[__IDX__][cantidad]" class="form-control form-control-sm js-fila-cantidad" value="1" required></td>
            <td><input type="number" step="0.01" min="0" name="repuestos[__IDX__][precio_unitario]" class="form-control form-control-sm js-fila-precio" value="0.00"></td>
            <td class="text-end fw-semibold js-fila-subtotal">S/ 0.00</td>
            <td><button type="button" class="btn btn-sm btn-outline-danger js-quitar-fila"><i class="bi bi-x-lg"></i></button></td>
        </tr>
    </template>
@stop

@push('js')
<script>
document.addEventListener('DOMContentLoaded', function () {
    const selectorVehiculo = document.getElementById('vehiculo_id');
    const campoKilometraje = document.getElementById('kilometraje_ingreso');
    const etiquetaCliente = document.getElementById('etiquetaClienteSeleccionado');

    selectorVehiculo.addEventListener('change', function () {
        const opcion = selectorVehiculo.options[selectorVehiculo.selectedIndex];
        if (!opcion || !opcion.value) {
            etiquetaCliente.textContent = '';
            return;
        }
        campoKilometraje.value = opcion.dataset.kilometraje || '0';
        etiquetaCliente.textContent = 'Propietario: ' + (opcion.dataset.cliente || '');
    });

    if (selectorVehiculo.value) {
        const opcion = selectorVehiculo.options[selectorVehiculo.selectedIndex];
        etiquetaCliente.textContent = 'Propietario: ' + (opcion?.dataset?.cliente || '');
    }

    let indiceServicio = document.querySelectorAll('#tablaCrearServicios tbody tr').length;
    let indiceRepuesto = document.querySelectorAll('#tablaCrearRepuestos tbody tr').length;

    function recalcularTotales() {
        let totalSrv = 0;
        let totalRep = 0;

        document.querySelectorAll('#tablaCrearServicios tbody tr').forEach(function (fila) {
            const cantidad = parseFloat(fila.querySelector('.js-fila-cantidad')?.value || '0') || 0;
            const precio = parseFloat(fila.querySelector('.js-fila-precio')?.value || '0') || 0;
            const subtotal = cantidad * precio;
            totalSrv += subtotal;
            fila.querySelector('.js-fila-subtotal').textContent = 'S/ ' + subtotal.toFixed(2);
        });

        document.querySelectorAll('#tablaCrearRepuestos tbody tr').forEach(function (fila) {
            const cantidad = parseFloat(fila.querySelector('.js-fila-cantidad')?.value || '0') || 0;
            const precio = parseFloat(fila.querySelector('.js-fila-precio')?.value || '0') || 0;
            const subtotal = cantidad * precio;
            totalRep += subtotal;
            fila.querySelector('.js-fila-subtotal').textContent = 'S/ ' + subtotal.toFixed(2);
        });

        document.getElementById('vistaTotalServicios').textContent = 'S/ ' + totalSrv.toFixed(2);
        document.getElementById('vistaTotalRepuestos').textContent = 'S/ ' + totalRep.toFixed(2);
        document.getElementById('vistaTotalGeneral').textContent = 'S/ ' + (totalSrv + totalRep).toFixed(2);
    }

    function vincularEventosFila(fila) {
        const selector = fila.querySelector('select');
        const cantidad = fila.querySelector('.js-fila-cantidad');
        const precio = fila.querySelector('.js-fila-precio');
        const btnQuitar = fila.querySelector('.js-quitar-fila');

        if (selector) {
            selector.addEventListener('change', function () {
                const opcion = selector.options[selector.selectedIndex];
                if (opcion && opcion.dataset.precio !== undefined) {
                    precio.value = parseFloat(opcion.dataset.precio).toFixed(2);
                }
                if (opcion && opcion.dataset.stock) {
                    cantidad.setAttribute('max', opcion.dataset.stock);
                } else {
                    cantidad.removeAttribute('max');
                }
                recalcularTotales();
            });
        }

        cantidad?.addEventListener('input', recalcularTotales);
        precio?.addEventListener('input', recalcularTotales);
        btnQuitar?.addEventListener('click', function () {
            fila.remove();
            recalcularTotales();
        });
    }

    document.getElementById('btnAgregarFilaServicio').addEventListener('click', function () {
        const html = document.getElementById('plantillaFilaServicio').innerHTML.replace(/__IDX__/g, indiceServicio++);
        const cuerpo = document.querySelector('#tablaCrearServicios tbody');
        cuerpo.insertAdjacentHTML('beforeend', html);
        vincularEventosFila(cuerpo.lastElementChild);
        recalcularTotales();
    });

    document.getElementById('btnAgregarFilaRepuesto').addEventListener('click', function () {
        const html = document.getElementById('plantillaFilaRepuesto').innerHTML.replace(/__IDX__/g, indiceRepuesto++);
        const cuerpo = document.querySelector('#tablaCrearRepuestos tbody');
        cuerpo.insertAdjacentHTML('beforeend', html);
        vincularEventosFila(cuerpo.lastElementChild);
        recalcularTotales();
    });

    document.querySelectorAll('#tablaCrearServicios tbody tr, #tablaCrearRepuestos tbody tr').forEach(vincularEventosFila);
    recalcularTotales();
});
</script>
@endpush

