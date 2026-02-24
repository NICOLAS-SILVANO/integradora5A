<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class PerfilComercialController extends Controller
{
    /**
     * Constructor - protege todas las rutas con autenticación
     */
    public function __construct()
    {
        $this->middleware('auth');
    }

    /**
     * Muestra la página de información para actualizar a perfil comercial
     */
    public function mostrarActualizacion()
    {
        $usuario = Auth::user();

        return view('perfil-comercial.actualizar', compact('usuario'));
    }

    /**
     * Procesa la solicitud de actualización a perfil comercial
     */
    public function procesarActualizacion(Request $request)
    {
        // TODO: Implementar lógica de pago y actualización
        // Por ahora solo redirige con mensaje

        return redirect()->route('perfil.ver')
            ->with('info', 'La funcionalidad de pago estará disponible próximamente.');
    }
}
