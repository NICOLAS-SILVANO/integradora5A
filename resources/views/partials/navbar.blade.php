{{-- 
=================================================================
NAVBAR REUTILIZABLE
=================================================================
Este componente se utiliza en todas las vistas de la aplicación
Implementa navegación responsive con Bootstrap y estados activos
--}}

@php
    // Definición de items del menú de navegación
    // NOTA: Cambiar los '#' por route('nombre.ruta') cuando las rutas estén definidas en routes/web.php
    $navItems = [
        [
            'label' => 'Mascotas',
            'url' => '#', // Ruta principal del menú
            'routes' => ['mascotas', 'mascotas/*'], // Rutas para detectar estado activo
            'items' => [
                ['label' => 'Tus Mascotas', 'url' => route('mascotas.index')],
                ['label' => 'Mis avistamientos', 'url' => '#'],
            ],
        ],
        [
            'label' => 'Comunidad',
            'url' => '#',
            'routes' => ['comunidad', 'comunidad/*'],
            'items' => [
                ['label' => 'Voluntarios', 'url' => '#'],
                ['label' => 'Historias felices', 'url' => '#'],
            ],
        ],
        [
            'label' => 'Servicios',
            'url' => '#',
            'routes' => ['servicios', 'servicios/*', 'perfil-comercial/*'],
            'items' => [
                ['label' => 'Actualizar a perfil comercial', 'url' => route('perfil-comercial.actualizar')],
                ['label' => 'Consultas veterinarias', 'url' => '#'],
                ['label' => 'Alianzas', 'url' => '#'],
                ['label' => 'Donaciones', 'url' => '#'],
            ],
        ],
        [
            'label' => 'Contacto',
            'url' => '#',
            'routes' => ['contacto', 'soporte', 'ayuda'],
            'items' => [
                ['label' => 'Soporte', 'url' => '#'],
                ['label' => 'Prensa', 'url' => '#'],
                ['label' => 'Preguntas frecuentes', 'url' => '#'],
            ],
        ],
    ];

    // Función helper para determinar si una ruta está activa
    $isActive = function($routes) {
        if (!$routes) return false;
        $routes = is_array($routes) ? $routes : [$routes];
        foreach ($routes as $route) {
            if (request()->is($route)) {
                return true;
            }
        }
        return false;
    };
@endphp

