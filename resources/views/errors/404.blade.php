{{--
    Vista de Error 404 - Página No Encontrada
    Se muestra cuando el usuario intenta acceder a una ruta que no existe
--}}
@extends('layouts.app')

@section('title', 'Página no encontrada')

@section('content')
<div class="error-container" style="min-height: 80vh; display: flex; align-items: center; justify-content: center; text-align: center; padding: 2rem;">
    <div class="error-content" style="max-width: 600px;">
        <div style="font-size: 8rem; font-weight: bold; color: #e3342f; margin-bottom: 1rem;">
            404
        </div>
        <h1 style="font-size: 2rem; font-weight: 600; margin-bottom: 1rem; color: #2d3748;">
            Página no encontrada
        </h1>
        <p style="font-size: 1.125rem; color: #718096; margin-bottom: 2rem;">
            Lo sentimos, la página que buscas no existe o ha sido movida.
        </p>
        <div style="display: flex; gap: 1rem; justify-content: center; flex-wrap: wrap;">
            <a href="{{ url('/') }}" 
               style="display: inline-block; padding: 0.75rem 1.5rem; background-color: #3490dc; color: white; border-radius: 0.375rem; text-decoration: none; font-weight: 500; transition: background-color 0.15s;">
                Volver al inicio
            </a>
            @auth
            <a href="{{ route('home') }}" 
               style="display: inline-block; padding: 0.75rem 1.5rem; background-color: #6c757d; color: white; border-radius: 0.375rem; text-decoration: none; font-weight: 500; transition: background-color 0.15s;">
                Ir al dashboard
            </a>
            @endauth
        </div>
    </div>
</div>
@endsection
