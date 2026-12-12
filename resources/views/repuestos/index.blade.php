@extends('plantillas.app')

@section('title', 'Repuestos e Inventario')

@section('content_header')
    <div class="row align-items-center">
        <div class="col-sm-6">
            <h1 class="m-0 text-amason-petrol fw-bold">Catálogo de Repuestos</h1>
        </div>
        <div class="col-sm-6 text-sm-end mt-2 mt-sm-0 d-flex justify-content-sm-end gap-2">
            @can('inventario.mover')
                <a href="{{ route('movimientos-inventario.index') }}" class="btn btn-outline-primary">
                    <i class="bi bi-arrow-left-right me-1"></i>Movimientos / Kardex
                </a>
            @endcan
            @can('repuestos.crear')
                <a href="{{ route('repuestos.crear') }}" class="btn btn-amason-petrol">
                    <i class="bi bi-plus-lg me-1"></i>Nuevo Repuesto
                </a>
            @endcan
        </div>
    </div>
@stop

@section('content')
    @if ($totalStockBajo > 0)
        <div class="alert bg-white border border-danger border-start border-4 text-amason-red shadow-sm d-flex justify-content-between align-items-center mb-3">
            <div>
                <i class="bi bi-exclamation-triangle-fill me-2"></i>
                <strong>Alerta:</strong> Hay <strong>{{ $totalStockBajo }}</strong> repuesto(s) con stock igual o inferior a su mínimo permitido.
            </div>
            <a href="{{ route('repuestos.index', ['solo_stock_bajo' => $soloStockBajo ? null : 1]) }}" class="btn btn-sm btn-amason-red">
                {{ $soloStockBajo ? 'Ver todos' : 'Ver solo alertas' }}
            </a>
        </div>
    @endif

    <div class="card card-outline card-primary shadow-sm">
        <div class="card-header bg-white">
            <form action="{{ route('repuestos.index') }}" method="GET" class="row g-2 align-items-center">
                <div class="col-md-5">
                    <div class="input-group">
                        <input type="text" name="buscar" class="form-control" placeholder="Buscar por SKU, nombre, marca o categoría..." value="{{ $busqueda }}" data-filtro-tabla="#tablaRepuestos">
                        <button type="submit" class="btn btn-outline-primary"><i class="bi bi-search"></i></button>
                    </div>
                </div>
                <div class="col-auto">
                    <div class="form-check">
                        <input type="checkbox" class="form-check-input" id="soloStockBajo" name="solo_stock_bajo" value="1" @checked($soloStockBajo) onchange="this.form.submit()">
                        <label class="form-check-label text-amason-red fw-semibold" for="soloStockBajo">Solo stock mínimo</label>
                    </div>
                </div>
                @if ($busqueda !== '' || $soloStockBajo)
                    <div class="col-auto">
                        <a href="{{ route('repuestos.index') }}" class="btn btn-outline-danger"><i class="bi bi-x-lg"></i> Limpiar</a>
                    </div>
                @endif
            </form>
        </div>
        <div class="card-body table-responsive p-0">
            <table class="table table-hover align-middle mb-0 amason-table" id="tablaRepuestos">
                <thead>
                    <tr>
                        <th>SKU</th>
                        <th>Repuesto</th>
                        <th>Categoría</th>
                        <th class="text-end">Costo</th>
                        <th class="text-end">Venta</th>
                        <th class="text-center">Stock Actual</th>
                        <th class="text-center">Mínimo</th>
                        <th class="text-end">Acciones</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($repuestos as $repuesto)
                        @php $esStockBajo = $repuesto->stock_actual <= $repuesto->stock_minimo; @endphp
                        <tr data-buscable>
                            <td><span class="badge bg-white text-amason-petrol border border-primary">{{ $repuesto->sku }}</span></td>
                            <td>
                                <div class="fw-semibold">{{ $repuesto->nombre }}</div>
                                <div class="small text-muted">
                                    {{ $repuesto->marca ?: 'Sin marca' }} · Ubic.: {{ $repuesto->ubicacion ?: '—' }}
                                </div>
                            </td>
                            <td>{{ $repuesto->categoria ?: '—' }}</td>
                            <td class="text-end">S/ {{ number_format((float) $repuesto->precio_costo, 2) }}</td>
                            <td class="text-end fw-semibold">S/ {{ number_format((float) $repuesto->precio_venta, 2) }}</td>
                            <td class="text-center">
                                <span class="badge {{ $esStockBajo ? 'badge-amason-red' : 'badge-amason-petrol' }}">
                                    {{ $repuesto->stock_actual }} {{ $repuesto->unidad }}
                                </span>
                            </td>
                            <td class="text-center text-muted">{{ $repuesto->stock_minimo }} {{ $repuesto->unidad }}</td>
                            <td class="text-end text-nowrap">
                                @can('repuestos.ver')
                                    <a href="{{ route('repuestos.ver', $repuesto) }}" class="btn btn-sm btn-outline-primary" title="Ver detalle">
                                        <i class="bi bi-eye"></i>
                                    </a>
                                @endcan
                                @can('inventario.mover')
                                    <a href="{{ route('movimientos-inventario.crear', ['repuesto_id' => $repuesto->id]) }}" class="btn btn-sm btn-outline-primary" title="Registrar entrada/salida">
                                        <i class="bi bi-arrow-left-right"></i>
                                    </a>
                                @endcan
                                @can('repuestos.editar')
                                    <a href="{{ route('repuestos.editar', $repuesto) }}" class="btn btn-sm btn-outline-primary" title="Editar">
                                        <i class="bi bi-pencil-square"></i>
                                    </a>
                                @endcan
                                @can('repuestos.eliminar')
                                    <form action="{{ route('repuestos.eliminar', $repuesto) }}" method="POST" class="d-inline" data-confirmar="¿Eliminar el repuesto {{ $repuesto->nombre }}?">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-sm btn-outline-danger" title="Eliminar"><i class="bi bi-trash"></i></button>
                                    </form>
                                @endcan
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="8" class="text-center py-4 text-muted">No se encontraron repuestos.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        @if ($repuestos->hasPages())
            <div class="card-footer bg-white">{{ $repuestos->links() }}</div>
        @endif
    </div>
@stop

