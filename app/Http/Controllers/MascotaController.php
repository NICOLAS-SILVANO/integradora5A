<?php

namespace App\Http\Controllers;

use App\Models\Mascota;
use App\Models\ReportePerdida;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use Intervention\Image\Drivers\Gd\Driver;
use Intervention\Image\ImageManager;

class MascotaController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $mascotas = Mascota::where('usuario_id', Auth::user()->id_usuario)
            ->latest()
            ->get();

        return view('mascotas.index', compact('mascotas'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('mascotas.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'nombre' => 'required|string|max:100',
            'especie' => 'required|in:perro,gato,otro',
            'raza' => 'nullable|string|max:100',
            'color_primario' => 'required|string|max:50',
            'color_secundario' => 'nullable|string|max:50',
            'sexo' => 'required|in:macho,hembra,desconocido',
            'edad' => 'nullable|in:cachorro,joven,adulto,senior',
            'tamaño' => 'nullable|in:pequeno,mediano,grande',
            'descripcion' => 'nullable|string|max:1000',
            'foto_principal' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:5120', // 5MB
        ]);

        // Agregar el ID del usuario autenticado y estado inicial
        $validated['usuario_id'] = Auth::user()->id_usuario;
        $validated['estado_actual'] = 'registrada';

        // Procesar la foto si se subió
        if ($request->hasFile('foto_principal')) {
            $imagen = $request->file('foto_principal');

            // Crear un nombre único para la imagen
            $nombreArchivo = 'mascota_'.uniqid().'.jpg';

            // Procesar y redimensionar la imagen usando ImageManager
            $manager = new ImageManager(new Driver);
            $imagenProcesada = $manager->read($imagen->getPathname())
                ->cover(800, 400) // Formato rectangular 800x400 (2:1)
                ->encode(new \Intervention\Image\Encoders\JpegEncoder(quality: 85));

            // Guardar en storage/app/public/mascotas/
            Storage::disk('public')->put('mascotas/'.$nombreArchivo, (string) $imagenProcesada);

            $validated['foto_principal'] = 'mascotas/'.$nombreArchivo;
        }

        Mascota::create($validated);

        return redirect()->route('mascotas.index')
            ->with('success', 'Mascota registrada exitosamente');
    }

    /**
     * Display the specified resource.
     */
    public function show(Mascota $mascota)
    {
        // Verificar que la mascota pertenece al usuario
        if ($mascota->usuario_id !== Auth::user()->id_usuario) {
            abort(403, 'No autorizado');
        }

        return view('mascotas.show', compact('mascota'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Mascota $mascota)
    {
        // Verificar que la mascota pertenece al usuario
        if ($mascota->usuario_id !== Auth::user()->id_usuario) {
            abort(403, 'No autorizado');
        }

        return view('mascotas.edit', compact('mascota'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Mascota $mascota)
    {
        // Verificar que la mascota pertenece al usuario
        if ($mascota->usuario_id !== Auth::user()->id_usuario) {
            abort(403, 'No autorizado');
        }

        $validated = $request->validate([
            'nombre' => 'required|string|max:100',
            'especie' => 'required|in:perro,gato,otro',
            'raza' => 'nullable|string|max:100',
            'color_primario' => 'required|string|max:50',
            'color_secundario' => 'nullable|string|max:50',
            'sexo' => 'required|in:macho,hembra,desconocido',
            'edad' => 'nullable|in:cachorro,joven,adulto,senior',
            'tamaño' => 'nullable|in:pequeno,mediano,grande',
            'descripcion' => 'nullable|string|max:1000',
            'foto_principal' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:5120',
        ]);

        // Procesar nueva foto si se subió
        if ($request->hasFile('foto_principal')) {
            // Eliminar foto anterior si existe
            if ($mascota->foto_principal) {
                Storage::disk('public')->delete($mascota->foto_principal);
            }

            $imagen = $request->file('foto_principal');
            $nombreArchivo = 'mascota_'.uniqid().'.jpg';

            $manager = new ImageManager(new Driver);
            $imagenProcesada = $manager->read($imagen->getPathname())
                ->cover(800, 400)
                ->encode(new \Intervention\Image\Encoders\JpegEncoder(quality: 85));

            Storage::disk('public')->put('mascotas/'.$nombreArchivo, (string) $imagenProcesada);

            $validated['foto_principal'] = 'mascotas/'.$nombreArchivo;
        }

        $mascota->update($validated);

        return redirect()->route('mascotas.show', $mascota)
            ->with('success', 'Mascota actualizada exitosamente');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Mascota $mascota)
    {
        // Verificar que la mascota pertenece al usuario
        if ($mascota->usuario_id !== Auth::user()->id_usuario) {
            abort(403, 'No autorizado');
        }

        // Eliminar foto si existe
        if ($mascota->foto_principal) {
            Storage::disk('public')->delete($mascota->foto_principal);
        }

        $mascota->delete();

        return redirect()->route('mascotas.index')
            ->with('success', 'Mascota eliminada exitosamente');
    }

    /**
     * Mostrar formulario para reportar mascota como perdida
     */
    public function formularioReportePerdida(Mascota $mascota)
    {
        // Verificar que la mascota pertenece al usuario
        if ($mascota->usuario_id !== Auth::user()->id_usuario) {
            abort(403, 'No autorizado');
        }

        // Verificar que la mascota no esté ya reportada públicamente
        if ($mascota->reporteActivo()) {
            return redirect()->route('mascotas.index')
                ->with('error', 'Esta mascota ya fue reportada como perdida');
        }

        return view('mascotas.reportar-perdida', compact('mascota'));
    }

    /**
     * Procesar el reporte de mascota perdida
     */
    public function procesarReportePerdida(Request $request, Mascota $mascota)
    {
        // Verificar que la mascota pertenece al usuario
        if ($mascota->usuario_id !== Auth::user()->id_usuario) {
            abort(403, 'No autorizado');
        }

        $validated = $request->validate([
            'descripcion_momento' => 'required|string|max:1000',
            'ultima_ubicacion_vista' => 'required|string|max:255',
            'latitud' => 'required|numeric|between:-90,90',
            'longitud' => 'required|numeric|between:-180,180',
            'ciudad' => 'required|string|max:100',
            'estado' => 'required|string|max:100',
            'fecha_perdida' => 'required|date|before_or_equal:today',
            'telefono_contacto_emergencia' => 'required|string|max:20',
            'email_contacto_emergencia' => 'required|email|max:255',
            'recompensa' => 'nullable|numeric|min:0',
            'metodo_pago_recompensa' => 'nullable|string|max:500',
            'fotos' => 'nullable|array|max:5',
            'fotos.*' => 'image|mimes:jpeg,jpg,png|max:5120',
        ]);

        // Crear el reporte de pérdida
        $reporte = ReportePerdida::create([
            'mascota_id' => $mascota->id,
            'usuario_id' => Auth::user()->id_usuario,
            'descripcion_momento' => $validated['descripcion_momento'],
            'ultima_ubicacion_vista' => $validated['ultima_ubicacion_vista'],
            'latitud' => $validated['latitud'],
            'longitud' => $validated['longitud'],
            'ciudad' => $validated['ciudad'],
            'estado' => $validated['estado'],
            'fecha_perdida' => $validated['fecha_perdida'],
            'telefono_contacto_emergencia' => $validated['telefono_contacto_emergencia'],
            'email_contacto_emergencia' => $validated['email_contacto_emergencia'],
            'ofrece_recompensa' => ($validated['recompensa'] ?? 0) > 0,
            'monto_recompensa' => $validated['recompensa'] ?? 0,
            'metodo_pago_recompensa' => $validated['metodo_pago_recompensa'] ?? null,
            'es_publico' => true,
            'estado_reporte' => 'activo',
        ]);

        // Marcar la mascota como perdida
        $mascota->marcarComoPerdida();

        // Procesar y guardar fotos adicionales si existen
        if ($request->hasFile('fotos')) {
            foreach ($request->file('fotos') as $index => $foto) {
                // Generar nombre único para la foto
                $nombreArchivo = 'reporte_'.$reporte->id.'_foto_'.($index + 1).'_'.time().'.'.$foto->getClientOriginalExtension();

                // Guardar la foto en storage/app/public/reportes
                $rutaFoto = $foto->storeAs('reportes', $nombreArchivo, 'public');

                // Crear registro en la tabla fotos_reportes_perdidas
                $reporte->fotos()->create([
                    'ruta_foto' => $rutaFoto,
                    'descripcion_foto' => 'Foto adicional '.($index + 1).' del reporte',
                ]);
            }
        }

        return redirect()->route('mascotas.index')
            ->with('success', '¡Reporte de pérdida publicado! Tu mascota ahora es visible públicamente.');
    }

    /**
     * Marcar mascota como recuperada
     */
    public function marcarRecuperada(Mascota $mascota)
    {
        // Verificar que la mascota pertenece al usuario
        if ($mascota->usuario_id !== Auth::user()->id_usuario) {
            abort(403, 'No autorizado');
        }

        // Verificar que la mascota está perdida
        if (! $mascota->estaPerdida()) {
            return redirect()->route('mascotas.index')
                ->with('error', 'Esta mascota no está reportada como perdida.');
        }

        // Marcar como recuperada
        $mascota->marcarComoRegistrada();

        // Cerrar reporte activo si existe
        $reporteActivo = $mascota->reporteActivo();
        if ($reporteActivo) {
            $reporteActivo->update([
                'estado_reporte' => 'resuelto',
                'fecha_resolucion' => now(),
                'descripcion_resolucion' => 'Mascota recuperada por su dueño',
            ]);
        }

        return redirect()->route('mascotas.index')
            ->with('success', '¡Excelente noticia! Tu mascota ha sido marcada como recuperada.');
    }
}
