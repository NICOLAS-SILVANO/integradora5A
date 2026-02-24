{{--
    Vista de Perfil de Usuario
    Sigue el diseño de las páginas de autenticación con paleta tierra/café
--}}
@extends('layouts.app')

@section('title', 'Mi Perfil')

@section('content')
<div class="perfil-shell">
    <div class="container">
        @if(session('success'))
            <div class="perfil-alert perfil-alert--success" id="alert-success">
                {{ session('success') }}
            </div>
        @endif

        @if(session('error'))
            <div class="perfil-alert perfil-alert--danger" id="alert-error">
                {{ session('error') }}
            </div>
        @endif

        {{-- Card principal con todos los datos --}}
        <div class="perfil-card">
            <div class="perfil-card__header">
                <h1 class="perfil-card__title">Mi Perfil</h1>
            </div>

            {{-- Avatar y nombre --}}
            <div class="perfil-avatar-section">
                <div class="perfil-avatar">
                    @if(auth()->user()->foto_perfil)
                        <img src="{{ Storage::url(auth()->user()->foto_perfil) }}" alt="{{ auth()->user()->nombres }}">
                    @elseif(auth()->user()->avatar_url)
                        <img src="{{ auth()->user()->avatar_url }}" alt="{{ auth()->user()->nombres }}">
                    @else
                        <div class="perfil-avatar-placeholder">
                            {{ strtoupper(substr(auth()->user()->nombres, 0, 1)) }}
                        </div>
                    @endif
                    
                    @if(auth()->user()->correo_verificado_en)
                        <div class="perfil-badge-verificado" title="Correo verificado">
                            ✓
                        </div>
                    @endif
                </div>
                
                <div class="perfil-user-info">
                    <h2>{{ auth()->user()->nombres }} {{ auth()->user()->apellidos }}</h2>

                    @if(auth()->user()->id_google || auth()->user()->id_facebook)
                        <div class="perfil-oauth-badges">
                            @if(auth()->user()->id_google)
                                <span class="perfil-oauth-badge">
                                    <img src="https://www.google.com/favicon.ico" alt="Google">
                                    Google
                                </span>
                            @endif
                            @if(auth()->user()->id_facebook)
                                <span class="perfil-oauth-badge">
                                    <img src="https://www.facebook.com/favicon.ico" alt="Facebook">
                                    Facebook
                                </span>
                            @endif
                        </div>
                    @endif
                </div>
            </div>

            {{-- Datos en cajitas (formato horizontal: Título: Valor) --}}
            <div class="perfil-data-grid">
                {{-- Correo Electrónico --}}
                <div class="perfil-data-box perfil-data-box--horizontal">
                    <span class="perfil-data-box__label">Correo Electrónico:</span>
                    <span class="perfil-data-box__value">{{ auth()->user()->correo_electronico }}</span>
                </div>

                {{-- Teléfono --}}
                <div class="perfil-data-box perfil-data-box--horizontal">
                    <span class="perfil-data-box__label">Teléfono:</span>
                    <span class="perfil-data-box__value">
                        @if(auth()->user()->telefono)
                            {{ auth()->user()->telefono }}
                        @else
                            <span class="perfil-data-empty">No especificado</span>
                        @endif
                    </span>
                </div>

                {{-- Correo Verificado --}}
                <div class="perfil-data-box perfil-data-box--horizontal">
                    <span class="perfil-data-box__label">Correo Verificado:</span>
                    <span class="perfil-data-box__value">
                        @if(auth()->user()->correo_verificado_en)
                            <span style="color: var(--pp-success); font-weight: 600;">Verificado</span>
                        @else
                            <span class="perfil-data-empty">No verificado</span>
                        @endif
                    </span>
                </div>

                {{-- Miembro desde --}}
                <div class="perfil-data-box perfil-data-box--horizontal">
                    <span class="perfil-data-box__label">Miembro desde:</span>
                    <span class="perfil-data-box__value">{{ auth()->user()->fecha_registro->format('d/m/Y') }}</span>
                </div>
            </div>

            {{-- Biografía (si existe, en caja aparte más grande) --}}
            @if(auth()->user()->biografia)
                <div class="perfil-bio-box">
                    <div class="perfil-bio-box__label">Cuéntanos un poco sobre ti:</div>
                    <div class="perfil-bio-box__value">{{ auth()->user()->biografia }}</div>
                </div>
            @endif

            {{-- Botones de acción --}}
            <div class="perfil-actions">
                <a href="{{ route('perfil.editar') }}" class="perfil-btn">
                    <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" style="margin-right: 8px;">
                        <path d="M11 4H4a2 2 0 0 0-2 2v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2v-7"/>
                        <path d="M18.5 2.5a2.121 2.121 0 0 1 3 3L12 15l-4 1 1-4 9.5-9.5z"/>
                    </svg>
                    Editar Perfil
                </a>
            </div>
        </div>

        {{-- Zona de Peligro --}}
        <div class="perfil-danger-zone">
            <div class="perfil-danger-zone__header">
                <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                    <path d="M10.29 3.86L1.82 18a2 2 0 0 0 1.71 3h16.94a2 2 0 0 0 1.71-3L13.71 3.86a2 2 0 0 0-3.42 0z"/>
                    <line x1="12" y1="9" x2="12" y2="13"/>
                    <line x1="12" y1="17" x2="12.01" y2="17"/>
                </svg>
                <h3>Zona de Peligro</h3>
            </div>
            
            <div class="perfil-danger-grid">
                {{-- Suspender cuenta --}}
                <div class="perfil-danger-item">
                    <h4>Suspender Cuenta</h4>
                    <p>Suspende temporalmente tu cuenta. Podrás reactivarla más tarde.</p>
                    <button type="button" class="perfil-btn perfil-btn--warning" data-bs-toggle="modal" data-bs-target="#modalSuspender">
                        <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" style="margin-right: 8px;">
                            <rect x="6" y="4" width="4" height="16"/>
                            <rect x="14" y="4" width="4" height="16"/>
                        </svg>
                        Suspender Cuenta
                    </button>
                </div>

                {{-- Eliminar cuenta --}}
                <div class="perfil-danger-item">
                    <h4>Eliminar Cuenta</h4>
                    <p>Elimina permanentemente tu cuenta y todos tus datos. Esta acción no se puede deshacer.</p>
                    <button type="button" class="perfil-btn perfil-btn--danger" data-bs-toggle="modal" data-bs-target="#modalEliminar">
                        <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" style="margin-right: 8px;">
                            <polyline points="3 6 5 6 21 6"/>
                            <path d="M19 6v14a2 2 0 0 1-2 2H7a2 2 0 0 1-2-2V6m3 0V4a2 2 0 0 1 2-2h4a2 2 0 0 1 2 2v2"/>
                            <line x1="10" y1="11" x2="10" y2="17"/>
                            <line x1="14" y1="11" x2="14" y2="17"/>
                        </svg>
                        Eliminar Cuenta
                    </button>
                </div>
            </div>
        </div>
    </div>
