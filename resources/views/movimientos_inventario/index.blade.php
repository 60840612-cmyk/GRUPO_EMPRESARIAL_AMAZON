@extends('plantillas.app')

@section('title', 'Movimientos de Inventario (Kardex)')

@section('content_header')
    <div class="row align-items-center">
        <div class="col-sm-6">
            <h1 class="m-0 text-amason-petrol fw-bold">Entradas y Salidas de Repuestos</h1>
        </div>
        <div class="col-sm-6 text-sm-end mt-2 mt-sm-0 d-flex justify-content-sm-end gap-2">
            <a href="{{ route('repuestos.index') }}" class="btn btn-outline-primary">
                <i class="bi bi-box-seam me-1"></i>Catálogo de Repuestos
            </a>
            <a href="{{ route('movimientos-inventario.crear') }}" class="btn btn-amason-petrol">
                <i class="bi bi-plus-lg me-1"></i>Registrar Movimiento
            </a>
        </div>
    </div>
@stop

@section('content')
    <div class="card card-outline card-primary shadow-sm">
        <div class="card-header bg-white">
            <form action="{{ route('movimientos-inventario.index') }}" method="GET" class="row g-2 align-items-center">
                <div class="col-md-5">
                    <select name="repuesto_id" class="form-select" onchange="this.form.submit()">
                        <option value="">Todos los repuestos...</option>
                        @foreach ($repuestos as $repuesto)
                            <option value="{{ $repuesto->id }}" @selected((string) $repuestoId === (string) $repuesto->id)>
                                {{ $repuesto->sku }} - {{ $repuesto->nombre }} (Stock: {{ $repuesto->stock_actual }} {{ $repuesto->unidad }})
                            </option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-3">
                    <select name="tipo" class="form-select" onchange="this.form.submit()">
                        <option value="">Todos los tipos</option>
                        <option value="entrada" @selected($tipo === 'entrada')>Entradas</option>
                        <option value="salida" @selected($tipo === 'salida')>Salidas</option>
                        <option value="ajuste" @selected($tipo === 'ajuste')>Ajustes</option>
                    </select>
                </div>
                @if ($repuestoId || $tipo !== '')
                    <div class="col-auto">
                        <a href="{{ route('movimientos-inventario.index') }}" class="btn btn-outline-danger">Limpiar filtros</a>
                    </div>
                @endif
            </form>
        </div>
        <div class="card-body table-responsive p-0">
            <table class="table table-hover align-middle mb-0 amason-table">
                <thead>
                    <tr>
                        <th>Fecha / Hora</th>
                        <th>Repuesto</th>
                        <th>Tipo</th>
                        <th>Motivo</th>
                        <th class="text-center">Cant.</th>
                        <th class="text-center">Stock Ant. → Nuevo</th>
                        <th>Referencia</th>
                        <th>Usuario</th>
                        <th class="text-end">Acción</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($movimientos as $movimiento)
                        @php $insignia = \App\Support\InsigniaEstado::movimiento($movimiento->tipo); @endphp
                        <tr>
                            <td class="small text-nowrap">{{ $movimiento->fecha_movimiento?->format('d/m/Y H:i') }}</td>
                            <td>
                                <span class="badge bg-white text-amason-petrol border border-primary">{{ $movimiento->repuesto?->sku }}</span>
                                <span class="fw-semibold">{{ $movimiento->repuesto?->nombre }}</span>
                            </td>
                            <td><span class="badge {{ $insignia['clase'] }}">{{ $insignia['etiqueta'] }}</span></td>
                            <td class="small">{{ ucwords(str_replace('_', ' ', $movimiento->motivo)) }}</td>
                            <td class="text-center fw-bold {{ $movimiento->tipo === 'salida' ? 'text-amason-red' : 'text-amason-petrol' }}">
                                {{ $movimiento->tipo === 'salida' ? '-' : ($movimiento->tipo === 'entrada' ? '+' : 'Δ ') }}{{ $movimiento->cantidad }}
                            </td>
                            <td class="text-center small">
                                {{ $movimiento->stock_anterior }} → <strong class="text-amason-petrol">{{ $movimiento->stock_posterior }}</strong>
                                <span class="text-muted">{{ $movimiento->repuesto?->unidad }}</span>
                            </td>
                            <td class="small">
                                @if ($movimiento->ordenTrabajo)
                                    <a href="{{ route('ordenes-trabajo.ver', $movimiento->ordenTrabajo) }}" class="badge badge-amason-petrol text-decoration-none">{{ $movimiento->ordenTrabajo->codigo }}</a>
                                @endif
                                @if ($movimiento->proveedor)
                                    <div>Prov.: {{ $movimiento->proveedor->razon_social }}</div>
                                @endif
                                @if ($movimiento->documento_referencia)
                                    <div class="text-muted">Doc.: {{ $movimiento->documento_referencia }}</div>
                                @endif
                            </td>
                            <td class="small">{{ $movimiento->usuario?->nombre ?? '—' }}</td>
                            <td class="text-end text-nowrap">
                                <a href="{{ route('movimientos-inventario.ver', $movimiento) }}" class="btn btn-sm btn-outline-primary" title="Ver detalle">
                                    <i class="bi bi-eye"></i>
                                </a>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="9" class="text-center py-4 text-muted">No hay movimientos de inventario registrados.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        @if ($movimientos->hasPages())
            <div class="card-footer bg-white">{{ $movimientos->links() }}</div>
        @endif
    </div>
@stop

