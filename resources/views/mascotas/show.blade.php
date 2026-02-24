@extends('layouts.app')

@section('title', $mascota->nombre . ' - Detalles - ' . config('app.name'))

@php
    // Obtener el reporte activo de pérdida si existe
    $reporteActivo = $mascota->reporteActivo();
@endphp

@section('content')
<div class="auth-shell">
    <div class="container">

        <div class="row justify-content-center">
            <div class="col-md-10">

                {{-- Card de detalles --}}
                <div class="card border-0 shadow-sm" style="border-radius: 16px; overflow: hidden;">

                    {{-- Header con nombre y estado --}}
                    <div class="card-header border-0" style="background: var(--pp-coffee-base); padding: 2rem;">
                        <div class="d-flex justify-content-between align-items-center">
                            <div>
                                <h1 class="text-white mb-1" style="font-size: 2rem; font-weight: 700; text-shadow: 0 2px 4px rgba(0,0,0,0.1);">{{ $mascota->nombre }}</h1>
                                <p class="text-white-50 mb-0" style="font-size: 0.95rem;">Información completa de la mascota</p>
                            </div>
                            @if($mascota->estaPerdida() && $reporteActivo)
                                <span class="badge" style="background-color: rgba(204, 85, 68, 0.95); color: white; font-size: 0.9rem; font-weight: 700; padding: 0.75rem 1.5rem; border-radius: 25px; text-transform: uppercase; letter-spacing: 0.5px; box-shadow: 0 4px 12px rgba(204, 85, 68, 0.3);">
                                    Perdida
                                </span>
                            @elseif($mascota->fueEncontrada())
                                <span class="badge" style="background-color: rgba(145, 168, 124, 0.95); color: white; font-size: 0.9rem; font-weight: 700; padding: 0.75rem 1.5rem; border-radius: 25px; text-transform: uppercase; letter-spacing: 0.5px; box-shadow: 0 4px 12px rgba(145, 168, 124, 0.3);">
                                    Encontrada
                                </span>
                            @endif
                        </div>
                    </div>

                    <div class="card-body" style="padding: 2rem;">

                        {{-- Foto principal --}}
                        @if($mascota->foto_principal)
                            <div class="text-center mb-4">
                                <img src="{{ $mascota->foto_url }}"
                                     alt="{{ $mascota->nombre }}"
                                     style="width: 100%; max-width: 700px; height: auto; max-height: 400px; object-fit: cover; border-radius: 12px; box-shadow: 0 4px 20px rgba(0,0,0,0.1);">
                            </div>
                        @endif

                        {{-- Recompensa (si existe) --}}
                        @if($reporteActivo && $reporteActivo->recompensa && $reporteActivo->recompensa > 0)
                            <div class="alert mb-4" style="background-color: #fff8e6; border: 2px solid var(--pp-honey); border-radius: 12px; padding: 1.25rem;">
                                <div class="d-flex align-items-center gap-3">
                                    <div style="background-color: var(--pp-honey); width: 60px; height: 60px; border-radius: 50%; display: flex; align-items: center; justify-content: center;">
                                        <svg xmlns="http://www.w3.org/2000/svg" width="28" height="28" fill="white" viewBox="0 0 16 16">
                                            <path d="M4 10.781c.148 1.667 1.513 2.85 3.591 3.003V15h1.043v-1.216c2.27-.179 3.678-1.438 3.678-3.3 0-1.59-.947-2.51-2.956-3.028l-.722-.187V3.467c1.122.11 1.879.714 2.07 1.616h1.47c-.166-1.6-1.54-2.748-3.54-2.875V1H7.591v1.233c-1.939.23-3.27 1.472-3.27 3.156 0 1.454.966 2.483 2.661 2.917l.61.162v4.031c-1.149-.17-1.94-.8-2.131-1.718H4zm3.391-3.836c-1.043-.263-1.6-.825-1.6-1.616 0-.944.704-1.641 1.8-1.828v3.495l-.2-.05zm1.591 1.872c1.287.323 1.852.859 1.852 1.769 0 1.097-.826 1.828-2.2 1.939V8.73l.348.086z"/>
                                        </svg>
                                    </div>
                                    <div>
                                        <h5 class="mb-1" style="color: var(--pp-coffee-dark); font-weight: 700;">Recompensa Ofrecida</h5>
                                        <p class="mb-0" style="font-size: 1.5rem; font-weight: 700; color: var(--pp-honey);">${{ number_format($reporteActivo->recompensa, 2) }}</p>
                                    </div>
                                </div>
                            </div>
                        @endif

                        {{-- Sección: Información Básica --}}
                        <h4 class="mb-3" style="color: var(--pp-coffee-dark); font-weight: 700; font-size: 1.3rem; border-bottom: 2px solid var(--pp-cream); padding-bottom: 0.5rem;">
                            Información Básica
                        </h4>

                        <div class="row g-3 mb-4">
                            <div class="col-md-6">
                                <div class="p-3 rounded" style="background-color: #f8f6f3; border-left: 4px solid var(--pp-caramel);">
                                    <div style="font-size: 0.75rem; color: var(--pp-coffee-mid); text-transform: uppercase; letter-spacing: 0.5px; font-weight: 600; margin-bottom: 4px;">Tipo</div>
                                    <div style="color: var(--pp-coffee-dark); font-weight: 600; font-size: 1.1rem;">{{ $mascota->especie ? ucfirst($mascota->especie->value) : 'No especificado' }}</div>
                                </div>
                            </div>

                            @if($mascota->raza)
                                <div class="col-md-6">
                                    <div class="p-3 rounded" style="background-color: #f8f6f3; border-left: 4px solid var(--pp-honey);">
                                        <div style="font-size: 0.75rem; color: var(--pp-coffee-mid); text-transform: uppercase; letter-spacing: 0.5px; font-weight: 600; margin-bottom: 4px;">Raza</div>
                                        <div style="color: var(--pp-coffee-dark); font-weight: 600; font-size: 1.1rem;">{{ $mascota->raza }}</div>
                                    </div>
                                </div>
                            @endif

                            <div class="col-md-6">
                                <div class="p-3 rounded" style="background-color: #f8f6f3; border-left: 4px solid var(--pp-sage);">
                                    <div style="font-size: 0.75rem; color: var(--pp-coffee-mid); text-transform: uppercase; letter-spacing: 0.5px; font-weight: 600; margin-bottom: 4px;">Sexo</div>
                                    <div style="color: var(--pp-coffee-dark); font-weight: 600; font-size: 1.1rem;">{{ $mascota->sexo ? ucfirst($mascota->sexo->value) : 'No especificado' }}</div>
                                </div>
                            </div>

                            @if($mascota->edad)
                                <div class="col-md-6">
                                    <div class="p-3 rounded" style="background-color: #f8f6f3; border-left: 4px solid var(--pp-clay);">
                                        <div style="font-size: 0.75rem; color: var(--pp-coffee-mid); text-transform: uppercase; letter-spacing: 0.5px; font-weight: 600; margin-bottom: 4px;">Edad Aproximada</div>
                                        <div style="color: var(--pp-coffee-dark); font-weight: 600; font-size: 1.1rem;">{{ ucfirst($mascota->edad->value) }}</div>
                                    </div>
                                </div>
                            @endif

                            <div class="col-md-6">
                                <div class="p-3 rounded" style="background-color: #f8f6f3; border-left: 4px solid var(--pp-terracotta);">
                                    <div style="font-size: 0.75rem; color: var(--pp-coffee-mid); text-transform: uppercase; letter-spacing: 0.5px; font-weight: 600; margin-bottom: 4px;">Color Primario</div>
                                    <div style="color: var(--pp-coffee-dark); font-weight: 600; font-size: 1.1rem;">{{ ucfirst($mascota->color_primario) }}</div>
                                </div>
                            </div>

                            @if($mascota->color_secundario)
                                <div class="col-md-6">
                                    <div class="p-3 rounded" style="background-color: #f8f6f3; border-left: 4px solid var(--pp-honey);">
                                        <div style="font-size: 0.75rem; color: var(--pp-coffee-mid); text-transform: uppercase; letter-spacing: 0.5px; font-weight: 600; margin-bottom: 4px;">Color Secundario</div>
                                        <div style="color: var(--pp-coffee-dark); font-weight: 600; font-size: 1.1rem;">{{ ucfirst($mascota->color_secundario) }}</div>
                                    </div>
                                </div>
                            @endif

                            @if($mascota->tamaño)
                                <div class="col-md-6">
                                    <div class="p-3 rounded" style="background-color: #f8f6f3; border-left: 4px solid var(--pp-caramel);">
                                        <div style="font-size: 0.75rem; color: var(--pp-coffee-mid); text-transform: uppercase; letter-spacing: 0.5px; font-weight: 600; margin-bottom: 4px;">Tamaño</div>
                                        <div style="color: var(--pp-coffee-dark); font-weight: 600; font-size: 1.1rem;">{{ ucfirst(str_replace('pequeno', 'pequeño', $mascota->tamaño->value)) }}</div>
                                    </div>
                                </div>
                            @endif
                        </div>

                        {{-- Descripción --}}
                        @if($mascota->descripcion)
                            <div class="mb-4 p-3 rounded" style="background-color: #f8f6f3; border-left: 4px solid var(--pp-coffee-base);">
                                <div style="font-size: 0.75rem; color: var(--pp-coffee-mid); text-transform: uppercase; letter-spacing: 0.5px; font-weight: 600; margin-bottom: 8px;">Descripción</div>
                                <p class="mb-0" style="color: var(--pp-coffee-dark); font-size: 1.05rem; line-height: 1.7;">{{ $mascota->descripcion }}</p>
                            </div>
                        @endif

                        {{-- Información de Pérdida --}}
                        @if($mascota->estaPerdida() && $reporteActivo)
                            <div class="row g-3 mb-4">
                                @if($reporteActivo->descripcion)
                                    <div class="col-12">
                                        <div class="p-3 rounded" style="background-color: #fff5f5; border-left: 4px solid var(--pp-terracotta);">
                                            <div style="font-size: 0.75rem; color: var(--pp-coffee-mid); text-transform: uppercase; letter-spacing: 0.5px; font-weight: 600; margin-bottom: 8px;">Circunstancias de la Pérdida</div>
                                            <p class="mb-0" style="color: var(--pp-coffee-dark); line-height: 1.7;">{{ $reporteActivo->descripcion }}</p>
                                        </div>
                                    </div>
                                @endif

                                @if($reporteActivo->fecha_perdida)
                                    <div class="col-md-6">
                                        <div class="p-3 rounded" style="background-color: #fff5f5; border-left: 4px solid var(--pp-terracotta);">
                                            <div style="font-size: 0.75rem; color: var(--pp-coffee-mid); text-transform: uppercase; letter-spacing: 0.5px; font-weight: 600; margin-bottom: 4px;">Fecha de Pérdida</div>
                                            <div style="color: var(--pp-coffee-dark); font-weight: 600; font-size: 1.1rem;">{{ $reporteActivo->fecha_perdida->format('d/m/Y') }}</div>
                                        </div>
                                    </div>
                                @endif

                                @if($reporteActivo->lugar_descripcion)
                                    <div class="col-md-6">
                                        <div class="p-3 rounded" style="background-color: #fff5f5; border-left: 4px solid var(--pp-terracotta);">
                                            <div style="font-size: 0.75rem; color: var(--pp-coffee-mid); text-transform: uppercase; letter-spacing: 0.5px; font-weight: 600; margin-bottom: 4px;">Última Ubicación</div>
                                            <div style="color: var(--pp-coffee-dark); font-weight: 600; font-size: 1.1rem;">{{ $reporteActivo->lugar_descripcion }}</div>
                                        </div>
                                    </div>
                                @endif

                                @if($reporteActivo->ciudad || $reporteActivo->estado_provincia)
                                    <div class="col-md-6">
                                        <div class="p-3 rounded" style="background-color: #fff5f5; border-left: 4px solid var(--pp-terracotta);">
                                            <div style="font-size: 0.75rem; color: var(--pp-coffee-mid); text-transform: uppercase; letter-spacing: 0.5px; font-weight: 600; margin-bottom: 4px;">Ciudad / Estado</div>
                                            <div style="color: var(--pp-coffee-dark); font-weight: 600; font-size: 1.1rem;">
                                                {{ $reporteActivo->ciudad }}@if($reporteActivo->ciudad && $reporteActivo->estado_provincia), @endif{{ $reporteActivo->estado_provincia }}
                                            </div>
                                        </div>
                                    </div>
                                @endif
                            </div>

                            {{-- Mapa Interactivo de Ubicación --}}
                            @if($reporteActivo->latitud && $reporteActivo->longitud)
                                <div class="mb-4">
                                    <h5 class="mb-3" style="color: var(--pp-coffee-base); font-weight: 700;">Ubicación Exacta en el Mapa</h5>
                                    <div class="rounded overflow-hidden" style="border: 3px solid var(--pp-terracotta); box-shadow: 0 6px 20px rgba(204, 85, 68, 0.15);">
                                        <div id="mapaMascota" style="width: 100%; height: 400px;"></div>
                                    </div>
                                    <div class="mt-2 p-3 rounded" style="background-color: #f8f6f3; border-left: 4px solid var(--pp-caramel);">
                                        <small style="color: var(--pp-coffee-mid);">
                                            <strong>Coordenadas:</strong> {{ number_format($reporteActivo->latitud, 6) }}, {{ number_format($reporteActivo->longitud, 6) }}
                                        </small>
                                    </div>
                                </div>
                            @endif

                            {{-- Contacto --}}
                            <div class="row g-3 mb-4">
                                @if($reporteActivo->telefono_contacto)
                                    <div class="col-md-6">
                                        <div class="p-3 rounded" style="background-color: #f8f6f3; border-left: 4px solid var(--pp-caramel);">
                                            <div style="font-size: 0.75rem; color: var(--pp-coffee-mid); text-transform: uppercase; letter-spacing: 0.5px; font-weight: 600; margin-bottom: 4px;">Teléfono</div>
                                            <div style="color: var(--pp-coffee-dark); font-weight: 600; font-size: 1.1rem;">{{ $reporteActivo->telefono_contacto }}</div>
                                        </div>
                                    </div>
                                @endif

                                @if($reporteActivo->correo_contacto)
                                    <div class="col-md-6">
                                        <div class="p-3 rounded" style="background-color: #f8f6f3; border-left: 4px solid var(--pp-honey);">
                                            <div style="font-size: 0.75rem; color: var(--pp-coffee-mid); text-transform: uppercase; letter-spacing: 0.5px; font-weight: 600; margin-bottom: 4px;">Email</div>
                                            <div style="color: var(--pp-coffee-dark); font-weight: 600; font-size: 1.1rem;">{{ $reporteActivo->correo_contacto }}</div>
                                        </div>
                                    </div>
                                @endif
                            </div>
                        @endif

                        {{-- Botones de acción --}}
                        <div class="d-flex flex-column flex-md-row gap-2 mt-4 pt-3" style="border-top: 1px solid #e9ecef;">
                            <a href="{{ route('mascotas.edit', $mascota) }}"
                               class="btn flex-fill"
                               style="background-color: var(--pp-caramel); color: white; font-weight: 600; border: none; padding: 0.9rem; border-radius: 10px;">
                                Editar Información
                            </a>
                            <button type="button"
                                    class="btn flex-fill"
                                    style="background-color: var(--pp-terracotta); color: white; font-weight: 600; border: none; padding: 0.9rem; border-radius: 10px;"
                                    data-bs-toggle="modal"
                                    data-bs-target="#modalEliminarMascota">
                                Eliminar Mascota
                            </button>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

