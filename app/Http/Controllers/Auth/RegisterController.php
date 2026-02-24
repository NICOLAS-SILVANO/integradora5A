<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Http\Requests\RegistroSolicitud;
use App\Models\Usuario;
use Illuminate\Auth\Events\Registered;
use Illuminate\Foundation\Auth\RegistersUsers;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class RegisterController extends Controller
{
    /*
    |--------------------------------------------------------------------------
    | Register Controller
    |--------------------------------------------------------------------------
    |
    | This controller handles the registration of new users as well as their
    | validation and creation. By default this controller uses a trait to
    | provide this functionality without requiring any additional code.
    |
    */

    use RegistersUsers;

    /**
     * Where to redirect users after registration.
     *
     * @var string
     */
    protected $redirectTo = '/inicio';

    /**
     * Vista a mostrar para el registro.
     *
     * @return string
     */
    public function showRegistrationForm()
    {
        return view('auth.registro');
    }

    /**
     * Create a new controller instance.
     *
     * @return void
     */
    public function __construct()
    {
        $this->middleware('guest');
    }

    /**
     * Handle a registration request for the application.
     *
     * @return \Illuminate\Http\RedirectResponse
     */
    public function register(RegistroSolicitud $solicitud)
    {
        $datos = $solicitud->validated();

        // Manejar subida de foto de perfil
        if ($solicitud->hasFile('foto_perfil')) {
            $ruta = $solicitud->file('foto_perfil')->store('fotos_perfil', 'public');
            $datos['foto_perfil'] = $ruta;
        }

        $datos['contraseña'] = Hash::make($datos['contraseña']);
        $datos['terminos_aceptados'] = true;
        $datos['terminos_aceptados_en'] = now();

        $usuario = Usuario::create($datos);

        event(new Registered($usuario));

        Auth::login($usuario);

        return redirect($this->redirectPath());
    }
}