{{-- Barra de navegación principal --}}
<nav class="navbar navbar-expand-lg site-navbar" role="navigation" aria-label="Navegación principal">
    <div class="container">
        
        {{-- Logo y nombre de la marca --}}
        <a class="navbar-brand site-navbar__brand" href="{{ url('/') }}" aria-label="Ir a inicio">
            <img 
                class="brand-logo" 
                src="{{ asset('images/brand/patitas-logo.jpg') }}" 
                alt="Logotipo PatitasPerdidas"
                width="40"
                height="40"
            >
            <span class="brand-text">{{ config('app.name', 'PatitasPerdidas') }}</span>
        </a>

        {{-- Botón hamburguesa para móviles --}}
        <button 
            class="navbar-toggler site-navbar__toggler" 
            type="button" 
            data-bs-toggle="collapse" 
            data-bs-target="#navbarMainContent" 
            aria-controls="navbarMainContent" 
            aria-expanded="false" 
            aria-label="Abrir menú de navegación"
        >
            <span class="navbar-toggler-icon"></span>
        </button>

        {{-- Contenido colapsable del navbar --}}
        <div class="collapse navbar-collapse" id="navbarMainContent">
            
            {{-- Wrapper para menú y autenticación alineados a la derecha --}}
            <div class="d-flex ms-auto align-items-center" style="gap: 0.5rem;">
                {{-- Menú principal de navegación --}}
                <ul class="navbar-nav site-navbar__menu">
                @foreach ($navItems as $navItem)
                    <li class="nav-item dropdown site-navbar__item">
                        {{-- Botón principal del menú con dropdown --}}
                        <a 
                            class="nav-link dropdown-toggle site-navbar__link {{ $isActive($navItem['routes'] ?? []) ? 'active' : '' }}" 
                            href="{{ $navItem['url'] }}" 
                            id="dropdown{{ $loop->index }}" 
                            role="button" 
                            aria-expanded="false"
                            aria-haspopup="true"
                        >
                            {{ $navItem['label'] }}
                        </a>
                        
                        {{-- Menú desplegable con subitems --}}
                        <ul class="dropdown-menu site-navbar__dropdown" aria-labelledby="dropdown{{ $loop->index }}">
                            @foreach ($navItem['items'] as $subItem)
                                <li>
                                    <a 
                                        class="dropdown-item site-navbar__dropdown-item {{ $isActive($subItem['url']) ? 'active' : '' }}" 
                                        href="{{ $subItem['url'] }}"
                                    >
                                        {{ $subItem['label'] }}
                                    </a>
                                </li>
                            @endforeach
                        </ul>
                    </li>
                @endforeach
            </ul>

            {{-- Sección de autenticación (derecha) --}}
            <ul class="navbar-nav ms-auto site-navbar__auth">
                @guest
                    {{-- Botones para usuarios no autenticados --}}
                    <li class="nav-item">
                        <a 
                            class="btn site-navbar__btn {{ request()->is('login') || request()->is('iniciar-sesion') ? 'active' : '' }}" 
                            href="{{ route('login') }}"
                            role="button"
                        >
                            Iniciar sesión
                        </a>
                    </li>
                    <li class="nav-item">
                        <a 
                            class="btn site-navbar__btn {{ request()->is('register') || request()->is('crear-cuenta') || request()->is('registro') ? 'active' : '' }}" 
                            href="{{ route('register') }}"
                            role="button"
                        >
                            Crear cuenta
                        </a>
                    </li>
                @else
                    {{-- Dropdown de perfil para usuarios autenticados --}}
                    <li class="nav-item dropdown site-navbar__profile">
                        <a 
                            class="nav-link dropdown-toggle site-navbar__profile-toggle" 
                            href="#" 
                            id="navbarProfileDropdown" 
                            role="button" 
                            aria-expanded="false"
                            aria-label="Menú de perfil"
                        >
                            {{-- Avatar pequeño --}}
                            <span class="site-navbar__profile-icon">
                                @if(Auth::user()->foto_perfil)
                                    <img src="{{ asset('storage/' . Auth::user()->foto_perfil) }}" 
                                         alt="Foto de perfil" 
                                         class="rounded-circle"
                                         style="width: 32px; height: 32px; object-fit: cover;">
                                @elseif(Auth::user()->avatar_url)
                                    <img src="{{ Auth::user()->avatar_url }}" 
                                         alt="Avatar" 
                                         class="rounded-circle"
                                         style="width: 32px; height: 32px; object-fit: cover;">
                                @else
                                    <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" fill="currentColor" viewBox="0 0 16 16" aria-hidden="true">
                                        <path d="M8 8a3 3 0 1 0 0-6 3 3 0 0 0 0 6zm2-3a2 2 0 1 1-4 0 2 2 0 0 1 4 0zm4 8c0 1-1 1-1 1H3s-1 0-1-1 1-4 6-4 6 3 6 4zm-1-.004c-.001-.246-.154-.986-.832-1.664C11.516 10.68 10.289 10 8 10c-2.29 0-3.516.68-4.168 1.332-.678.678-.83 1.418-.832 1.664h10z"/>
                                    </svg>
                                @endif
                            </span>
                            {{-- Nombre del usuario --}}
                            <span class="site-navbar__profile-name">
                                {{ Auth::user()->nombres ?? Auth::user()->name }}
                            </span>
                        </a>

                        {{-- Menú desplegable de perfil --}}
                        <ul class="dropdown-menu dropdown-menu-end site-navbar__profile-menu" aria-labelledby="navbarProfileDropdown">
                            {{-- Ver perfil --}}
                            <li>
                                <a class="dropdown-item site-navbar__profile-item" href="{{ route('perfil.ver') }}">
                                    <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" viewBox="0 0 16 16" aria-hidden="true">
                                        <path d="M8 8a3 3 0 1 0 0-6 3 3 0 0 0 0 6z"/>
                                        <path d="M8.256 14a4.474 4.474 0 0 1-.229-1.004H3c.001-.246.154-.986.832-1.664C4.484 10.68 5.711 10 8 10c.26 0 .507.009.74.025.226-.341.496-.65.804-.918C9.077 9.038 8.564 9 8 9c-5 0-6 3-6 4s1 1 1 1h5.256z"/>
                                        <path d="M12.5 16a3.5 3.5 0 1 0 0-7 3.5 3.5 0 0 0 0 7zm.5-5v1h1a.5.5 0 0 1 0 1h-1v1a.5.5 0 0 1-1 0v-1h-1a.5.5 0 0 1 0-1h1v-1a.5.5 0 0 1 1 0z"/>
                                    </svg>
                                    Ver mi perfil
                                </a>
                            </li>
                            
                            {{-- Editar perfil --}}
                            <li>
                                <a class="dropdown-item site-navbar__profile-item" href="{{ route('perfil.editar') }}">
                                    <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" viewBox="0 0 16 16" aria-hidden="true">
                                        <path d="M12.854.146a.5.5 0 0 0-.707 0L10.5 1.793 14.207 5.5l1.647-1.646a.5.5 0 0 0 0-.708l-3-3zm.646 6.061L9.793 2.5 3.293 9H3.5a.5.5 0 0 1 .5.5v.5h.5a.5.5 0 0 1 .5.5v.5h.5a.5.5 0 0 1 .5.5v.5h.5a.5.5 0 0 1 .5.5v.207l6.5-6.5zm-7.468 7.468A.5.5 0 0 1 6 13.5V13h-.5a.5.5 0 0 1-.5-.5V12h-.5a.5.5 0 0 1-.5-.5V11h-.5a.5.5 0 0 1-.5-.5V10h-.5a.499.499 0 0 1-.175-.032l-.179.178a.5.5 0 0 0-.11.168l-2 5a.5.5 0 0 0 .65.65l5-2a.5.5 0 0 0 .168-.11l.178-.178z"/>
                                    </svg>
                                    Editar perfil
                                </a>
                            </li>


                        </ul>
                    </li>

                    {{-- Botón de Cerrar Sesión FUERA del dropdown --}}
                    <li class="nav-item">
                        <button 
                            type="button"
                            class="btn site-navbar__btn"
                            data-bs-toggle="modal"
                            data-bs-target="#logoutModal"
                        >
                            Cerrar Sesión
                        </button>
                    </li>
                @endguest
            </ul>
            </div>{{-- Fin wrapper derecha --}}
        </div>
    </div>
