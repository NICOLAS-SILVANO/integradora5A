<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\Usuario;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;
use Laravel\Socialite\Facades\Socialite;

class FacebookController extends Controller
{
    /**
     * reidirecciona a Facebook para que inicie la autenticación
     */
    public function redirectToFacebook()
    {
        return Socialite::driver('facebook')->redirect();
    }

    /**
     * aqui recibe los datos de facebook
     */
    public function handleFacebookCallback()
    {
        try {
            // aqui obtenemos los datos del usuario desde Facebook
            $userFacebook = Socialite::driver('facebook')->stateless()->user();

            // Guarda los datos en el log
            Log::info('Facebook OAuth callback', [
                'email' => $userFacebook->email,
                'name' => $userFacebook->name,
                'id' => $userFacebook->id,
            ]);

            try {
                // Buscar un usuario existente por correo electrónico o crear uno nuevo
                $usuario = Usuario::updateOrCreate([
                    'correo_electronico' => $userFacebook->email, // Buscamos por email
                ], [
                    // si no lo encontramos, lo creamos
                    'nombres' => $userFacebook->name,
                    'id_facebook' => $userFacebook->id,
                    'avatar_url' => $userFacebook->avatar ?? null, // Si tiene foto, genial. Si no, pues null
                ]);

                Log::info('User created/updated', ['user_id' => $usuario->id_usuario]);
            } catch (\Exception $e) {
                // Error al crear o actualizar el usuario
                Log::error('Error creating user', ['error' => $e->getMessage()]);
                throw $e;
            }

            try {
                // Logueamos al usuario
                Auth::login($usuario, true);

                // Actualizar ultimo_acceso
                $usuario->update(['ultimo_acceso' => now()]);

                Log::info('Auth::login called', ['authenticated' => Auth::check()]);
            } catch (\Exception $e) {
                // Error al loguear al usuario
                Log::error('Error in Auth::login', ['error' => $e->getMessage()]);
                throw $e;
            }

            try {
                // Regenerar la sesión para evitar fijación de sesión
                request()->session()->regenerate();
                Log::info('Session regenerated');
            } catch (\Exception $e) {
                Log::error('Error regenerating session', ['error' => $e->getMessage()]);
                throw $e;
            }

            // Todo bien, todo correcto. Lo mandamos a home
            Log::info('Redirecting to home', ['user_id' => $usuario->id_usuario, 'authenticated' => Auth::check()]);

            return redirect()->route('inicio');
        } catch (\Laravel\Socialite\Two\InvalidStateException $e) {
            // Si pasó un error de autenticación, mandamos al usuario al login
            return redirect('/auth/facebook')
                ->with('error', 'Hubo un problema con la autenticación. Por favor, intenta de nuevo.');
        } catch (\Exception $e) {
            // Si pasó cualquier otro error, mandamos al usuario al login con el mensaje
            return redirect('/login')
                ->with('error', 'Error al autenticar con Facebook: '.$e->getMessage());
        }
    }
}
