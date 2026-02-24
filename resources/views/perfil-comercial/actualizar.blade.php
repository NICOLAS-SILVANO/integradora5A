{{--
    Vista de Actualización a Perfil Comercial
    Muestra información sobre los beneficios del perfil comercial
--}}
@extends('layouts.app')

@section('title', 'Actualizar a Perfil Comercial - ' . config('app.name'))

@section('content')
<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-lg-10">
            {{-- Header --}}
            <div class="text-center mb-5">
                <span class="badge px-4 py-2 mb-3" style="background: linear-gradient(135deg, var(--pp-honey) 0%, var(--pp-caramel) 100%); color: white; font-size: 0.9rem; font-weight: 700; text-transform: uppercase; letter-spacing: 1px; border-radius: 30px;">
                    Mejora tu cuenta
                </span>
                <h1 style="color: var(--pp-coffee-base); font-weight: 700; font-size: 2.8rem; margin-bottom: 1rem;">
                    Impulsa tu negocio con un Perfil Comercial
                </h1>
                <p style="color: var(--pp-coffee-mid); font-size: 1.2rem; max-width: 700px; margin: 0 auto;">
                    Obtén acceso a herramientas profesionales para promocionar tus servicios y llegar a miles de dueños de mascotas
                </p>
            </div>

            {{-- Precio --}}
            <div class="card border-0 shadow-sm mb-5" style="border-radius: 16px; overflow: hidden; background-color: white; border: 2px solid var(--pp-sand);">
                <div class="card-body p-4 text-center">
                    <div style="color: var(--pp-caramel); font-size: 0.8rem; font-weight: 700; text-transform: uppercase; margin-bottom: 0.5rem;">
                        Pago Mensual
                    </div>
                    <div style="font-size: 3rem; font-weight: 800; color: var(--pp-coffee-base); line-height: 1; margin-bottom: 0.25rem;">
                        $35<span style="font-size: 1.5rem;">.00</span>
                    </div>
                    <div style="color: var(--pp-coffee-mid); font-size: 0.9rem; font-weight: 600;">
                        MXN al mes
                    </div>
                </div>
            </div>

            {{-- Beneficios --}}
            <h2 style="color: var(--pp-coffee-base); font-weight: 700; font-size: 1.8rem; margin-bottom: 1.5rem; text-align: center;">
                Beneficios del Perfil Comercial
            </h2>

            <div class="row g-4 mb-5">
                {{-- Beneficio 1 --}}
                <div class="col-md-6">
                    <div class="card border-0 h-100" style="border-radius: 12px; background-color: white; box-shadow: 0 3px 12px rgba(0,0,0,0.08); padding: 1.5rem; border-left: 4px solid var(--pp-caramel);">
                        <h4 style="color: var(--pp-coffee-base); font-weight: 700; font-size: 1.1rem; margin-bottom: 0.5rem;">
                            Perfil de Negocio Destacado
                        </h4>
                        <p style="color: var(--pp-coffee-mid); margin: 0; line-height: 1.6; font-size: 0.95rem;">
                            Tu perfil aparecerá en el directorio de servicios con un badge especial de verificación.
                        </p>
                    </div>
                </div>

                {{-- Beneficio 2 --}}
                <div class="col-md-6">
                    <div class="card border-0 h-100" style="border-radius: 12px; background-color: white; box-shadow: 0 3px 12px rgba(0,0,0,0.08); padding: 1.5rem; border-left: 4px solid var(--pp-honey);">
                        <h4 style="color: var(--pp-coffee-base); font-weight: 700; font-size: 1.1rem; margin-bottom: 0.5rem;">
                            Estadísticas y Métricas
                        </h4>
                        <p style="color: var(--pp-coffee-mid); margin: 0; line-height: 1.6; font-size: 0.95rem;">
                            Dashboard con métricas de visualizaciones y contactos recibidos.
                        </p>
                    </div>
                </div>

                {{-- Beneficio 3 --}}
                <div class="col-md-6">
                    <div class="card border-0 h-100" style="border-radius: 12px; background-color: white; box-shadow: 0 3px 12px rgba(0,0,0,0.08); padding: 1.5rem; border-left: 4px solid var(--pp-sage);">
                        <h4 style="color: var(--pp-coffee-base); font-weight: 700; font-size: 1.1rem; margin-bottom: 0.5rem;">
                            Promoción de Servicios
                        </h4>
                        <p style="color: var(--pp-coffee-mid); margin: 0; line-height: 1.6; font-size: 0.95rem;">
                            Publica servicios veterinarios, grooming, hospedaje y más.
                        </p>
                    </div>
                </div>

                {{-- Beneficio 4 --}}
                <div class="col-md-6">
                    <div class="card border-0 h-100" style="border-radius: 12px; background-color: white; box-shadow: 0 3px 12px rgba(0,0,0,0.08); padding: 1.5rem; border-left: 4px solid var(--pp-clay);">
                        <h4 style="color: var(--pp-coffee-base); font-weight: 700; font-size: 1.1rem; margin-bottom: 0.5rem;">
                            Geolocalización Preferente
                        </h4>
                        <p style="color: var(--pp-coffee-mid); margin: 0; line-height: 1.6; font-size: 0.95rem;">
                            Aparece en búsquedas por ubicación cuando los usuarios busquen servicios cerca de ellos.
                        </p>
                    </div>
                </div>

            </div>

            {{-- Acción --}}
            <div class="card border-0 shadow-sm mt-4" style="border-radius: 16px; overflow: hidden; background-color: var(--pp-caramel);">
                <div class="card-body p-4 text-center text-white">
                    <p class="mb-3" style="font-size: 1rem;">
                        <strong>Suscripción mensual</strong> - Cancela cuando quieras
                    </p>
                    
                    <div class="alert mb-3" style="background-color: rgba(255,255,255,0.2); border: 1px solid white; color: white; border-radius: 10px;">
                        <strong>Próximamente disponible</strong><br>
                        El sistema de pagos está en desarrollo.
                    </div>

                    <a href="{{ route('perfil.ver') }}" class="btn btn-lg" style="background-color: white; color: var(--pp-caramel); font-weight: 700; padding: 0.75rem 2.5rem; border-radius: 30px; border: none;">
                        Volver a mi perfil
                    </a>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