{{-- Modal de confirmación para eliminar --}}
<div class="modal fade" id="modalEliminarMascota" tabindex="-1" aria-labelledby="modalEliminarMascotaLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content" style="border-radius: 16px; border: none;">
            <div class="modal-header" style="background-color: var(--pp-terracotta); color: white; border-radius: 16px 16px 0 0; border: none;">
                <h5 class="modal-title" id="modalEliminarMascotaLabel" style="font-weight: 700;">
                    <i class="bi bi-exclamation-triangle-fill me-2"></i>Confirmar Eliminación
                </h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Cerrar"></button>
            </div>
            <div class="modal-body" style="padding: 2rem;">
                <div class="text-center mb-3">
                    <div style="width: 80px; height: 80px; background: #fff5f5; border-radius: 50%; display: inline-flex; align-items: center; justify-content: center; margin-bottom: 1rem;">
                        <i class="bi bi-trash3" style="font-size: 2.5rem; color: var(--pp-terracotta);"></i>
                    </div>
                    <h6 style="color: var(--pp-coffee-dark); font-weight: 700; font-size: 1.2rem;">¿Estás seguro?</h6>
                </div>
                <p style="color: var(--pp-coffee-mid); text-align: center; line-height: 1.6;">
                    Estás a punto de eliminar a <strong>{{ $mascota->nombre }}</strong>.
                    Esta acción no se puede deshacer.
                </p>
                <div class="alert alert-warning" style="background-color: #fff8e6; border: 1px solid var(--pp-honey); border-radius: 8px;">
                    <i class="bi bi-info-circle-fill me-2" style="color: var(--pp-clay);"></i>
                    <small style="color: var(--pp-coffee-dark);">
                        <strong>Nota:</strong> Si esta mascota tiene reportes de pérdida asociados, también serán eliminados.
                    </small>
                </div>
            </div>
            <div class="modal-footer" style="border: none; padding: 0 2rem 2rem;">
                <button type="button"
                        class="btn"
                        data-bs-dismiss="modal"
                        style="background-color: var(--pp-surface-secondary); color: var(--pp-coffee-dark); font-weight: 600; border: none; padding: 0.75rem 1.5rem; border-radius: 10px;">
                    Cancelar
                </button>
                <form action="{{ route('mascotas.destroy', $mascota) }}" method="POST" class="d-inline">
                    @csrf
                    @method('DELETE')
                    <button type="submit"
                            class="btn"
                            style="background-color: var(--pp-terracotta); color: white; font-weight: 600; border: none; padding: 0.75rem 1.5rem; border-radius: 10px;">
                        Sí, Eliminar
                    </button>
                </form>
            </div>
        </div>
    </div>
