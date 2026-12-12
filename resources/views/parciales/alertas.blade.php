@if (session('exito'))
    <div class="alert border border-primary border-start border-4 bg-white text-amason-petrol shadow-sm alert-dismissible fade show" role="alert" data-autocerrar="true">
        <i class="bi bi-check-circle-fill me-2"></i><strong>{{ session('exito') }}</strong>
        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Cerrar"></button>
    </div>
@endif

@if (session('advertencia'))
    <div class="alert border border-danger border-start border-4 bg-white text-amason-red shadow-sm alert-dismissible fade show" role="alert">
        <i class="bi bi-exclamation-triangle-fill me-2"></i><strong>{{ session('advertencia') }}</strong>
        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Cerrar"></button>
    </div>
@endif

@if (session('error'))
    <div class="alert bg-amason-red text-white shadow-sm alert-dismissible fade show" role="alert">
        <i class="bi bi-exclamation-triangle-fill me-2"></i>{{ session('error') }}
        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="alert" aria-label="Cerrar"></button>
    </div>
@endif

@if ($errors->any())
    <div class="alert bg-amason-red text-white shadow-sm alert-dismissible fade show" role="alert">
        <i class="bi bi-exclamation-circle-fill me-2"></i><strong>Revisa los siguientes errores:</strong>
        <ul class="mb-0 mt-1">
            @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="alert" aria-label="Cerrar"></button>
    </div>
@endif

