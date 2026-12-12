@extends('plantillas.app')

@section('title', 'Registrar Movimiento de Inventario')

@section('content_header')
    <div class="d-flex justify-content-between align-items-center">
        <h1 class="m-0 text-amason-petrol fw-bold">Registrar Entrada / Salida de Repuesto</h1>
        <a href="{{ route('movimientos-inventario.index') }}" class="btn btn-outline-primary"><i class="bi bi-arrow-left me-1"></i>Volver al Kardex</a>
    </div>
@stop

@section('content')
    <div class="card card-outline card-primary shadow-sm">
        <form action="{{ route('movimientos-inventario.guardar') }}" method="POST">
            @csrf
            <div class="card-body">
                <div id="cajaAlertaStock" class="alert bg-white border border-danger text-amason-red d-none mb-3">
                    <i class="bi bi-shield-exclamation me-1"></i>
                    <span id="textoAlertaStock"></span>
                </div>

                <div class="row g-3">
                    <div class="col-md-6">
                        <label for="repuesto_id" class="form-label">Repuesto <span class="text-danger">*</span></label>
                        <select name="repuesto_id" id="repuesto_id" class="form-select @error('repuesto_id') is-invalid @enderror" required>
                            <option value="">Seleccione un repuesto...</option>
                            @foreach ($repuestos as $repuesto)
                                <option value="{{ $repuesto->id }}"
                                    data-stock="{{ $repuesto->stock_actual }}"
                                    data-minimo="{{ $repuesto->stock_minimo }}"
                                    data-unidad="{{ $repuesto->unidad }}"
                                    data-costo="{{ $repuesto->precio_costo }}"
                                    @selected((string) old('repuesto_id', $repuestoSeleccionadoId) === (string) $repuesto->id)>
                                    {{ $repuesto->sku }} - {{ $repuesto->nombre }} (Disponible: {{ $repuesto->stock_actual }} {{ $repuesto->unidad }})
                                </option>
                            @endforeach
                        </select>
                        @error('repuesto_id')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        <div class="form-text fw-semibold text-amason-petrol" id="infoRepuestoSeleccionado"></div>
                    </div>

                    <div class="col-md-3">
                        <label for="tipo" class="form-label">Tipo de movimiento <span class="text-danger">*</span></label>
                        <select name="tipo" id="tipo" class="form-select @error('tipo') is-invalid @enderror" required>
                            <option value="entrada" @selected(old('tipo', 'entrada') === 'entrada')>Entrada (+ Stock)</option>
                            <option value="salida" @selected(old('tipo') === 'salida')>Salida (- Stock)</option>
                            <option value="ajuste" @selected(old('tipo') === 'ajuste')>Ajuste Físico (= Stock)</option>
                        </select>
                        @error('tipo')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>

                    <div class="col-md-3">
                        <label for="motivo" class="form-label">Motivo <span class="text-danger">*</span></label>
                        @php
                            $motivos = [
                                'compra_proveedor' => 'Compra a Proveedor',
                                'inventario_inicial' => 'Inventario Inicial',
                                'devolucion_taller' => 'Devolución de Taller',
                                'consumo_orden' => 'Consumo en Orden de Trabajo',
                                'venta_directa' => 'Salida / Despacho Directo',
                                'merma_danio' => 'Merma / Daño',
                                'ajuste_fisico' => 'Ajuste por Conteo Físico',
                            ];
                        @endphp
                        <select name="motivo" id="motivo" class="form-select @error('motivo') is-invalid @enderror" required>
                            @foreach ($motivos as $valor => $etiqueta)
                                <option value="{{ $valor }}" @selected(old('motivo', 'compra_proveedor') === $valor)>{{ $etiqueta }}</option>
                            @endforeach
                        </select>
                        @error('motivo')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>

                    <div class="col-md-3">
                        <label for="cantidad" class="form-label"><span id="etiquetaCantidad">Cantidad</span> <span class="text-danger">*</span></label>
                        <input type="number" min="0" name="cantidad" id="cantidad" class="form-control @error('cantidad') is-invalid @enderror" value="{{ old('cantidad', 1) }}" required>
                        @error('cantidad')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>

                    <div class="col-md-3">
                        <label for="costo_unitario" class="form-label">Costo unitario (S/)</label>
                        <input type="number" step="0.01" min="0" name="costo_unitario" id="costo_unitario" class="form-control @error('costo_unitario') is-invalid @enderror" value="{{ old('costo_unitario') }}">
                        @error('costo_unitario')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>

                    <div class="col-md-3">
                        <label for="proveedor_id" class="form-label">Proveedor (en compras)</label>
                        <select name="proveedor_id" id="proveedor_id" class="form-select @error('proveedor_id') is-invalid @enderror">
                            <option value="">Opcional...</option>
                            @foreach ($proveedores as $proveedor)
                                <option value="{{ $proveedor->id }}" @selected((string) old('proveedor_id') === (string) $proveedor->id)>
                                    {{ $proveedor->razon_social }}
                                </option>
                            @endforeach
                        </select>
                        @error('proveedor_id')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>

                    <div class="col-md-3">
                        <label for="orden_trabajo_id" class="form-label">Orden de trabajo (opcional)</label>
                        <select name="orden_trabajo_id" id="orden_trabajo_id" class="form-select @error('orden_trabajo_id') is-invalid @enderror">
                            <option value="">Ninguna...</option>
                            @foreach ($ordenesTrabajo as $orden)
                                <option value="{{ $orden->id }}" @selected((string) old('orden_trabajo_id') === (string) $orden->id)>{{ $orden->codigo }}</option>
                            @endforeach
                        </select>
                        @error('orden_trabajo_id')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>

                    <div class="col-md-4">
                        <label for="documento_referencia" class="form-label">Documento de referencia</label>
                        <input type="text" name="documento_referencia" id="documento_referencia" class="form-control @error('documento_referencia') is-invalid @enderror" value="{{ old('documento_referencia') }}" placeholder="F001-00452 / GUIA-123">
                        @error('documento_referencia')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>

                    <div class="col-md-8">
                        <label for="observaciones" class="form-label">Observaciones</label>
                        <input type="text" name="observaciones" id="observaciones" class="form-control @error('observaciones') is-invalid @enderror" value="{{ old('observaciones') }}">
                        @error('observaciones')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>
                </div>
            </div>
            <div class="card-footer bg-white text-end">
                <a href="{{ route('movimientos-inventario.index') }}" class="btn btn-outline-primary me-2">Cancelar</a>
                <button type="submit" class="btn btn-amason-petrol"><i class="bi bi-save me-1"></i>Registrar Movimiento</button>
            </div>
        </form>
    </div>
