<?php

namespace App\Http\Controllers;

use Illuminate\View\View;

class LegalController extends Controller
{
    /**
     * Mostrar página de Términos y Condiciones.
     */
    public function terminos(): View
    {
        return view('legal.terminos', [
            'title' => 'Términos y Condiciones',
        ]);
    }

    /**
     * Mostrar página de Política de Privacidad.
     */
    public function privacidad(): View
    {
        return view('legal.privacidad', [
            'title' => 'Política de Privacidad',
        ]);
    }

    /**
     * Mostrar página de Política de Cookies.
     */
    public function cookies(): View
    {
        return view('legal.cookies', [
            'title' => 'Política de Cookies',
        ]);
    }

    /**
     * Mostrar página de Aviso Legal.
     */
    public function avisoLegal(): View
    {
        return view('legal.aviso-legal', [
            'title' => 'Aviso Legal',
        ]);
    }
}
