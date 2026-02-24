{{--
    Componente Card de Reporte de Mascota Perdida
    Layout horizontal rectangular grande con carrusel de imágenes y mapa
--}}
@props(['reporte'])

@php
    $mascota = $reporte->mascota;
    $fotos = $reporte->fotos;
    $idCarrusel = 'carrusel-' . $reporte->id;
    $tieneUbicacion = $reporte->latitud && $reporte->longitud;
    $mapId = 'map-detalle-' . $reporte->id;
@endphp

@push('styles')
<style>
    #{{ $mapId }} {
        width: 100%;
        height: 100%;
    }
    .carousel-item {
        transition: transform 0.6s ease;
    }
    .carousel-indicators {
        z-index: 15;
    }
    .carousel-control-prev,
    .carousel-control-next {
        z-index: 15;
        opacity: 0.8;
    }
    .carousel-control-prev:hover,
    .carousel-control-next:hover {
        opacity: 1;
    }
</style>
@endpush

<div class="card border-0 mb-4" style="max-width: 1200px; margin-left: auto; margin-right: auto; border-radius: 20px; overflow: hidden; box-shadow: 0 8px 30px rgba(204, 85, 68, 0.15); background-color: white;">
    <div class="row g-0">
        {{-- Columna de imágenes con carrusel --}}
        <div class="col-md-5" style="position: relative; min-height: 450px;">
            @if(($mascota && $mascota->foto_principal) || $fotos->count() > 0 || $tieneUbicacion)
                {{-- Carrusel con todas las fotos y mapa --}}
                <div id="{{ $idCarrusel }}" class="carousel slide h-100" data-bs-ride="carousel">
                    <div class="carousel-inner h-100">
                        {{-- Foto principal de la mascota --}}
                        <div class="carousel-item active h-100">
                            @if($mascota && $mascota->foto_principal)
                                <img src="{{ $mascota->foto_url }}"
                                     alt="{{ $mascota->nombre }}"
                                     style="width: 100%; height: 100%; object-fit: cover;">
                            @else
                                <div style="width: 100%; height: 100%; background: linear-gradient(135deg, var(--pp-sand) 0%, var(--pp-honey) 100%); display: flex; align-items: center; justify-content: center;">
                                    <svg xmlns="http://www.w3.org/2000/svg" width="80" height="80" fill="white" opacity="0.5" viewBox="0 0 16 16">
                                        <path d="M6.5 1A1.5 1.5 0 0 0 5 2.5V3H1.5A1.5 1.5 0 0 0 0 4.5v8A1.5 1.5 0 0 0 1.5 14h13a1.5 1.5 0 0 0 1.5-1.5v-8A1.5 1.5 0 0 0 14.5 3H11v-.5A1.5 1.5 0 0 0 9.5 1h-3zm0 1h3a.5.5 0 0 1 .5.5V3H6v-.5a.5.5 0 0 1 .5-.5z"/>
                                        <path d="M8 7c-1.654 0-3 1.346-3 3s1.346 3 3 3 3-1.346 3-3-1.346-3-3-3z"/>
                                    </svg>
                                </div>
                            @endif
                        </div>

                        {{-- Fotos adicionales del reporte --}}
                        @foreach($fotos as $foto)
                            <div class="carousel-item h-100">
                                <img src="{{ asset('storage/' . $foto->ruta_foto) }}"
                                     alt="Foto adicional de {{ $mascota->nombre ?? 'mascota' }}"
                                     style="width: 100%; height: 100%; object-fit: cover;">
                            </div>
                        @endforeach

                        {{-- MAPA DE UBICACIÓN CON GOOGLE MAPS INTERACTIVO --}}
                        @if($tieneUbicacion)
                            <div class="carousel-item h-100">
                                <div style="width: 100%; height: 100%; position: relative;">
                                    <div id="{{ $mapId }}" style="width: 100%; height: 100%;"></div>
                                    <div style="position: absolute; bottom: 0; left: 0; right: 0; background: linear-gradient(to top, rgba(0,0,0,0.8) 0%, transparent 100%); padding: 1.5rem; color: white; z-index: 10;">
                                        <strong style="font-size: 0.9rem; display: block;">📍 {{ $reporte->ultima_ubicacion_vista }}</strong>
                                        <small style="font-size: 0.75rem; opacity: 0.9;">{{ $reporte->ciudad }}, {{ $reporte->estado }}</small>
                                    </div>
                                </div>
                            </div>
                        @endif
                    </div>

                    {{-- Controles del carrusel --}}
                    @php
                        $totalItems = 1; // Foto principal
                        $totalItems += $fotos->count();
                        if($tieneUbicacion) $totalItems += 1;
                    @endphp

                    @if($totalItems > 1)
                        <button class="carousel-control-prev" type="button" data-bs-target="#{{ $idCarrusel }}" data-bs-slide="prev" style="width: 10%; background: linear-gradient(to right, rgba(0,0,0,0.3) 0%, transparent 100%);">
                            <span class="carousel-control-prev-icon" aria-hidden="true" style="filter: drop-shadow(0 2px 8px rgba(0,0,0,0.6)); background-color: rgba(0,0,0,0.5); border-radius: 50%; padding: 15px;"></span>
                            <span class="visually-hidden">Anterior</span>
                        </button>
                        <button class="carousel-control-next" type="button" data-bs-target="#{{ $idCarrusel }}" data-bs-slide="next" style="width: 10%; background: linear-gradient(to left, rgba(0,0,0,0.3) 0%, transparent 100%);">
                            <span class="carousel-control-next-icon" aria-hidden="true" style="filter: drop-shadow(0 2px 8px rgba(0,0,0,0.6)); background-color: rgba(0,0,0,0.5); border-radius: 50%; padding: 15px;"></span>
                            <span class="visually-hidden">Siguiente</span>
                        </button>

                        {{-- Indicadores dinámicos --}}
                        <div class="carousel-indicators">
                            @for($i = 0; $i < $totalItems; $i++)
                                <button type="button"
                                        data-bs-target="#{{ $idCarrusel }}"
                                        data-bs-slide-to="{{ $i }}"
                                        class="{{ $i == 0 ? 'active' : '' }}"
                                        {{ $i == 0 ? 'aria-current="true"' : '' }}
                                        aria-label="Slide {{ $i + 1 }}">
                                </button>
                            @endfor
                        </div>
                    @endif
                </div>

                {{-- Indicador de mapa --}}
                @if($tieneUbicacion && $fotos->count() > 0)
                    <div style="position: absolute; bottom: 80px; right: 20px; z-index: 15; background: var(--pp-terracotta); color: white; padding: 8px 15px; border-radius: 30px; font-size: 0.8rem; font-weight: 600; box-shadow: 0 4px 12px rgba(0,0,0,0.3); display: flex; align-items: center; gap: 5px;">
                        <svg width="16" height="16" viewBox="0 0 24 24" fill="white">
                            <path d="M12 2C8.13 2 5 5.13 5 9c0 5.25 7 13 7 13s7-7.75 7-13c0-3.87-3.13-7-7-7z"/>
                            <circle cx="12" cy="9" r="2.5" fill="white" stroke="var(--pp-terracotta)" stroke-width="1"/>
                        </svg>
                        <span>Desliza para ver el mapa →</span>
                    </div>
                @endif
            @else
                {{-- Fallback sin fotos ni mapa --}}
                <div style="width: 100%; height: 100%; background: linear-gradient(135deg, var(--pp-sand) 0%, var(--pp-honey) 100%); display: flex; align-items: center; justify-content: center;">
                    <svg xmlns="http://www.w3.org/2000/svg" width="80" height="80" fill="white" opacity="0.5" viewBox="0 0 16 16">
                        <path d="M6.5 1A1.5 1.5 0 0 0 5 2.5V3H1.5A1.5 1.5 0 0 0 0 4.5v8A1.5 1.5 0 0 0 1.5 14h13a1.5 1.5 0 0 0 1.5-1.5v-8A1.5 1.5 0 0 0 14.5 3H11v-.5A1.5 1.5 0 0 0 9.5 1h-3z"/>
                    </svg>
                </div>
            @endif

            {{-- Badge PERDIDA --}}
            <div style="position: absolute; top: 20px; right: 20px; z-index: 10;">
                <span class="badge" style="background-color: var(--pp-terracotta); color: white; font-size: 0.85rem; font-weight: 700; padding: 0.6rem 1.2rem; border-radius: 25px; box-shadow: 0 4px 12px rgba(204, 85, 68, 0.4);">
                    PERDIDA
                </span>
            </div>

            {{-- Badge de recompensa --}}
            @if($reporte->ofrece_recompensa && $reporte->monto_recompensa > 0)
                <div style="position: absolute; top: 20px; left: 20px; z-index: 10;">
                    <span class="badge" style="background-color: var(--pp-honey); color: white; font-size: 0.85rem; font-weight: 700; padding: 0.6rem 1.2rem; border-radius: 25px; box-shadow: 0 4px 12px rgba(227, 181, 89, 0.4);">
                        Recompensa: ${{ number_format($reporte->monto_recompensa, 0) }}
                    </span>
                </div>
            @endif

            {{-- Contador de elementos --}}
            @if(($mascota && $mascota->foto_principal) || $fotos->count() > 0 || $tieneUbicacion)
                <div style="position: absolute; bottom: 20px; right: 20px; z-index: 10;">
                    <span class="badge" style="background-color: rgba(255, 255, 255, 0.95); color: var(--pp-coffee-base); font-size: 0.8rem; font-weight: 600; padding: 0.5rem 1rem; border-radius: 20px; box-shadow: 0 2px 10px rgba(0,0,0,0.2);">
                        @php
                            $total = 1; // Foto principal
                            $total += $fotos->count();
                            if($tieneUbicacion) $total += 1;
                        @endphp
                        {{ $total }} {{ $total == 1 ? 'elemento' : 'elementos' }}
                    </span>
                </div>
            @endif
        </div>

        {{-- Columna de contenido --}}
        <div class="col-md-7">
            <div class="p-4 p-lg-5">
                {{-- Header con nombre y ubicación --}}
                <div class="mb-4">
                    <h2 class="mb-2" style="color: var(--pp-coffee-base); font-weight: 800; font-size: 2.2rem; line-height: 1.2;">
                        {{ $mascota->nombre ?? 'Mascota sin nombre' }}
                    </h2>

                    <div class="d-flex align-items-center gap-3 flex-wrap mb-2">
                        <span style="color: var(--pp-coffee-mid); font-size: 1rem; display: flex; align-items: center; gap: 0.5rem;">
                            <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" fill="currentColor" viewBox="0 0 16 16">
                                <path d="M8 16s6-5.686 6-10A6 6 0 0 0 2 6c0 4.314 6 10 6 10zm0-7a3 3 0 1 1 0-6 3 3 0 0 1 0 6z"/>
                            </svg>
                            {{ $reporte->ultima_ubicacion_vista ?? 'Ubicación no especificada' }}, {{ $reporte->ciudad ?? '' }}
                        </span>
                        <span style="color: var(--pp-terracotta); font-size: 0.95rem; font-weight: 700;">
                            {{ $reporte->fecha_perdida ? $reporte->fecha_perdida->diffForHumans() : '' }}
                        </span>
                    </div>
                </div>

                {{-- Datos principales en grid --}}
                @if($mascota)
                <div class="mb-4">
                    <h5 style="color: var(--pp-caramel); font-weight: 700; font-size: 0.85rem; text-transform: uppercase; letter-spacing: 1px; margin-bottom: 1rem;">
                        Datos para Identificar
                    </h5>

                    <div class="row g-3">
                        <div class="col-6 col-md-4">
                            <div class="p-3" style="background: linear-gradient(135deg, var(--pp-sand) 0%, rgba(250, 241, 233, 0.5) 100%); border-radius: 12px; border-left: 4px solid var(--pp-caramel);">
                                <small style="color: var(--pp-coffee-mid); font-size: 0.7rem; text-transform: uppercase; font-weight: 600; display: block; margin-bottom: 4px;">Tipo</small>
                                <div style="color: var(--pp-coffee-base); font-weight: 700; font-size: 1rem;">
                                    {{ $mascota->especie ? ucfirst($mascota->especie->value) : 'N/E' }}
                                </div>
                            </div>
                        </div>

                        @if($mascota->raza)
                            <div class="col-6 col-md-4">
                                <div class="p-3" style="background: linear-gradient(135deg, var(--pp-sand) 0%, rgba(250, 241, 233, 0.5) 100%); border-radius: 12px; border-left: 4px solid var(--pp-honey);">
                                    <small style="color: var(--pp-coffee-mid); font-size: 0.7rem; text-transform: uppercase; font-weight: 600; display: block; margin-bottom: 4px;">Raza</small>
                                    <div style="color: var(--pp-coffee-base); font-weight: 700; font-size: 1rem;">
                                        {{ Str::limit($mascota->raza, 20) }}
                                    </div>
                                </div>
                            </div>
                        @endif

                        <div class="col-6 col-md-4">
                            <div class="p-3" style="background: linear-gradient(135deg, var(--pp-sand) 0%, rgba(250, 241, 233, 0.5) 100%); border-radius: 12px; border-left: 4px solid var(--pp-sage);">
                                <small style="color: var(--pp-coffee-mid); font-size: 0.7rem; text-transform: uppercase; font-weight: 600; display: block; margin-bottom: 4px;">Color</small>
                                <div style="color: var(--pp-coffee-base); font-weight: 700; font-size: 1rem;">
                                    {{ ucfirst($mascota->color_primario) }}
                                    @if($mascota->color_secundario) / {{ ucfirst($mascota->color_secundario) }} @endif
                                </div>
                            </div>
                        </div>

                        <div class="col-6 col-md-4">
                            <div class="p-3" style="background: linear-gradient(135deg, var(--pp-sand) 0%, rgba(250, 241, 233, 0.5) 100%); border-radius: 12px; border-left: 4px solid var(--pp-clay);">
                                <small style="color: var(--pp-coffee-mid); font-size: 0.7rem; text-transform: uppercase; font-weight: 600; display: block; margin-bottom: 4px;">Sexo</small>
                                <div style="color: var(--pp-coffee-base); font-weight: 700; font-size: 1rem;">
                                    {{ $mascota->sexo ? ucfirst($mascota->sexo->value) : 'N/E' }}
                                </div>
                            </div>
                        </div>

                        <div class="col-6 col-md-4">
                            <div class="p-3" style="background: linear-gradient(135deg, var(--pp-sand) 0%, rgba(250, 241, 233, 0.5) 100%); border-radius: 12px; border-left: 4px solid var(--pp-terracotta);">
                                <small style="color: var(--pp-coffee-mid); font-size: 0.7rem; text-transform: uppercase; font-weight: 600; display: block; margin-bottom: 4px;">Tamaño</small>
                                <div style="color: var(--pp-coffee-base); font-weight: 700; font-size: 1rem;">
                                    {{ $mascota->tamaño ? ucfirst(str_replace('pequeno', 'pequeño', $mascota->tamaño->value)) : 'N/E' }}
                                </div>
                            </div>
                        </div>

                        <div class="col-6 col-md-4">
                            <div class="p-3" style="background: linear-gradient(135deg, var(--pp-sand) 0%, rgba(250, 241, 233, 0.5) 100%); border-radius: 12px; border-left: 4px solid var(--pp-honey);">
                                <small style="color: var(--pp-coffee-mid); font-size: 0.7rem; text-transform: uppercase; font-weight: 600; display: block; margin-bottom: 4px;">Edad</small>
                                <div style="color: var(--pp-coffee-base); font-weight: 700; font-size: 1rem;">
                                    {{ $mascota->edad ? ucfirst($mascota->edad->value) : 'N/E' }}
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                @endif

                {{-- Descripción --}}
                @if($reporte->descripcion_momento)
                    <div class="mb-4">
                        <div class="p-3" style="background-color: rgba(245, 224, 215, 0.3); border-left: 4px solid var(--pp-terracotta); border-radius: 10px;">
                            <small style="color: var(--pp-terracotta); font-weight: 700; font-size: 0.75rem; text-transform: uppercase; display: block; margin-bottom: 6px;">
                                ¿Cómo se perdió?
                            </small>
                            <p class="mb-0" style="color: var(--pp-coffee-base); font-size: 0.95rem; line-height: 1.6;">
                                {{ Str::limit($reporte->descripcion_momento, 150) }}
                            </p>
                        </div>
                    </div>
                @endif

                {{-- Botones de acción --}}
                <div class="row g-3">
                    <div class="col-md-4">
                        <div class="p-3 text-center" style="background: linear-gradient(135deg, var(--pp-caramel) 0%, var(--pp-honey) 100%); color: white; border-radius: 12px; box-shadow: 0 4px 12px rgba(215, 154, 98, 0.3);">
                            <small style="font-size: 0.75rem; display: block; opacity: 0.9; font-weight: 600;">Contacto</small>
                            <strong style="font-size: 1.2rem; font-weight: 700;">{{ $reporte->telefono_contacto_emergencia }}</strong>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <a href="{{ route('reportes.show', $reporte) }}"
                           class="btn w-100"
                           style="background-color: var(--pp-terracotta); color: white; font-weight: 700; border: none; padding: 1rem; border-radius: 12px; box-shadow: 0 4px 12px rgba(204, 85, 68, 0.3);">
                            Ver Detalles
                        </a>
                    </div>
                    <div class="col-md-4">
                        <button type="button"
                                class="btn w-100"
                                style="background-color: var(--pp-honey); color: white; font-weight: 700; border: none; padding: 1rem; border-radius: 12px; box-shadow: 0 4px 12px rgba(227, 181, 89, 0.3);">
                            Reportar Avistamiento
                        </button>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

