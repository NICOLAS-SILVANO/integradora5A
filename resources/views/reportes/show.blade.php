@extends('layouts.app')

@section('title', $reporte->mascota->nombre . ' - Reporte de Pérdida - ' . config('app.name'))

@push('styles')
<style>
    #map-detalle {
        height: 250px;
        width: 100%;
        border-radius: 12px;
    }
</style>
@endpush

@section('content')
<div class="auth-shell">
    <div class="container">

        <div class="row justify-content-center">
            <div class="col-md-10">

                {{-- Volver atrás --}}
                <div class="mb-3">
                    <a href="{{ route('reportes.index') }}"
                       class="btn btn-sm"
                       style="background-color: var(--pp-clay); color: white; font-weight: 600; padding: 0.5rem 1.5rem; border-radius: 10px; border: none;">
                        ← Volver a Reportes
                    </a>
                </div>

                {{-- Alert importante --}}
                <div class="perfil-alert perfil-alert--danger mb-4">
                    <strong>MASCOTA PERDIDA</strong><br>
                    Si tienes información sobre {{ $reporte->mascota->nombre }}, contacta inmediatamente al número de emergencia.
                </div>

                {{-- Card principal --}}
                <div class="card border-0 mb-4" style="border-radius: 16px; overflow: hidden; box-shadow: 0 6px 25px rgba(0,0,0,0.1);">

                    {{-- Carrusel de fotos --}}
                    @php
                        $fotos = $reporte->fotos;
                        $idCarrusel = 'carrusel-detalle-' . $reporte->id;
                    @endphp

                    <div id="{{ $idCarrusel }}" class="carousel slide" data-bs-ride="carousel">
                        <div class="carousel-inner">
                            {{-- Foto principal --}}
                            <div class="carousel-item active">
                                @if($reporte->mascota->foto_principal)
                                    <img src="{{ $reporte->mascota->foto_url }}"
                                         alt="{{ $reporte->mascota->nombre }}"
                                         style="width: 100%; height: 500px; object-fit: cover;">
                                @else
                                    <div style="width: 100%; height: 500px; background: var(--pp-honey-light); display: flex; align-items: center; justify-content: center;">
                                        <svg xmlns="http://www.w3.org/2000/svg" width="100" height="100" fill="white" opacity="0.6" viewBox="0 0 16 16">
                                            <path d="M6.5 1A1.5 1.5 0 0 0 5 2.5V3H1.5A1.5 1.5 0 0 0 0 4.5v8A1.5 1.5 0 0 0 1.5 14h13a1.5 1.5 0 0 0 1.5-1.5v-8A1.5 1.5 0 0 0 14.5 3H11v-.5A1.5 1.5 0 0 0 9.5 1h-3zm0 1h3a.5.5 0 0 1 .5.5V3H6v-.5a.5.5 0 0 1 .5-.5z"/>
                                            <path d="M8 7c-1.654 0-3 1.346-3 3s1.346 3 3 3 3-1.346 3-3-1.346-3-3-3z"/>
                                        </svg>
                                    </div>
                                @endif
                            </div>

                            {{-- Fotos adicionales --}}
                            @foreach($fotos as $foto)
                                <div class="carousel-item">
                                    <img src="{{ asset('storage/' . $foto->ruta_foto) }}"
                                         alt="{{ $foto->descripcion_foto ?? 'Foto de ' . $reporte->mascota->nombre }}"
                                         style="width: 100%; height: 500px; object-fit: cover;">
                                </div>
                            @endforeach
                        </div>

                        {{-- Controles --}}
                        @if($fotos->count() > 0)
                            <button class="carousel-control-prev" type="button" data-bs-target="#{{ $idCarrusel }}" data-bs-slide="prev">
                                <span class="carousel-control-prev-icon" aria-hidden="true"></span>
                                <span class="visually-hidden">Anterior</span>
                            </button>
                            <button class="carousel-control-next" type="button" data-bs-target="#{{ $idCarrusel }}" data-bs-slide="next">
                                <span class="carousel-control-next-icon" aria-hidden="true"></span>
                                <span class="visually-hidden">Siguiente</span>
                            </button>

                            <div class="carousel-indicators">
                                <button type="button" data-bs-target="#{{ $idCarrusel }}" data-bs-slide-to="0" class="active"></button>
                                @foreach($fotos as $index => $foto)
                                    <button type="button" data-bs-target="#{{ $idCarrusel }}" data-bs-slide-to="{{ $index + 1 }}"></button>
                                @endforeach
                            </div>
                        @endif
                    </div>

                    <div class="card-body p-4">
                        <div class="row">
                            <div class="col-lg-8">
                                {{-- Nombre y estado --}}
                                <div class="d-flex align-items-center gap-3 mb-3">
                                    <h1 style="color: var(--pp-coffee-dark); font-weight: 700; font-size: 2.5rem; margin: 0;">
                                        {{ $reporte->mascota->nombre }}
                                    </h1>
                                    <span class="badge" style="background-color: var(--pp-terracotta); color: white; font-size: 1rem; padding: 0.6rem 1.2rem; border-radius: 20px;">
                                        PERDIDA
                                    </span>
                                    @if($reporte->ofrece_recompensa)
                                        <span class="badge" style="background-color: var(--pp-honey); color: white; font-size: 1rem; padding: 0.6rem 1.2rem; border-radius: 20px;">
                                            ${{ number_format($reporte->monto_recompensa, 0) }}
                                        </span>
                                    @endif
                                </div>

                                {{-- Fecha y ubicación --}}
                                <p class="text-muted mb-4" style="font-size: 1.1rem;">
                                    {{ $reporte->ciudad }}, {{ $reporte->estado }} •
                                    Perdida el {{ $reporte->fecha_perdida->format('d/m/Y') }}
                                    ({{ $reporte->fecha_perdida->diffForHumans() }})
                                </p>

                                {{-- Descripción del momento --}}
                                <div class="mb-4">
                                    <h4 style="color: var(--pp-coffee-dark); font-weight: 700; margin-bottom: 1rem;">
                                        ¿Cómo se perdió?
                                    </h4>
                                    <p style="color: var(--pp-coffee-mid); line-height: 1.8; font-size: 1rem;">
                                        {{ $reporte->descripcion_momento }}
                                    </p>
                                </div>

                                {{-- Ubicación específica --}}
                                <div class="mb-4">
                                    <h4 style="color: var(--pp-coffee-dark); font-weight: 700; margin-bottom: 1rem;">
                                        Última ubicación conocida
                                    </h4>
                                    <p style="color: var(--pp-coffee-mid); font-size: 1rem;">
                                        {{ $reporte->ultima_ubicacion_vista }}
                                    </p>
                                </div>

                                {{-- Datos de la mascota --}}
                                <div class="mb-4">
                                    <h4 style="color: var(--pp-coffee-dark); font-weight: 700; margin-bottom: 1.2rem; padding-bottom: 0.5rem; border-bottom: 2px solid #e8e6e3;">
                                        Datos de la Mascota
                                    </h4>
                                    <div class="row g-3">
                                        <div class="col-md-6">
                                            <div class="p-3 rounded" style="background-color: var(--pp-sand); border-left: 4px solid var(--pp-caramel);">
                                                <small style="color: #8b7355; font-weight: 600; text-transform: uppercase; display: block; margin-bottom: 0.4rem;">Tipo y Raza</small>
                                                <div style="color: var(--pp-coffee-dark); font-weight: 600; font-size: 1.1rem;">
                                                    {{ $reporte->mascota->especie ? ucfirst($reporte->mascota->especie->value) : 'No especificado' }}
                                                    @if($reporte->mascota->raza) - {{ $reporte->mascota->raza }}@endif
                                                </div>
                                            </div>
                                        </div>
                                        <div class="col-md-6">
                                            <div class="p-3 rounded" style="background-color: var(--pp-sand); border-left: 4px solid var(--pp-honey);">
                                                <small style="color: #8b7355; font-weight: 600; text-transform: uppercase; display: block; margin-bottom: 0.4rem;">Sexo y Edad</small>
                                                <div style="color: var(--pp-coffee-dark); font-weight: 600; font-size: 1.1rem;">
                                                    {{ $reporte->mascota->sexo ? ucfirst($reporte->mascota->sexo->value) : 'N/E' }} - {{ $reporte->mascota->edad ? ucfirst($reporte->mascota->edad->value) : 'N/E' }}
                                                </div>
                                            </div>
                                        </div>
                                        <div class="col-md-6">
                                            <div class="p-3 rounded" style="background-color: var(--pp-sand); border-left: 4px solid var(--pp-sage);">
                                                <small style="color: #8b7355; font-weight: 600; text-transform: uppercase; display: block; margin-bottom: 0.4rem;">Tamaño</small>
                                                <div style="color: var(--pp-coffee-dark); font-weight: 600; font-size: 1.1rem;">
                                                    {{ $reporte->mascota->tamaño ? ucfirst(str_replace('pequeno', 'pequeño', $reporte->mascota->tamaño->value)) : 'N/E' }}
                                                </div>
                                            </div>
                                        </div>
                                        <div class="col-md-6">
                                            <div class="p-3 rounded" style="background-color: var(--pp-sand); border-left: 4px solid var(--pp-clay);">
                                                <small style="color: #8b7355; font-weight: 600; text-transform: uppercase; display: block; margin-bottom: 0.4rem;">Color</small>
                                                <div style="color: var(--pp-coffee-dark); font-weight: 600; font-size: 1.1rem;">
                                                    {{ ucfirst($reporte->mascota->color_primario) }}
                                                    @if($reporte->mascota->color_secundario) / {{ ucfirst($reporte->mascota->color_secundario) }}@endif
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            {{-- Sidebar --}}
                            <div class="col-lg-4">
                                {{-- Contacto de emergencia --}}
                                <div class="card border-0 mb-3" style="background-color: var(--pp-terracotta); color: white; border-radius: 12px;">
                                    <div class="card-body p-4">
                                        <h5 style="font-weight: 700; margin-bottom: 1rem; color: white;">
                                            Contacto de Emergencia
                                        </h5>
                                        <div class="mb-3">
                                            <small style="opacity: 0.9;">TELÉFONO</small>
                                            <div style="font-size: 1.3rem; font-weight: 700;">
                                                {{ $reporte->telefono_contacto_emergencia }}
                                            </div>
                                        </div>
                                        <div>
                                            <small style="opacity: 0.9;">EMAIL</small>
                                            <div style="font-size: 0.95rem; font-weight: 600; word-break: break-all;">
                                                {{ $reporte->email_contacto_emergencia }}
                                            </div>
                                        </div>
                                    </div>
                                </div>

                                @if($reporte->ofrece_recompensa && $reporte->monto_recompensa > 0)
                                    <div class="card border-0 mb-3" style="background-color: var(--pp-honey); color: white; border-radius: 12px;">
                                        <div class="card-body p-4">
                                            <h5 style="font-weight: 700; margin-bottom: 0.5rem; color: white;">
                                                Recompensa Ofrecida
                                            </h5>
                                            <div style="font-size: 2rem; font-weight: 700; margin-bottom: 0.5rem;">
                                                ${{ number_format($reporte->monto_recompensa, 0) }}
                                            </div>
                                            @if($reporte->metodo_pago_recompensa)
                                                <small style="opacity: 0.9;">{{ $reporte->metodo_pago_recompensa }}</small>
                                            @endif
                                        </div>
                                    </div>
                                @endif

                                {{-- Mapa con Google Maps JavaScript API (más confiable que Static) --}}
                                @if($reporte->latitud && $reporte->longitud)
                                    <div class="card border-0" style="border-radius: 12px; overflow: hidden;">
                                        <div id="map-detalle"></div>
                                        <div class="p-3 text-center" style="background-color: var(--pp-coffee-dark); color: white; font-weight: 600;">
                                            <a href="https://www.google.com/maps?q={{ $reporte->latitud }},{{ $reporte->longitud }}"
                                               target="_blank"
                                               style="color: white; text-decoration: none;">
                                                Abrir en Google Maps
                                            </a>
                                        </div>
                                    </div>
                                @endif
                            </div>
                        </div>
                    </div>
                </div>

            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
