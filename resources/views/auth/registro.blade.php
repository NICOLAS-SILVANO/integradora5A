{{--
    Vista de Registro (Crear cuenta)
    Formulario de registro con validación
    Incluye campos personalizados (nombres, apellidos, teléfono, etc.)
--}}
@extends('layouts.app')

@section('content')
<div class="auth-shell">
    <div class="container">
        <div class="row g-5 align-items-center">
            <div class="col-lg-5">
                <section class="auth-hero">
                    <span class="auth-hero__badge">Registro verificado</span>
                    <h1 class="auth-hero__title">Activa tu cuenta y suma esfuerzos a la comunidad</h1>
                    <p class="mb-4">Centralizamos reportes, coordinamos voluntarios y comunicamos hallazgos con la comunidad.</p>
                    <ul class="auth-hero__list">
                        <li>Sube evidencias y mantén seguimiento</li>
                        <li>Recibe alertas según tu ubicación</li>
                        <li>Comparte historias de reencuentro</li>
                    </ul>
                </section>
            </div>

            <div class="col-lg-7">
                <div class="auth-card">
                    <header class="auth-card__header">
                        <p class="auth-card__eyebrow">Crear cuenta</p>
                        <h2 class="auth-card__title">Registro de usuario</h2>
                        <p class="text-muted mb-0">Completa tus datos para comenzar a reportar o apoyar rescates.</p>
                    </header>

                    <form method="POST" action="{{ route('register') }}" enctype="multipart/form-data" class="auth-form">
                        @csrf

                        <div class="row g-3 mb-3">
                            <div class="col-md-6">
                                <label for="nombres" class="form-label">Nombre(s) <span class="text-danger">*</span></label>
                                <input id="nombres" type="text" class="form-control @error('nombres') is-invalid @enderror" name="nombres" value="{{ old('nombres') }}" required autocomplete="given-name" autofocus>
                                @error('nombres')
                                    <span class="invalid-feedback" role="alert"><strong>{{ $message }}</strong></span>
                                @enderror
                            </div>
                            <div class="col-md-6">
                                <label for="apellidos" class="form-label">Apellidos <span class="text-danger">*</span></label>
                                <input id="apellidos" type="text" class="form-control @error('apellidos') is-invalid @enderror" name="apellidos" value="{{ old('apellidos') }}" required autocomplete="family-name">
                                @error('apellidos')
                                    <span class="invalid-feedback" role="alert"><strong>{{ $message }}</strong></span>
                                @enderror
                            </div>
                        </div>

                        <div class="row g-3 mb-3">
                            <div class="col-md-6">
                                <label for="telefono" class="form-label">Teléfono</label>
                                <input id="telefono" type="tel" class="form-control @error('telefono') is-invalid @enderror" name="telefono" value="{{ old('telefono') }}" maxlength="15" pattern="[0-9]{10,15}" autocomplete="tel">
                                @error('telefono')
                                    <span class="invalid-feedback" role="alert"><strong>{{ $message }}</strong></span>
                                @enderror
                                <small class="text-muted">10 a 15 dígitos (opcional)</small>
                            </div>
                            <div class="col-md-6">
                                <label for="correo_electronico" class="form-label">Correo electrónico <span class="text-danger">*</span></label>
                                <input id="correo_electronico" type="email" class="form-control @error('correo_electronico') is-invalid @enderror" name="correo_electronico" value="{{ old('correo_electronico') }}" required autocomplete="email">
                                @error('correo_electronico')
                                    <span class="invalid-feedback" role="alert"><strong>{{ $message }}</strong></span>
                                @enderror
                            </div>
                        </div>

                        <div class="row g-3 mb-3">
                            <div class="col-md-6">
                                <label for="contraseña" class="form-label">Contraseña <span class="text-danger">*</span></label>
                                <input id="contraseña" type="password" class="form-control @error('contraseña') is-invalid @enderror" name="contraseña" required autocomplete="new-password">
                                @error('contraseña')
                                    <span class="invalid-feedback" role="alert"><strong>{{ $message }}</strong></span>
                                @enderror
                            </div>
                            <div class="col-md-6">
                                <label for="contraseña-confirm" class="form-label">Confirmar contraseña <span class="text-danger">*</span></label>
                                <input id="contraseña-confirm" type="password" class="form-control" name="contraseña_confirmation" required autocomplete="new-password">
                            </div>
                        </div>

                        <div class="mb-3">
                            <label for="foto_perfil" class="form-label">Foto de perfil</label>
                            <input id="foto_perfil" type="file" class="form-control @error('foto_perfil') is-invalid @enderror" name="foto_perfil" accept="image/*">
                            @error('foto_perfil')
                                <span class="invalid-feedback" role="alert"><strong>{{ $message }}</strong></span>
                            @enderror
                            <small class="text-muted">Opcional - Máximo 2MB</small>
                        </div>

                        <div class="mb-4">
                            <div class="alert alert-info small mb-3">
                                <i class="bi bi-info-circle-fill me-2"></i>
                                <strong>Importante:</strong> Antes de crear tu cuenta, debes leer y aceptar nuestra documentación legal, marcando la siguiente casilla.
                            </div>
                            
                            <div class="form-check">
                                <input class="form-check-input @error('terminos_aceptados') is-invalid @enderror" type="checkbox" id="terminos_aceptados" name="terminos_aceptados" value="1" {{ old('terminos_aceptados') ? 'checked' : '' }} required>
                                <label class="form-check-label" for="terminos_aceptados">
                                    He leído y acepto: 
                                    <a href="#" id="openTermsModal" class="link-primary fw-semibold">Términos y Condiciones</a>, 
                                    <a href="#" id="openPrivacyModal" class="link-primary fw-semibold">Política de Privacidad</a>, 
                                    <a href="#" id="openCookiesModal" class="link-primary fw-semibold">Política de Cookies</a> y 
                                    <a href="#" id="openLegalModal" class="link-primary fw-semibold">Aviso Legal</a>
                                    <span class="text-danger">*</span>
                                </label>
                                @error('terminos_aceptados')
                                    <span class="invalid-feedback d-block" role="alert"><strong>{{ $message }}</strong></span>
                                @enderror
                            </div>
                        </div>

                        <div class="d-flex justify-content-center">
                            <button type="submit" class="auth-primary-btn w-100">Crear cuenta</button>
                        </div>
                    </form>

                    <p class="auth-divider">o regístrate con</p>
                    <div class="auth-social">
                        <a href="{{ route('google.iniciar-sesion') }}" class="btn btn-google">
                            <img src="{{ asset('images/auth/google-logo.svg') }}" alt="Google logo" class="google-icon">
                            <span>Registrarse con Google</span>
                        </a>
                        <a href="{{ route('facebook.iniciar-sesion') }}" class="btn btn-facebook">
                            <img src="{{ asset('images/auth/facebook-logo.svg') }}" alt="Facebook logo" class="facebook-icon">
                            <span>Registrarse con Facebook</span>
                        </a>
                    </div>

                    <p class="auth-footer text-center">¿Ya tienes cuenta? <a href="{{ route('login') }}">Inicia sesión aquí.</a></p>
                </div>
            </div>
        </div>
    </div>
</div>

<x-modal-terminos />

@endsection

@push('scripts')
<script src="{{ asset('js/modal-terminos.js') }}"></script>
<script>
    // Prevenir acceso al formulario de registro desde caché del navegador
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
