@extends('layouts.app')

@section('title', 'Mis Mascotas - ' . config('app.name'))

@section('content')
<div class="auth-shell">
    <div class="container">
        
        <div class="row justify-content-center mb-4">
            <div class="col-md-11">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <h1 style="color: var(--pp-coffee-dark); font-size: 2.2rem; font-weight: 700; margin-bottom: 0.5rem;">Mis Mascotas</h1>
                        <p class="text-muted mb-0" style="font-size: 1rem;">Administra toda la información de tus mascotas</p>
                    </div>
                    <a href="{{ route('mascotas.create') }}" 
                       class="btn" 
                       style="background-color: var(--pp-caramel); color: white; font-weight: 600; padding: 0.9rem 2rem; border-radius: 10px; border: none; box-shadow: 0 4px 12px rgba(212, 163, 115, 0.3);">
                        + Registrar Mascota
                    </a>
                </div>
            </div>
        </div>

        <div class="row justify-content-center">
            <div class="col-md-11">
                @if($mascotas->count() > 0)
                    <div class="row g-4">
                        @foreach($mascotas as $mascota)
                            <div class="col-md-6 col-lg-4">
                                <div class="card border-0 h-100" style="border-radius: 16px; overflow: hidden; box-shadow: 0 4px 15px rgba(0,0,0,0.08); transition: all 0.3s ease;">
                                    {{-- Foto con badge de estado --}}
                                    <div style="position: relative; height: 240px; overflow: hidden;">
                                        @if($mascota->foto_principal)
                                            <img src="{{ $mascota->foto_url }}" 
                                                 alt="{{ $mascota->nombre }}"
                                                 style="width: 100%; height: 100%; object-fit: cover;">
                                        @else
                                            <div style="width: 100%; height: 100%; background: var(--pp-honey-light); display: flex; align-items: center; justify-content: center;">
                                                <svg xmlns="http://www.w3.org/2000/svg" width="80" height="80" fill="white" opacity="0.6" viewBox="0 0 16 16">
                                                    <path d="M6.5 1A1.5 1.5 0 0 0 5 2.5V3H1.5A1.5 1.5 0 0 0 0 4.5v8A1.5 1.5 0 0 0 1.5 14h13a1.5 1.5 0 0 0 1.5-1.5v-8A1.5 1.5 0 0 0 14.5 3H11v-.5A1.5 1.5 0 0 0 9.5 1h-3zm0 1h3a.5.5 0 0 1 .5.5V3H6v-.5a.5.5 0 0 1 .5-.5z"/>
                                                    <path d="M8 7c-1.654 0-3 1.346-3 3s1.346 3 3 3 3-1.346 3-3-1.346-3-3-3z"/>
                                                </svg>
                                            </div>
                                        @endif
                                        
                                        {{-- Badge de estado --}}
                                        <div style="position: absolute; top: 12px; right: 12px;">
                                            @if($mascota->estaPerdida() && $mascota->reporteActivo())
                                                <span class="badge" style="background-color: rgba(204, 85, 68, 0.95); color: white; font-size: 0.75rem; font-weight: 700; padding: 0.5rem 1rem; border-radius: 20px; text-transform: uppercase; letter-spacing: 0.5px; backdrop-filter: blur(10px); box-shadow: 0 4px 12px rgba(204, 85, 68, 0.4);">
                                                    Perdida
                                                </span>
                                            @elseif($mascota->fueEncontrada())
                                                <span class="badge" style="background-color: rgba(145, 168, 124, 0.95); color: white; font-size: 0.75rem; font-weight: 700; padding: 0.5rem 1rem; border-radius: 20px; text-transform: uppercase; letter-spacing: 0.5px; backdrop-filter: blur(10px); box-shadow: 0 4px 12px rgba(145, 168, 124, 0.4);">
                                                    Encontrada
                                                </span>
                                            @endif
                                        </div>

                                        {{-- Badge de recompensa --}}
                                        @if($mascota->recompensa && $mascota->recompensa > 0)
                                            <div style="position: absolute; top: 12px; left: 12px;">
                                                <span class="badge d-flex align-items-center gap-1" style="background-color: rgba(227, 181, 89, 0.95); color: white; font-size: 0.8rem; font-weight: 700; padding: 0.5rem 1rem; border-radius: 20px; backdrop-filter: blur(10px); box-shadow: 0 4px 12px rgba(227, 181, 89, 0.4);">
                                                    <svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" fill="white" viewBox="0 0 16 16">
                                                        <path d="M4 10.781c.148 1.667 1.513 2.85 3.591 3.003V15h1.043v-1.216c2.27-.179 3.678-1.438 3.678-3.3 0-1.59-.947-2.51-2.956-3.028l-.722-.187V3.467c1.122.11 1.879.714 2.07 1.616h1.47c-.166-1.6-1.54-2.748-3.54-2.875V1H7.591v1.233c-1.939.23-3.27 1.472-3.27 3.156 0 1.454.966 2.483 2.661 2.917l.61.162v4.031c-1.149-.17-1.94-.8-2.131-1.718H4zm3.391-3.836c-1.043-.263-1.6-.825-1.6-1.616 0-.944.704-1.641 1.8-1.828v3.495l-.2-.05zm1.591 1.872c1.287.323 1.852.859 1.852 1.769 0 1.097-.826 1.828-2.2 1.939V8.73l.348.086z"/>
                                                    </svg>
                                                    ${{ number_format($mascota->recompensa, 0) }}
                                                </span>
                                            </div>
                                        @endif
                                    </div>

                                    {{-- Contenido de la card --}}
                                    <div class="card-body" style="padding: 1.5rem;">
                                        <h5 class="card-title mb-3" style="color: var(--pp-coffee-dark); font-weight: 700; font-size: 1.4rem;">
                                            {{ $mascota->nombre }}
                                        </h5>

                                        {{-- Info en contenedores --}}
                                        <div class="d-flex flex-column gap-2 mb-3">
                            <div class="p-3 rounded" style="background-color: #f8f6f3; border-left: 4px solid var(--pp-caramel);">
                                <div style="font-size: 0.7rem; color: var(--pp-coffee-mid); text-transform: uppercase; letter-spacing: 0.5px; font-weight: 600; margin-bottom: 4px;">Tipo y Raza</div>
                                <div style="color: var(--pp-coffee-dark); font-weight: 600; font-size: 0.95rem;">
                                    {{ $mascota->especie ? ucfirst($mascota->especie->value) : 'No especificado' }}@if($mascota->raza) - {{ $mascota->raza }}@endif
                                </div>
                            </div>

                            <div class="p-3 rounded" style="background-color: #f8f6f3; border-left: 4px solid var(--pp-honey);">
                                <div style="font-size: 0.7rem; color: var(--pp-coffee-mid); text-transform: uppercase; letter-spacing: 0.5px; font-weight: 600; margin-bottom: 4px;">Edad y Sexo</div>
                                <div style="color: var(--pp-coffee-dark); font-weight: 600; font-size: 0.95rem;">
                                    {{ $mascota->edad ? ucfirst($mascota->edad->value) : 'No especificada' }} - {{ $mascota->sexo ? ucfirst($mascota->sexo->value) : 'N/E' }}
                                </div>
                            </div>

                            <div class="p-3 rounded" style="background-color: #f8f6f3; border-left: 4px solid var(--pp-sage);">
                                <div style="font-size: 0.7rem; color: var(--pp-coffee-mid); text-transform: uppercase; letter-spacing: 0.5px; font-weight: 600; margin-bottom: 4px;">Tamaño y Color</div>
                                <div style="color: var(--pp-coffee-dark); font-weight: 600; font-size: 0.95rem;">
                                    {{ $mascota->tamaño ? ucfirst(str_replace('pequeno', 'pequeño', $mascota->tamaño->value)) : 'N/E' }} - {{ ucfirst($mascota->color_primario) }}
                                </div>
                            </div>

                            {{-- Mini Mapa de Ubicación --}}
                            @if($mascota->latitud && $mascota->longitud)
                                <div class="rounded overflow-hidden" style="border: 3px solid var(--pp-terracotta); box-shadow: 0 4px 12px rgba(204, 85, 68, 0.2);">
                                    <img 
                                        src="https://maps.googleapis.com/maps/api/staticmap?center={{ $mascota->latitud }},{{ $mascota->longitud }}&zoom=15&size=300x180&markers=color:red%7Clabel:P%7C{{ $mascota->latitud }},{{ $mascota->longitud }}&key=YOUR_GOOGLE_MAPS_API_KEY"
                                        alt="Ubicación donde se perdió {{ $mascota->nombre }}"
                                        style="width: 100%; height: 180px; object-fit: cover; display: block;">
                                    <div class="p-2 text-center" style="background-color: var(--pp-terracotta); color: white; font-size: 0.75rem; font-weight: 600;">
                                        Última Ubicación Conocida
                                    </div>
                                </div>
                            @endif
                        </div>

                        {{-- Botones de acción --}}
                        <a href="{{ route('mascotas.show', $mascota) }}" 
                           class="btn btn-sm w-100"
                           style="background-color: var(--pp-coffee-base); color: white; font-weight: 600; border: none; padding: 0.7rem; border-radius: 8px; font-size: 0.85rem;">
                            Ver Detalles
                        </a>

                        {{-- Botón para reportar como perdida o recuperada --}}
                        @if($mascota->estaRegistrada())
                            <a href="{{ route('mascotas.reportar-perdida', $mascota) }}" 
                               class="btn btn-sm w-100 mt-2"
                               style="background-color: var(--pp-terracotta); color: white; font-weight: 600; border: none; padding: 0.7rem; border-radius: 8px; font-size: 0.85rem;">
                                <i class="bi bi-exclamation-triangle-fill me-1"></i>Reportar como Perdida
                            </a>
                        @else
                            <form action="{{ route('mascotas.marcar-recuperada', $mascota) }}" method="POST" class="mt-2">
                                @csrf
                                <button type="submit" 
                                        class="btn btn-sm w-100"
                                        style="background-color: var(--pp-sage); color: white; font-weight: 600; border: none; padding: 0.7rem; border-radius: 8px; font-size: 0.85rem;">
                                    <i class="bi bi-check-circle-fill me-1"></i>Reportar como Recuperada
                                </button>
                            </form>
                        @endif
                                    </div>
                                </div>
                            </div>
                        @endforeach
                    </div>
                @else
                    {{-- Empty state --}}
                    <div class="text-center py-5">
                        <div class="mb-4">
                            <svg xmlns="http://www.w3.org/2000/svg" width="120" height="120" fill="var(--pp-clay)" opacity="0.3" viewBox="0 0 16 16">
                                <path d="M6.5 1A1.5 1.5 0 0 0 5 2.5V3H1.5A1.5 1.5 0 0 0 0 4.5v8A1.5 1.5 0 0 0 1.5 14h13a1.5 1.5 0 0 0 1.5-1.5v-8A1.5 1.5 0 0 0 14.5 3H11v-.5A1.5 1.5 0 0 0 9.5 1h-3zm0 1h3a.5.5 0 0 1 .5.5V3H6v-.5a.5.5 0 0 1 .5-.5z"/>
                                <path d="M8 7c-1.654 0-3 1.346-3 3s1.346 3 3 3 3-1.346 3-3-1.346-3-3-3z"/>
                            </svg>
                        </div>
                        <h3 style="color: var(--pp-coffee-mid); font-weight: 600; margin-bottom: 1rem;">No tienes mascotas registradas</h3>
                        <p style="color: var(--pp-coffee-mid); margin-bottom: 2rem;">Comienza registrando tu primera mascota para poder llevar un control completo</p>
                        <a href="{{ route('mascotas.create') }}" 
                           class="btn"
                           style="background-color: var(--pp-caramel); color: white; font-weight: 600; padding: 1rem 2.5rem; border-radius: 10px; border: none; box-shadow: 0 4px 12px rgba(212, 163, 115, 0.3);">
                            Registrar mi Primera Mascota
                        </a>
                    </div>
                @endif
            </div>
        </div>
    </div>
</div>

<style>
.card:hover {
    transform: translateY(-4px);
    box-shadow: 0 8px 25px rgba(0,0,0,0.12) !important;
}
</style>
@endsection