@if($reporte->latitud && $reporte->longitud)
{{-- Cargar Google Maps JavaScript API --}}
<script src="https://maps.googleapis.com/maps/api/js?AIzaSyA9ap8c-WQ2lG9hTZYgr0X8IYR3ug4oqx0={{ config('services.google_maps.api_key') }}&callback=initMapDetalle" async defer></script>

<script>
function initMapDetalle() {
    const ubicacion = {
        lat: {{ $reporte->latitud }},
        lng: {{ $reporte->longitud }}
    };

    const map = new google.maps.Map(document.getElementById('map-detalle'), {
        zoom: 15,
        center: ubicacion,
        mapTypeId: 'roadmap',
        mapTypeControl: false,
        streetViewControl: false,
        fullscreenControl: true
    });

    const marker = new google.maps.Marker({
        position: ubicacion,
        map: map,
        title: '{{ $reporte->mascota->nombre }}',
        animation: google.maps.Animation.DROP,
        icon: {
            url: 'http://maps.google.com/mapfiles/ms/icons/red-dot.png'
        }
    });

    const infowindow = new google.maps.InfoWindow({
        content: `
            <div style="padding: 8px; max-width: 200px;">
                <strong style="color: #8B5A2B;">{{ $reporte->mascota->nombre }}</strong><br>
                <span style="color: #666; font-size: 12px;">{{ $reporte->ultima_ubicacion_vista }}</span><br>
                <span style="color: #C55; font-weight: 600; font-size: 11px;">PERDIDA</span>
            </div>
        `
    });

    marker.addListener('click', function() {
        infowindow.open(map, marker);
    });
}

// Fallback si la API no carga
window.initMapDetalle = initMapDetalle;
</script>
@endif
@endpush