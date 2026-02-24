<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;
use Intervention\Image\Drivers\Gd\Driver;
use Intervention\Image\ImageManager;

class PerfilController extends Controller
{
    /**
     * Mostrar el perfil del usuario autenticado.
     */
    public function ver()
    {
        $usuario = Auth::user();

        return view('perfil.ver', compact('usuario'));
    }

    /**
     * Mostrar formulario de edición de perfil.
     */
    public function editar()
    {
        $usuario = Auth::user();

        return view('perfil.editar', compact('usuario'));
    }

    /**
     * Actualizar información del perfil.
     */
    public function actualizar(Request $request)
    {
        $usuario = Auth::user();

        $validated = $request->validate([
            'nombres' => 'required|string|max:100',
            'apellidos' => 'nullable|string|max:100',
            'correo_electronico' => 'required|email|max:255|unique:usuarios,correo_electronico,'.$usuario->id_usuario.',id_usuario',
            'telefono' => 'nullable|string|max:15',
            'biografia' => 'nullable|string|max:500',
            'foto_perfil' => 'nullable|image|mimes:jpeg,png,jpg,webp|max:2048',
        ]);

        // Actualizar datos básicos
        $usuario->nombres = $validated['nombres'];
        $usuario->apellidos = $validated['apellidos'];
        $usuario->correo_electronico = $validated['correo_electronico'];
        $usuario->telefono = $validated['telefono'];
        $usuario->biografia = $validated['biografia'];

        // Manejar subida de foto de perfil
        if ($request->hasFile('foto_perfil')) {
            // Eliminar foto anterior si existe
            if ($usuario->foto_perfil && Storage::disk('public')->exists($usuario->foto_perfil)) {
                Storage::disk('public')->delete($usuario->foto_perfil);
            }

            // Procesar nueva imagen
            $imagen = $request->file('foto_perfil');
            $nombreArchivo = 'perfil_'.$usuario->id_usuario.'_'.time().'.'.$imagen->getClientOriginalExtension();

            // Redimensionar y optimizar imagen usando ImageManager
            $manager = new ImageManager(new Driver);
            $imagenProcesada = $manager->read($imagen->getPathname())
                ->cover(400, 400) // Recortar a cuadrado 400x400
                ->encode(); // Codificar

            // Guardar en storage/app/public/perfiles
            $ruta = 'perfiles/'.$nombreArchivo;
            Storage::disk('public')->put($ruta, (string) $imagenProcesada);

            $usuario->foto_perfil = $ruta;
        }

        $usuario->save();

        return redirect()->route('perfil.ver')
            ->with('success', 'Perfil actualizado correctamente.');
    }

    /**
     * Suspender temporalmente la cuenta del usuario.
     */
    public function suspender(Request $request)
    {
        $usuario = Auth::user();

        $validated = $request->validate([
            'razon' => 'required|string|max:255',
        ]);

        $usuario->suspender($validated['razon']);

        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect('/')->with('info', 'Tu cuenta ha sido suspendida temporalmente.');
    }

    /**
     * Eliminar definitivamente la cuenta del usuario.
     * NOTA: Usa soft delete, no eliminación física.
     */
    public function eliminarDefinitivamente(Request $request)
    {
        $usuario = Auth::user();

        $validated = $request->validate([
            'password' => 'required|string',
            'confirmacion' => 'required|in:ELIMINAR',
        ]);

        // Verificar contraseña
        if (! Hash::check($validated['password'], $usuario->contraseña)) {
            return back()->withErrors(['password' => 'La contraseña es incorrecta.']);
        }

        // Eliminar foto de perfil si existe
        if ($usuario->foto_perfil && Storage::disk('public')->exists($usuario->foto_perfil)) {
            Storage::disk('public')->delete($usuario->foto_perfil);
        }

        // Soft delete - no eliminación física
        $usuario->delete();

        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect('/')->with('success', 'Tu cuenta ha sido eliminada permanentemente.');
    }

    /**
     * Reactivar cuenta suspendida.
     * Solo para admin o si el usuario contacta soporte.
     */
    public function reactivar(Request $request, $id)
    {
        // Este método lo usaría un admin
        $usuario = \App\Models\Usuario::findOrFail($id);
        $usuario->reactivar();

        return redirect()->back()->with('success', 'Cuenta reactivada correctamente.');
    }
}