@stop

@push('js')
<script>
document.addEventListener('DOMContentLoaded', function () {
    const selectorRepuesto = document.getElementById('repuesto_id');
    const selectorTipo = document.getElementById('tipo');
    const campoCantidad = document.getElementById('cantidad');
    const etiquetaCantidad = document.getElementById('etiquetaCantidad');
    const campoCosto = document.getElementById('costo_unitario');
    const infoElemento = document.getElementById('infoRepuestoSeleccionado');
    const cajaAlerta = document.getElementById('cajaAlertaStock');
    const textoAlerta = document.getElementById('textoAlertaStock');

    function actualizarEstadoStock(actualizarCosto) {
        const opcion = selectorRepuesto.options[selectorRepuesto.selectedIndex];
        const tipo = selectorTipo.value;
        const cantidad = parseInt(campoCantidad.value || '0', 10);

        etiquetaCantidad.textContent = tipo === 'ajuste' ? 'Nuevo stock físico total' : 'Cantidad';

        if (!opcion || !opcion.value) {
            infoElemento.textContent = '';
            cajaAlerta.classList.add('d-none');
            return;
        }

        const stock = parseInt(opcion.dataset.stock || '0', 10);
        const minimo = parseInt(opcion.dataset.minimo || '0', 10);
        const unidad = opcion.dataset.unidad || 'UND';
        const costo = opcion.dataset.costo || '';

        infoElemento.textContent = 'Stock disponible actual: ' + stock + ' ' + unidad + ' | Stock mínimo alerta: ' + minimo + ' ' + unidad;

        if (actualizarCosto && costo !== '') {
            campoCosto.value = costo;
        }

        if (tipo === 'salida' && cantidad > stock) {
            textoAlerta.textContent = 'La cantidad de salida (' + cantidad + ' ' + unidad + ') supera el stock disponible (' + stock + ' ' + unidad + ').';
            cajaAlerta.classList.remove('d-none');
        } else {
            cajaAlerta.classList.add('d-none');
        }
    }

    selectorRepuesto.addEventListener('change', function () { actualizarEstadoStock(true); });
    selectorTipo.addEventListener('change', function () { actualizarEstadoStock(false); });
    campoCantidad.addEventListener('input', function () { actualizarEstadoStock(false); });

    actualizarEstadoStock(campoCosto.value === '');
});
</script>
@endpush

