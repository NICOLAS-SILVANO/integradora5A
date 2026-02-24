{{--
    Vista Welcome (Página de inicio pública)
    Landing page para usuarios no autenticados
    Invita a registrarse o iniciar sesión para acceder a funcionalidades
--}}
@extends('layouts.app')

@section('main-class', 'home-main')

@section('content')
<div class="home-shell home-shell--locked">
    <header class="home-hero">
        <div class="home-hero__background" style="background-image: url('{{ asset('images/hero-background.jpg') }}');"></div>
        <div class="home-hero__overlay"></div>
        <div class="home-hero__content">
            <p class="home-hero__eyebrow">Bienvenido A PatitasPerdidas</p>
            <h1 class="home-hero__title">PatitasPerdidas es una plataforma que une a la comunidad para lograr el rencuentro de mascotas con su familia.</h1>
            <p class="home-hero__description">
                Su enfoque se centraliza en reportes, gestión de avistamientos y coordinación de voluntarios desde un solo lugar.
                Diseñamos esta plataforma para que cada segundo cuente cuando una mascota se pierde.
            </p>
        <div class="home-hero__actions">
            @guest
                <a class="home-hero__cta" href="{{ route('reportes.index') }}">Explorar reportes</a>
                <a class="home-hero__ghost" href="{{ route('register') }}">Registrar un caso</a>
            @else
                <a class="home-hero__cta" href="{{ route('reportes.index') }}">Explorar reportes</a>
                <a class="home-hero__ghost" href="{{ route('mascotas.create') }}">Registrar un caso</a>
            @endguest
        </div>
            @guest
                <p class="home-hero__notice">Accede o crea tu cuenta para activar las acciones y módulos interactivos.</p>
            @endguest
        </div>
    </header>

    {{-- Sección de Reportes Activos --}}
    <section class="container py-5">
        <div class="text-center mb-5">
            <h2 style="color: var(--pp-coffee-dark); font-size: 2.5rem; font-weight: 700; margin-bottom: 1rem;">
                Mascotas Perdidas Recientemente
            </h2>
            <p style="color: var(--pp-coffee-mid); font-size: 1.1rem; max-width: 600px; margin: 0 auto;">
                Ayuda a estas familias a reencontrarse con sus mascotas. Cada avistamiento cuenta.
            </p>
        </div>

        @php
            $reportesRecientes = \App\Models\ReportePerdida::with(['mascota', 'fotos', 'usuario'])
                ->where('es_publico', true)
                ->where('estado_reporte', 'activo')
                ->latest('fecha_perdida')
                ->limit(3)
                ->get();
        @endphp

        @if($reportesRecientes->count() > 0)
            <div style="max-height: 1200px; overflow-y: auto; overflow-x: hidden; padding-right: 10px;" class="mb-4">
                @foreach($reportesRecientes as $reporte)
                    <x-reporte-card :reporte="$reporte" />
                @endforeach
            </div>

            <div class="text-center">
                <a href="{{ route('reportes.index') }}" 
                   class="btn btn-lg" 
                   style="background-color: var(--pp-coffee-base); color: white; font-weight: 600; padding: 1rem 3rem; border-radius: 50px; border: none; box-shadow: 0 6px 20px rgba(119, 93, 77, 0.3);">
                    Ver Todos los Reportes
                </a>
            </div>
        @else
            <div class="text-center py-5">
                <!-- <svg xmlns="http://www.w3.org/2000/svg" width="100" height="100" fill="var(--pp-clay)" opacity="0.3" viewBox="0 0 16 16">
                    <path d="M8 1a2 2 0 0 1 2 2v4H6V3a2 2 0 0 1 2-2zm3 6V3a3 3 0 0 0-6 0v4a2 2 0 0 0-2 2v5a2 2 0 0 0 2 2h6a2 2 0 0 0 2-2V9a2 2 0 0 0-2-2z"/>
                </svg> -->
                <p style="color: var(--pp-coffee-mid); font-size: 1.1rem; margin-top: 1rem;">
                    No hay reportes activos en este momento
                </p>
            </div>
        @endif
    </section>

    <!-- <section class="home-grid container" aria-label="Indicadores principales">
        <article class="home-card home-card--alerts" role="region" aria-labelledby="home-card-alerts-title">
            <p class="home-card__eyebrow">Seguimiento activo</p>
            <h2 class="home-card__title" id="home-card-alerts-title">Alertas inteligentes</h2>
            <p class="home-card__body">Recibe notificaciones geolocalizadas y prioriza esfuerzos con información en tiempo real.</p>
        </article>
        <article class="home-card home-card--volunteers" role="region" aria-labelledby="home-card-volunteers-title">
            <p class="home-card__eyebrow">Operación coordinada</p>
            <h2 class="home-card__title" id="home-card-volunteers-title">Red de voluntarios</h2>
            <p class="home-card__body">Activa rutas seguras y asigna tareas con visibilidad total del progreso.</p>
        </article>
        <article class="home-card home-card--history" role="region" aria-labelledby="home-card-history-title">
            <p class="home-card__eyebrow">Información centralizada</p>
            <h2 class="home-card__title" id="home-card-history-title">Historial confiable</h2>
            <p class="home-card__body">Consulta registros, evidencias y decisiones para cada caso sin perder contexto.</p>
        </article>
    </section> -->
</div>
@endsection