</div>

{{-- Scripts para el mapa interactivo --}}
@if($reporteActivo && $reporteActivo->latitud && $reporteActivo->longitud)
    @push('scripts')
    <script src="https://maps.googleapis.com/maps/api/js?key=AIzaSyA9ap8c-WQ2lG9hTZYgr0X8IYR3ug4oqx0&callback=initMapaMascota" async defer></script>
    <script>
    function initMapaMascota() {
        const ubicacion = { lat: {{ $reporteActivo->latitud }}, lng: {{ $reporteActivo->longitud }} };

        const map = new google.maps.Map(document.getElementById('mapaMascota'), {
            zoom: 16,
            center: ubicacion,
            mapTypeControl: true,
            streetViewControl: true,
            fullscreenControl: true,
            styles: [
                {
                    featureType: 'poi',
                    elementType: 'labels',
                    stylers: [{ visibility: 'on' }]
                }
            ]
        });

        const marker = new google.maps.Marker({
            position: ubicacion,
            map: map,
            title: 'Última ubicación conocida de {{ $mascota->nombre }}',
            icon: {
                path: google.maps.SymbolPath.CIRCLE,
                scale: 12,
                fillColor: '#cc5544',
                fillOpacity: 1,
                strokeColor: '#ffffff',
                strokeWeight: 3
            },
            animation: google.maps.Animation.DROP
        });

        const infoWindow = new google.maps.InfoWindow({
            content: `
                <div style="padding: 8px; max-width: 200px;">
                    <strong style="color: var(--pp-coffee-dark); font-size: 1rem;">{{ $mascota->nombre }}</strong><br>
                    <small style="color: var(--pp-coffee-mid);">Última ubicación conocida</small><br>
                    @if($reporteActivo->fecha_perdida)
                        <small style="color: var(--pp-terracotta); font-weight: 600;">Fecha: {{ $reporteActivo->fecha_perdida->format('d/m/Y') }}</small>
                    @endif
                </div>
            `
        });

        marker.addListener('click', () => {
            infoWindow.open(map, marker);
        });

        // Abrir info window automáticamente
        setTimeout(() => {
            infoWindow.open(map, marker);
        }, 500);
    }
    </script>
    @endpush
@endif

@endsection
