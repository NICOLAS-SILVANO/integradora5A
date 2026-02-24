{{--
    Vista de Error 500 - Error del Servidor
    Se muestra cuando ocurre un error interno en la aplicación
--}}
@extends('layouts.app')

@section('title', 'Error del servidor')

@section('content')
<div class="error-container" style="min-height: 80vh; display: flex; align-items: center; justify-content: center; text-align: center; padding: 2rem;">
    <div class="error-content" style="max-width: 600px;">
        <div style="font-size: 8rem; font-weight: bold; color: #e3342f; margin-bottom: 1rem;">
            500
        </div>
        <h1 style="font-size: 2rem; font-weight: 600; margin-bottom: 1rem; color: #2d3748;">
            Error del servidor
        </h1>
        <p style="font-size: 1.125rem; color: #718096; margin-bottom: 2rem;">
            Lo sentimos, algo salió mal en nuestros servidores. Estamos trabajando para solucionarlo.
        </p>
        <div style="display: flex; gap: 1rem; justify-content: center; flex-wrap: wrap;">
            <a href="{{ url('/') }}" 
               style="display: inline-block; padding: 0.75rem 1.5rem; background-color: #3490dc; color: white; border-radius: 0.375rem; text-decoration: none; font-weight: 500; transition: background-color 0.15s;">
                Volver al inicio
            </a>
            <button onclick="window.location.reload()" 
                    style="display: inline-block; padding: 0.75rem 1.5rem; background-color: #6c757d; color: white; border-radius: 0.375rem; border: none; cursor: pointer; font-weight: 500; transition: background-color 0.15s;">
                Reintentar
            </button>
        </div>
        {{-- Mostrar información de debug solo en modo desarrollo --}}
        @if (app()->environment('local'))
        <div style="margin-top: 2rem; padding: 1rem; background-color: #fff3cd; border-radius: 0.375rem; text-align: left;">
            <p style="font-size: 0.875rem; color: #856404; margin: 0;">
                <strong>Modo desarrollo:</strong> Revisa los logs en <code>storage/logs</code> para más detalles.
            </p>
        </div>
        @endif
    </div>
</div>
@endsection