</nav>

{{-- Modal de confirmación para cerrar sesión --}}
@auth
<div class="modal fade" id="logoutModal" tabindex="-1" aria-labelledby="logoutModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="logoutModalLabel">
                    <i class="bi bi-box-arrow-right me-2"></i>Cerrar Sesión
                </h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Cerrar"></button>
            </div>
            <div class="modal-body">
                <div class="text-center mb-3">
                    <svg xmlns="http://www.w3.org/2000/svg" width="64" height="64" fill="currentColor" class="text-warning" viewBox="0 0 16 16">
                        <path d="M8 15A7 7 0 1 1 8 1a7 7 0 0 1 0 14zm0 1A8 8 0 1 0 8 0a8 8 0 0 0 0 16z"/>
                        <path d="M7.002 11a1 1 0 1 1 2 0 1 1 0 0 1-2 0zM7.1 4.995a.905.905 0 1 1 1.8 0l-.35 3.507a.552.552 0 0 1-1.1 0L7.1 4.995z"/>
                    </svg>
                </div>
                <h6 class="text-center mb-3">¿Estás seguro de que deseas cerrar sesión?</h6>
                <p class="text-muted text-center mb-0">Deberás ingresar tus credenciales nuevamente para acceder a tu cuenta.</p>
            </div>
            <div class="modal-footer justify-content-center">
                <button type="button" class="btn btn-secondary px-4" data-bs-dismiss="modal">Cancelar</button>
                <form action="{{ route('logout') }}" method="POST" class="d-inline">
                    @csrf
                    <button type="submit" class="btn btn-danger px-4">
                        <i class="bi bi-box-arrow-right me-2"></i>Sí, Cerrar Sesión
                    </button>
                </form>
            </div>
        </div>
    </div>
</div>

{{-- Script para limpiar estado del botón de cerrar sesión al cerrar el modal --}}
<script>
    document.addEventListener('DOMContentLoaded', function() {
        const logoutModal = document.getElementById('logoutModal');
        const logoutButton = document.querySelector('[data-bs-target="#logoutModal"]');
        
        if (logoutModal && logoutButton) {
            // Cuando se cierra el modal, remover cualquier clase activa/focus del botón
            logoutModal.addEventListener('hidden.bs.modal', function () {
                logoutButton.blur(); // Quitar el focus
                logoutButton.classList.remove('active', 'show', 'focus'); // Remover clases de Bootstrap
            });
        }
    });
</script>
@endauth

