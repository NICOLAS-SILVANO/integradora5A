@extends('layouts.app')

@section('title', 'Tus Mascotas - ' . config('app.name'))

@section('content')
<div class="auth-shell">
    <div class="container">

        {{-- Header con título y botón de registrar (solo si ya hay mascotas) --}}
        <div class="d-flex flex-column flex-md-row justify-content-between align-items-start align-items-md-center gap-3 mb-4">
            <div>
                <h1 class="auth-card__title mb-2" style="font-size: 2rem; color: var(--pp-coffee-dark);">Tus Mascotas</h1>
                <p class="text-muted mb-0">Administra la información de tus mascotas registradas</p>
            </div>
            @if($mascotas->count() > 0)
                <a href="{{ route('mascotas.create') }}" 
                   class="btn" 
                   style="background-color: var(--pp-coffee-base); color: var(--pp-cream); font-weight: 600; border: none; padding: 0.75rem 1.5rem; border-radius: 50px; white-space: nowrap; display: inline-flex; align-items: center; gap: 0.5rem; transition: all 0.3s ease;"
                   onmouseover="this.style.backgroundColor='var(--pp-honey)'; this.style.color='var(--pp-coffee-dark)';"
                   onmouseout="this.style.backgroundColor='var(--pp-coffee-base)'; this.style.color='var(--pp-cream)';">
                    <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" fill="currentColor" viewBox="0 0 16 16">
                        <path d="M8 4a.5.5 0 0 1 .5.5v3h3a.5.5 0 0 1 0 1h-3v3a.5.5 0 0 1-1 0v-3h-3a.5.5 0 0 1 0-1h3v-3A.5.5 0 0 1 8 4z"/>
                    </svg>
                    Registrar Mascota
                </a>
            @endif
        </div>

        {{-- Mensaje de éxito --}}
        @if(session('success'))
            <div class="perfil-alert perfil-alert--success">
                {{ session('success') }}
            </div>
        @endif

        {{-- Grid de mascotas --}}
        @if($mascotas->count() > 0)
            <div class="row g-4">
                @foreach($mascotas as $mascota)
                    <div class="col-12 col-md-6 col-lg-4">
                        <div class="auth-card" style="height: 100%; overflow: hidden;">
                            {{-- Foto de la mascota --}}
                            <div class="mascota-card-photo" style="position: relative;">
                                @if($mascota->foto_principal)
                                    <img src="{{ $mascota->foto_url }}" 
                                         alt="{{ $mascota->nombre }}"
                                         style="width: 100%; height: 200px; object-fit: cover; display: block;">
                                @else
                                    <img src="data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='400' height='200' viewBox='0 0 400 200'%3E%3Crect fill='%23f6ede3' width='400' height='200'/%3E%3Cpath fill='%238c5b3d' d='M200 70c-11 0-20 9-20 20s9 20 20 20 20-9 20-20-9-20-20-20zm0 70c-27.6 0-50 22.4-50 50h100c0-27.6-22.4-50-50-50z'/%3E%3C/svg%3E" 
                                         alt="Sin foto"
                                         style="width: 100%; height: 200px; object-fit: cover; display: block;">
                                @endif
                                
                                {{-- Badge sobre la foto --}}
                                @if($mascota->estado === 'perdida')
                                    <span class="badge position-absolute top-0 end-0 m-3" 
                                          style="background-color: var(--pp-terracotta); color: white; font-size: 0.85rem; padding: 0.5rem 0.75rem; box-shadow: 0 2px 4px rgba(0,0,0,0.2);">
                                        Perdida
                                    </span>
                                @elseif($mascota->estado === 'encontrada')
                                    <span class="badge position-absolute top-0 end-0 m-3" 
                                          style="background-color: var(--pp-sage); color: white; font-size: 0.85rem; padding: 0.5rem 0.75rem; box-shadow: 0 2px 4px rgba(0,0,0,0.2);">
                                        Encontrada
                                    </span>
                                @endif
                            </div>

                            {{-- Información de la mascota --}}
                            <div class="p-3">
                                <h3 class="mb-3" style="color: var(--pp-coffee-dark); font-size: 1.4rem; font-weight: 700;">
                                    {{ $mascota->nombre }}
                                </h3>

                                <div class="mb-3" style="line-height: 1.8;">
                                    <div class="d-flex mb-1">
                                        <span style="color: var(--pp-coffee-base); font-weight: 600; min-width: 70px;">Tipo:</span>
                                        <span style="color: var(--pp-coffee-mid);">{{ ucfirst($mascota->tipo) }}</span>
                                    </div>
                                    @if($mascota->raza)
                                        <div class="d-flex mb-1">
                                            <span style="color: var(--pp-coffee-base); font-weight: 600; min-width: 70px;">Raza:</span>
                                            <span style="color: var(--pp-coffee-mid);">{{ $mascota->raza }}</span>
                                        </div>
                                    @endif
                                    @if($mascota->sexo !== 'desconocido')
                                        <div class="d-flex mb-1">
                                            <span style="color: var(--pp-coffee-base); font-weight: 600; min-width: 70px;">Sexo:</span>
                                            <span style="color: var(--pp-coffee-mid);">{{ ucfirst($mascota->sexo) }}</span>
                                        </div>
                                    @endif
                                    @if($mascota->color_primario)
                                        <div class="d-flex mb-1">
                                            <span style="color: var(--pp-coffee-base); font-weight: 600; min-width: 70px;">Color:</span>
                                            <span style="color: var(--pp-coffee-mid);">
                                                {{ ucfirst($mascota->color_primario) }}@if($mascota->color_secundario), {{ ucfirst($mascota->color_secundario) }}@endif
                                            </span>
                                        </div>
                                    @endif
                                </div>
                                </div>

                                {{-- Botones de acción --}}
                                <div class="d-flex gap-2">
                                    <a href="{{ route('mascotas.show', $mascota) }}" 
                                       class="btn btn-sm flex-fill"
                                       style="background-color: var(--pp-honey); color: var(--pp-coffee-dark); font-weight: 600; border: none;">
                                        Ver detalles
                                    </a>
                                    <a href="{{ route('mascotas.edit', $mascota) }}" 
                                       class="btn btn-sm flex-fill"
                                       style="background-color: var(--pp-caramel); color: white; font-weight: 600; border: none;">
                                        Editar
                                    </a>
                                </div>

                                {{-- Botón "Reportar como Perdida" si aún no está reportada --}}
                                @if($mascota->estado === 'registrada')
                                    <a href="{{ route('mascotas.reportar-perdida', $mascota) }}" 
                                       class="btn btn-sm w-100 mt-2"
                                       style="background-color: var(--pp-terracotta); color: white; font-weight: 600; border: none;">
                                        Reportar como Perdida
                                    </a>
                                @endif
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>

        @else
            {{-- Empty state cuando no hay mascotas --}}
            <div class="auth-card text-center py-5">
                <svg xmlns="http://www.w3.org/2000/svg" width="80" height="80" fill="currentColor" viewBox="0 0 16 16" style="opacity: 0.2; color: var(--pp-coffee-base); margin-bottom: 1rem;">
                    <path d="M8.5 5a1.5 1.5 0 1 1-3 0 1.5 1.5 0 0 1 3 0zM3 8.062C3 6.76 4.235 5.765 5.53 5.886a26.58 26.58 0 0 0 4.94 0C11.765 5.765 13 6.76 13 8.062v1.157a.933.933 0 0 1-.765.935c-.845.147-2.34.346-4.235.346-1.895 0-3.39-.2-4.235-.346A.933.933 0 0 1 3 9.219V8.062zm4.542-.827a.25.25 0 0 0-.217.068l-.92.9a24.767 24.767 0 0 1-1.871-.183.25.25 0 0 0-.068.495c.55.076 1.232.149 2.02.193a.25.25 0 0 0 .189-.071l.754-.736.847 1.71a.25.25 0 0 0 .404.062l.932-.97a25.286 25.286 0 0 0 1.922-.188.25.25 0 0 0-.068-.495c-.538.074-1.207.145-1.98.189a.25.25 0 0 0-.166.076l-.754.785-.842-1.7a.25.25 0 0 0-.182-.135z"/>
                </svg>
                <h3 class="mb-3" style="color: var(--pp-coffee-base);">Aún no has registrado mascotas</h3>
                <p class="text-muted mb-4">
                    Comienza registrando a tu primera mascota para poder reportarla en caso de pérdida<br>
                    <small style="color: var(--pp-coffee-mid);">Tus mascotas son privadas, solo tú puedes verlas hasta que las reportes como perdidas</small>
                </p>
                <a href="{{ route('mascotas.create') }}" 
                   class="btn" 
                   style="background-color: var(--pp-coffee-base); color: var(--pp-cream); font-weight: 600; border: none; padding: 0.75rem 2rem; border-radius: 50px; display: inline-flex; align-items: center; gap: 0.5rem; transition: all 0.3s ease;"
                   onmouseover="this.style.backgroundColor='var(--pp-honey)'; this.style.color='var(--pp-coffee-dark)';"
                   onmouseout="this.style.backgroundColor='var(--pp-coffee-base)'; this.style.color='var(--pp-cream)';">
                    <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" fill="currentColor" viewBox="0 0 16 16">
                        <path d="M8 4a.5.5 0 0 1 .5.5v3h3a.5.5 0 0 1 0 1h-3v3a.5.5 0 0 1-1 0v-3h-3a.5.5 0 0 1 0-1h3v-3A.5.5 0 0 1 8 4z"/>
                    </svg>
                    Registrar mi Primera Mascota
                </a>
            </div>
        @endif

    </div>
</div>
@endsection
