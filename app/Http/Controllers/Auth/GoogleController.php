<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\Usuario;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;
use Laravel\Socialite\Facades\Socialite;

class GoogleController extends Controller
{
    /**
     * Paso 1: Redirección.
     * Envía al usuario a la página de inicio de sesión de Google.
     */
    public function redirectToGoogle()
    {
        return Socialite::driver('google')->redirect();
    }

    /**
     * Paso 2: Callback (Respuesta).
     * Recibe los datos que Google envía de vuelta tras el inicio de sesión.
     */
    public function handleGoogleCallback()
    {
        try {

            $userGoogle = Socialite::driver('google')->stateless()->user();

            Log::info('Google OAuth callback', [
                'email' => $userGoogle->email,
                'name' => $userGoogle->name,
                'id' => $userGoogle->id,
            ]);

            try {
                // Lógica de "Registro o Login":
                // 1. Busca si ya existe un usuario con ese email.
                // 2. Si existe, actualiza su nombre, ID de Google y avatar.
                // 3. Si NO existe, crea un nuevo registro en la base de datos.
                $usuario = Usuario::updateOrCreate([
                    'correo_electronico' => $userGoogle->email,
                ], [
                    'nombres' => $userGoogle->name,
                    'id_google' => $userGoogle->id,
                    'avatar_url' => $userGoogle->avatar,
                ]);

                Log::info('User created/updated', ['user_id' => $usuario->id_usuario]);
            } catch (\Exception $e) {
                Log::error('Error creating user', ['error' => $e->getMessage()]);
                throw $e;
            }

            try {
                // Inicia la sesión manualmente para el usuario encontrado/creado
                Auth::login($usuario, true);

                // Actualizar ultimo_acceso
                $usuario->update(['ultimo_acceso' => now()]);

                Log::info('Auth::login called', ['authenticated' => Auth::check()]);
            } catch (\Exception $e) {
                Log::error('Error in Auth::login', ['error' => $e->getMessage()]);
                throw $e;
            }

            try {
                request()->session()->regenerate();
                Log::info('Session regenerated');
            } catch (\Exception $e) {
                Log::error('Error regenerating session', ['error' => $e->getMessage()]);
                throw $e;
            }

            Log::info('Redirecting to home', ['user_id' => $usuario->id_usuario, 'authenticated' => Auth::check()]);

            return redirect()->route('inicio');
        } catch (\Laravel\Socialite\Two\InvalidStateException $e) {
            return redirect('/auth/google')
                ->with('error', 'Hubo un problema con la autenticación. Por favor, intenta de nuevo.');
        } catch (\Exception $e) {
            return redirect('/login')
                ->with('error', 'Error al autenticar con Google: '.$e->getMessage());
        }
    }
}
