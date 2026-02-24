<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Resources\AvistamientoResource;
use App\Models\Avistamiento;
use App\Models\ReportePerdida;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;
use Illuminate\Support\Facades\Validator;

class AvistamientoApiController extends Controller
{
    /**
     * Registrar un nuevo avistamiento de mascota perdida
     */
    public function store(Request $request): JsonResponse
    {
        $validator = Validator::make($request->all(), [
            'reporte_perdida_id' => 'required|exists:reportes_perdidas,id',
            'nombre_reportante' => 'required|string|max:100',
            'telefono_reportante' => 'required|string|max:20',
            'fecha_avistamiento' => 'required|date|before_or_equal:today',
            'hora_aproximada' => 'nullable|date_format:H:i',
            'ubicacion_avistamiento' => 'required|string|max:500',
            'latitud' => 'required|numeric|between:-90,90',
            'longitud' => 'required|numeric|between:-180,180',
            'descripcion_avistamiento' => 'required|string|max:1000',
            'foto_avistamiento' => 'nullable|image|mimes:jpeg,jpg,png|max:5120', // 5MB
        ], [
            'reporte_perdida_id.required' => 'El ID del reporte es requerido',
            'reporte_perdida_id.exists' => 'El reporte no existe',
            'nombre_reportante.required' => 'El nombre es requerido',
            'telefono_reportante.required' => 'El teléfono es requerido',
            'fecha_avistamiento.required' => 'La fecha del avistamiento es requerida',
            'fecha_avistamiento.before_or_equal' => 'La fecha no puede ser futura',
            'ubicacion_avistamiento.required' => 'La ubicación es requerida',
            'latitud.required' => 'La latitud es requerida',
            'longitud.required' => 'La longitud es requerida',
            'descripcion_avistamiento.required' => 'La descripción es requerida',
            'foto_avistamiento.image' => 'El archivo debe ser una imagen',
            'foto_avistamiento.max' => 'La imagen no debe pesar más de 5MB',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'errors' => $validator->errors(),
            ], 422);
        }

        // Verificar que el reporte esté activo
        $reporte = ReportePerdida::findOrFail($request->reporte_perdida_id);
        if ($reporte->estado_reporte !== 'activo') {
            return response()->json([
                'success' => false,
                'message' => 'Este reporte ya no está activo',
            ], 400);
        }

        $data = $validator->validated();
        $data['verificado'] = false; // Los avistamientos se verifican manualmente

        // Manejar la foto si existe
        if ($request->hasFile('foto_avistamiento')) {
            $foto = $request->file('foto_avistamiento');
            $nombreArchivo = time().'_'.uniqid().'.'.$foto->getClientOriginalExtension();
            $ruta = $foto->storeAs('avistamientos', $nombreArchivo, 'public');
            $data['foto_avistamiento'] = $ruta;
        }

        $avistamiento = Avistamiento::create($data);

        return response()->json([
            'success' => true,
            'message' => 'Avistamiento registrado exitosamente. Será verificado por el dueño.',
            'data' => new AvistamientoResource($avistamiento),
        ], 201);
    }

    /**
     * Listar avistamientos de un reporte específico
     */
    public function byReporte(string $reporteId): AnonymousResourceCollection|JsonResponse
    {
        $reporte = ReportePerdida::where('es_publico', true)
            ->findOrFail($reporteId);

        $avistamientos = Avistamiento::where('reporte_perdida_id', $reporteId)
            ->where('verificado', true)
            ->latest('fecha_avistamiento')
            ->latest('created_at')
            ->paginate(20);

        return AvistamientoResource::collection($avistamientos);
    }
}