{{-- Scripts para Google Maps -- Carga ÚNICA que inicializa TODOS los mapas --}}
@push('scripts')
@if($tieneUbicacion)
<script>
    // Registrar este mapa para inicialización
    window.mapsToInit = window.mapsToInit || [];
    window.mapsToInit.push({
        id: '{{ $mapId }}',
        lat: {{ $reporte->latitud }},
        lng: {{ $reporte->longitud }},
        nombre: '{{ $mascota->nombre ?? 'Mascota' }}',
        ubicacion: '{{ $reporte->ultima_ubicacion_vista }}'
    });

    console.log('Mapa {{ $mapId }} registrado. Total:', window.mapsToInit.length);
</script>
@endif

{{-- Cargar la API de Google Maps UNA SOLA VEZ y inicializar TODOS los mapas --}}
@once
<script>
    // Función que inicializa TODOS los mapas registrados
    window.initAllMaps = function() {
        console.log('Inicializando todos los mapas:', window.mapsToInit?.length || 0);

        if (!window.mapsToInit || window.mapsToInit.length === 0) {
            console.log('No hay mapas para inicializar');
            return;
        }

        window.mapsToInit.forEach(function(mapData, index) {
            try {
                const mapElement = document.getElementById(mapData.id);

                if (!mapElement) {
                    console.warn('Elemento de mapa no encontrado:', mapData.id);
                    return;
                }

                const ubicacion = {
                    lat: mapData.lat,
                    lng: mapData.lng
                };

                const map = new google.maps.Map(mapElement, {
                    zoom: 15,
                    center: ubicacion,
                    mapTypeId: 'roadmap',
                    mapTypeControl: false,
                    streetViewControl: false,
                    fullscreenControl: false,
                    zoomControl: false
                });

                new google.maps.Marker({
                    position: ubicacion,
                    map: map,
                    title: mapData.nombre,
                    icon: {
                        url: 'http://maps.google.com/mapfiles/ms/icons/red-dot.png'
                    }
                });

                console.log('✅ Mapa inicializado:', mapData.id);
            } catch (error) {
                console.error('Error inicializando mapa:', mapData.id, error);
            }
        });
    };

    // Si la API ya cargó, inicializar inmediatamente
    if (window.google && window.google.maps) {
        window.initAllMaps();
    }
</script>

{{-- Cargar la API UNA SOLA VEZ con el callback que inicializa TODOS los mapas --}}
<script src="https://maps.googleapis.com/maps/api/js?AIzaSyA9ap8c-WQ2lG9hTZYgr0X8IYR3ug4oqx0={{ config('services.google_maps.api_key') }}&callback=initAllMaps" async defer></script>
@endonce
@endpush