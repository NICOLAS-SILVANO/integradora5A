<?php

namespace App\Http\Controllers;

use App\Http\Requests\ActualizarPerfilSolicitud;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class PerfilControlador extends Controller
{
    /**
     * Mostrar el perfil del usuario.
     */
    public function ver(): View
    {
        return view('perfil.ver', [
            'usuario' => Auth::user(),
        ]);
    }

    /**
     * Mostrar el formulario para editar el perfil del usuario.
     */
    public function editar(): View
    {
        return view('perfil.editar', [
            'usuario' => Auth::user(),
        ]);
    }

    /**
     * Actualizar la información del perfil del usuario.
     */
    public function actualizar(ActualizarPerfilSolicitud $solicitud): RedirectResponse
    {
        $usuario = Auth::user();

        $usuario->update($solicitud->validated());

        return redirect()
            ->route('perfil.editar')
            ->with('exito', 'Perfil actualizado exitosamente.');
    }

    /**
     * Suspender la cuenta del usuario.
     */
    public function suspender(Request $solicitud): RedirectResponse
    {
        $usuario = Auth::user();

        // Suspender la cuenta
        $usuario->suspender();

        // Programar eliminación en 3 meses
        $usuario->delete();

        // Cerrar sesión
        Auth::logout();
        $solicitud->session()->invalidate();
        $solicitud->session()->regenerateToken();

        return redirect()
            ->route('inicio')
            ->with('info', 'Tu cuenta ha sido suspendida y será eliminada en 3 meses. Puedes reactivarla contactando soporte.');
    }
}
