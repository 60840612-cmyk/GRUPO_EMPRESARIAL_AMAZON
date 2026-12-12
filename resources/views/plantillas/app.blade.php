@extends('adminlte::page')

@push('css')
    <link rel="stylesheet" href="{{ asset('css/amason.css') }}">
@endpush

@section('content_top_nav_right')
    @can('repuestos.ver')
        @if (isset($repuestosStockBajoNav))
            <li class="nav-item dropdown">
                <a class="nav-link position-relative" data-bs-toggle="dropdown" href="#" title="Alertas de Stock Mínimo">
                    <i class="bi bi-bell-fill"></i>
                    @if ($repuestosStockBajoNav->count() > 0)
                        <span class="position-absolute top-0 start-100 translate-middle badge rounded-pill badge-amason-red">
                            {{ $repuestosStockBajoNav->count() }}
                        </span>
                    @endif
                </a>
                <div class="dropdown-menu dropdown-menu-end shadow" style="min-width: 280px;">
                    <span class="dropdown-header fw-semibold text-amason-petrol">
                        Alertas de Stock Mínimo
                    </span>
                    <div class="dropdown-divider"></div>
                    @forelse ($repuestosStockBajoNav as $repuesto)
                        <a href="{{ route('repuestos.index', ['solo_stock_bajo' => 1]) }}" class="dropdown-item small d-flex justify-content-between align-items-center">
                            <span class="text-truncate me-2">{{ $repuesto->nombre }}</span>
                            <span class="badge badge-amason-red">{{ $repuesto->stock_actual }}/{{ $repuesto->stock_minimo }} {{ $repuesto->unidad }}</span>
                        </a>
                    @empty
                        <span class="dropdown-item-text small text-muted">Sin alertas de stock bajo.</span>
                    @endforelse
                    <div class="dropdown-divider"></div>
                    <a href="{{ route('repuestos.index', ['solo_stock_bajo' => 1]) }}" class="dropdown-item dropdown-footer text-center small text-amason-petrol fw-semibold">
                        Ver repuestos en stock mínimo
                    </a>
                </div>
            </li>
        @endif
    @endcan
@stop

@push('content')
    @include('parciales.alertas')
@endpush

@section('footer')
    <div class="float-end d-none d-sm-inline">
        Laravel 12 · PHP 8.2
    </div>
    <strong>AMASON SAC</strong> — Sistema de Gestión de Taller y Almacén.
@stop

@push('js')
    <script src="{{ asset('js/amason.js') }}"></script>
@endpush

