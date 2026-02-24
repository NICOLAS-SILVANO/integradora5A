@extends('layouts.app')

@section('title', 'Reportes de Mascotas Perdidas - ' . config('app.name'))

@section('content')
<div class="auth-shell">
    <div class="container">
        
        {{-- Header --}}
        <div class="row justify-content-center mb-4">
            <div class="col-md-11">
                <div class="text-center mb-4">
                    <h1 style="color: var(--pp-coffee-dark); font-size: 2.5rem; font-weight: 700; margin-bottom: 1rem;">
                        Mascotas Perdidas
                    </h1>
                    <p class="text-muted" style="font-size: 1.1rem; max-width: 700px; margin: 0 auto;">
                        Estas mascotas están esperando volver a casa. Si ves alguna, contacta inmediatamente usando la información de contacto.
                    </p>
                </div>

                @if(Auth::check())
                    <div class="perfil-alert perfil-alert--info mb-4">
                        <strong>¿Tienes información?</strong><br>
                        Si has visto alguna de estas mascotas, reporta un avistamiento haciendo clic en "Ver Detalles Completos".
                    </div>
                @else
                    <div class="perfil-alert perfil-alert--warning mb-4">
                        <strong>¿Quieres ayudar?</strong><br>
                        <a href="{{ route('register') }}" style="color: var(--pp-coffee-dark); text-decoration: underline; font-weight: 600;">Crea una cuenta</a> 
                        para poder reportar avistamientos y ayudar a estas familias.
                    </div>
                @endif
            </div>
        </div>

        {{-- Grid de reportes --}}
        <div class="row justify-content-center">
            <div class="col-lg-11">
                @if($reportes->count() > 0)
                    <div class="mb-4">
                        @foreach($reportes as $reporte)
                            <x-reporte-card :reporte="$reporte" />
                        @endforeach
                    </div>

                    {{-- Paginación --}}
                    <div class="d-flex justify-content-center">
                        {{ $reportes->links() }}
                    </div>
                @else
                    {{-- Empty state --}}
                    <div class="text-center py-5">
                        <div class="mb-4">
                            <svg xmlns="http://www.w3.org/2000/svg" width="120" height="120" fill="var(--pp-sage)" opacity="0.3" viewBox="0 0 16 16">
                                <path d="M8 15A7 7 0 1 1 8 1a7 7 0 0 1 0 14zm0 1A8 8 0 1 0 8 0a8 8 0 0 0 0 16z"/>
                                <path d="M10.97 4.97a.235.235 0 0 0-.02.022L7.477 9.417 5.384 7.323a.75.75 0 0 0-1.06 1.06L6.97 11.03a.75.75 0 0 0 1.079-.02l3.992-4.99a.75.75 0 0 0-1.071-1.05z"/>
                            </svg>
                        </div>
                        <h3 style="color: var(--pp-coffee-dark); font-weight: 700; margin-bottom: 1rem;">
                            ¡Excelente noticia!
                        </h3>
                        <p class="text-muted" style="font-size: 1.1rem;">
                            No hay reportes activos en este momento. Todas las mascotas han sido recuperadas.
                        </p>
                    </div>
                @endif
            </div>
        </div>
    </div>
</div>
@endsection
