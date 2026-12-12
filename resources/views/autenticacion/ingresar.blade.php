@extends('adminlte::auth.auth-page', ['authType' => 'login'])

@section('title', 'Iniciar sesión')

@push('css')
    <link rel="stylesheet" href="{{ asset('css/amason.css') }}">
@endpush

@section('auth_header')
    <span class="fw-bold text-amason-petrol">Iniciar sesión en el sistema</span>
@stop

@section('auth_body')
    <p class="text-muted text-center small mb-3">Ingresa tus credenciales para acceder al panel</p>

    <form action="{{ route('ingresar.intentar') }}" method="POST" novalidate>
        @csrf

        <div class="mb-3">
            <label for="correo" class="form-label visually-hidden">Correo electrónico</label>
            <div class="input-group">
                <span class="input-group-text bg-white text-amason-petrol"><i class="bi bi-envelope"></i></span>
                <input
                    type="email"
                    name="correo"
                    id="correo"
                    class="form-control @error('correo') is-invalid @enderror"
                    value="{{ old('correo') }}"
                    placeholder="Correo electrónico"
                    required
                    autofocus
                >
                @error('correo')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>
        </div>

        <div class="mb-3">
            <label for="contrasena" class="form-label visually-hidden">Contraseña</label>
            <div class="input-group">
                <span class="input-group-text bg-white text-amason-petrol"><i class="bi bi-lock"></i></span>
                <input
                    type="password"
                    name="contrasena"
                    id="contrasena"
                    class="form-control @error('contrasena') is-invalid @enderror"
                    placeholder="Contraseña"
                    required
                >
                <button
                    type="button"
                    class="btn btn-outline-primary"
                    data-alternar-contrasena="contrasena"
                    title="Mostrar u ocultar contraseña"
                >
                    <i class="bi bi-eye"></i>
                </button>
                @error('contrasena')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>
        </div>

        <div class="row align-items-center">
            <div class="col-7">
                <div class="form-check">
                    <input class="form-check-input" type="checkbox" name="recordar" id="recordar" {{ old('recordar') ? 'checked' : '' }}>
                    <label class="form-check-label" for="recordar">Recordarme</label>
                </div>
            </div>
            <div class="col-5 d-grid">
                <button type="submit" class="btn btn-amason-red">
                    <i class="bi bi-box-arrow-in-right me-1"></i>Ingresar
                </button>
            </div>
        </div>
    </form>
@stop

@section('auth_footer')
    <p class="text-center text-amason-petrol small mb-0 fw-semibold">
        AMASON SAC — Control de Acceso
    </p>
@stop

@push('js')
    <script src="{{ asset('js/amason.js') }}"></script>
@endpush

