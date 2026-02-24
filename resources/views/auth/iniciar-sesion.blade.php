{{--
    Vista de Login (Inicio de sesión)
    Formulario de autenticación con opciones de OAuth (Google/Facebook)
    Incluye hero section con información de beneficios
--}}
@extends('layouts.app')

@section('content')
<div class="auth-shell">
    <div class="container">
        <div class="row g-5 align-items-center">
            <div class="col-lg-6">
                <section class="auth-hero">
                    <span class="auth-hero__badge">
                        Acceso seguro
                    </span>
                    <h1 class="auth-hero__title">Ingresa y continúa apoyando a la comunidad de PatitasPerdidas en tiempo real</h1>
                    <p class="mb-4">Centraliza reportes, responde alertas, consulta avistamientos y sincroniza con la comunidad de PatitasPerdidas.</p>
                    <ul class="auth-hero__list">
                        <li>Panel con las últimas incidencias en tu zona</li>
                        <li>Recibe alertas en tiempo real para ayudar a otros  </li>
                        <li>Gestiona el perfil de tus mascotas de forma segura.</li>
                    </ul>
                </section>
            </div>

            <div class="col-lg-6">
                <div class="auth-card">
                    <header class="auth-card__header">
                        <p class="auth-card__eyebrow">Bienvenido de nuevo</p>
                        <h2 class="auth-card__title">Inicia sesión</h2>
                        <p class="text-muted mb-0">Autentícate para ingresar a PatitasPerdidas.</p>
                    </header>

                    <form method="POST" action="{{ route('login') }}" class="auth-form">
                        @csrf

                        <div class="mb-4">
                            <label for="correo_electronico" class="form-label">Correo electrónico</label>
                            <input id="correo_electronico" type="email" class="form-control @error('correo_electronico') is-invalid @enderror" name="correo_electronico" value="{{ old('correo_electronico') }}" required autocomplete="email" autofocus>
                            @error('correo_electronico')
                                <span class="invalid-feedback" role="alert">
                                    <strong>{{ $message }}</strong>
                                </span>
                            @enderror
                        </div>

                        <div class="mb-4">
                            <label for="password" class="form-label">Contraseña</label>
                            <input id="password" type="password" class="form-control @error('password') is-invalid @enderror" name="password" required autocomplete="current-password">
                            @error('password')
                                <span class="invalid-feedback" role="alert">
                                    <strong>{{ $message }}</strong>
                                </span>
                            @enderror
                        </div>

                        <div class="mb-3">
                            <div class="form-check text-center mb-3">
                                <input class="form-check-input" type="checkbox" name="remember" id="remember" {{ old('remember') ? 'checked' : '' }}>
                                <label class="form-check-label" for="remember">
                                    Recordarme
                                </label>
                            </div>

                            <button type="submit" class="auth-primary-btn w-100 mb-2">
                                Iniciar sesión
                            </button>

                            @if (Route::has('password.request'))
                                <div class="text-center">
                                    <a class="btn btn-link px-0" href="{{ route('password.request') }}">¿Olvidaste tu contraseña?</a>
                                </div>
                            @endif
                        </div>
                    </form>

                    <p class="auth-divider">o continúa con</p>
                    <div class="auth-social">
                        <a href="{{ route('google.iniciar-sesion') }}" class="btn btn-google">
                            <img src="{{ asset('images/auth/google-logo.svg') }}" alt="Google logo" class="google-icon">
                            <span>Acceder con Google</span>
                        </a>
                        <a href="{{ route('facebook.iniciar-sesion') }}" class="btn btn-facebook">
                            <img src="{{ asset('images/auth/facebook-logo.svg') }}" alt="Facebook logo" class="facebook-icon">
                            <span>Acceder con Facebook</span>
                        </a>
                    </div>

                    @if (Route::has('register'))
                        <p class="auth-footer text-center">¿Aún no tienes cuenta? <a href="{{ route('register') }}">Regístrate y únete a la comunidad.</a></p>
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
    // Prevenir acceso al formulario de login desde caché del navegador
    // Si el usuario ya está autenticado y presionó "atrás", redirigir automáticamente
    window.addEventListener('pageshow', function(event) {
        // event.persisted = true significa que la página viene del cache (bfcache)
        if (event.persisted) {
            window.location.reload();
        }
    });

    // Verificar si el usuario está autenticado (inyectado desde el servidor)
    @auth
        // Si el usuario está autenticado, redirigir inmediatamente
        window.location.replace('{{ route('inicio') }}');
    @endauth
</script>
@endpush