</div>

{{-- Modal Suspender Cuenta --}}
<div class="modal fade" id="modalSuspender" tabindex="-1" aria-labelledby="modalSuspenderLabel" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <form method="POST" action="{{ route('perfil.suspender') }}">
                @csrf
                <div class="modal-header">
                    <h5 class="modal-title" id="modalSuspenderLabel">Suspender Cuenta</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <p>¿Estás seguro de que deseas suspender tu cuenta temporalmente?</p>
                    <div class="mb-3">
                        <label for="razon_suspension" class="form-label">Razón (opcional)</label>
                        <textarea 
                            class="form-control" 
                            id="razon_suspension" 
                            name="razon" 
                            rows="3"
                            placeholder="¿Por qué deseas suspender tu cuenta?"></textarea>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancelar</button>
                    <button type="submit" class="perfil-btn perfil-btn--warning">Suspender</button>
                </div>
            </form>
        </div>
    </div>
</div>

{{-- Modal Eliminar Cuenta --}}
<div class="modal fade" id="modalEliminar" tabindex="-1" aria-labelledby="modalEliminarLabel" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <form method="POST" action="{{ route('perfil.eliminar') }}">
                @csrf
                @method('DELETE')
                <div class="modal-header">
                    <h5 class="modal-title" id="modalEliminarLabel">
                        <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" style="margin-right: 8px; vertical-align: middle;">
                            <path d="M10.29 3.86L1.82 18a2 2 0 0 0 1.71 3h16.94a2 2 0 0 0 1.71-3L13.71 3.86a2 2 0 0 0-3.42 0z"/>
                            <line x1="12" y1="9" x2="12" y2="13"/>
                            <line x1="12" y1="17" x2="12.01" y2="17"/>
                        </svg>
                        Eliminar Cuenta Permanentemente
                    </h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <div class="perfil-alert perfil-alert--danger mb-3">
                        <strong>¡Atención!</strong> Esta acción eliminará permanentemente tu cuenta y todos tus datos.
                    </div>

                    <div class="mb-3">
                        <label for="contraseña_confirmacion" class="form-label">Confirma tu contraseña</label>
                        <input 
                            type="password" 
                            class="form-control" 
                            id="contraseña_confirmacion" 
                            name="password"
                            required>
                    </div>

                    <div class="mb-3">
                        <label for="confirmacion_texto" class="form-label">
                            Escribe <strong>ELIMINAR</strong> para confirmar
                        </label>
                        <input 
                            type="text" 
                            class="form-control" 
                            id="confirmacion_texto" 
                            name="confirmacion"
                            required
                            placeholder="ELIMINAR">
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancelar</button>
                    <button type="submit" class="perfil-btn perfil-btn--danger">Eliminar Definitivamente</button>
                </div>
            </form>
        </div>
    </div>
</div>

{{-- Script para auto-ocultar alertas después de 5 segundos --}}
<script>
    document.addEventListener('DOMContentLoaded', function() {
        // Auto-ocultar alerta de éxito
        const successAlert = document.getElementById('alert-success');
        if (successAlert) {
            setTimeout(function() {
                successAlert.style.transition = 'opacity 0.5s ease';
                successAlert.style.opacity = '0';
                setTimeout(function() {
                    successAlert.remove();
                }, 500);
            }, 5000);
        }

        // Auto-ocultar alerta de error
        const errorAlert = document.getElementById('alert-error');
        if (errorAlert) {
            setTimeout(function() {
                errorAlert.style.transition = 'opacity 0.5s ease';
                errorAlert.style.opacity = '0';
                setTimeout(function() {
                    errorAlert.remove();
                }, 500);
            }, 5000);
        }
    });
</script>
@endsection


