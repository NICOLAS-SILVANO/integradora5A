<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Resources\ReporteResource;
use App\Models\ReportePerdida;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;

class ReporteApiController extends Controller
{
    /**
     * Listar reportes de mascotas perdidas activos y públicos
     *
     * Parámetros de consulta opcionales:
     * - tipo: perro, gato, otro
     * - latitud y longitud: para búsqueda por proximidad
     * - radio: en kilómetros (default: 10)
     * - search: buscar por nombre, raza, ubicación
     * - page: número de página
     * - per_page: resultados por página (default: 15, max: 50)
     */
    public function index(Request $request): AnonymousResourceCollection
    {
        $query = ReportePerdida::with(['mascota', 'fotos'])
            ->where('es_publico', true)
            ->where('estado_reporte', 'activo')
            ->withCount('avistamientos');

        // Filtrar por tipo de mascota
        if ($request->filled('tipo')) {
            $query->whereHas('mascota', function ($q) use ($request) {
                $q->where('especie', $request->tipo);
            });
        }

        // Búsqueda por texto (nombre, raza, ubicación)
        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('ubicacion_perdida', 'like', "%{$search}%")
                    ->orWhereHas('mascota', function ($subQ) use ($search) {
                        $subQ->where('nombre', 'like', "%{$search}%")
                            ->orWhere('raza', 'like', "%{$search}%");
                    });
            });
        }

        // Búsqueda por proximidad geográfica
        if ($request->filled('latitud') && $request->filled('longitud')) {
            $lat = $request->latitud;
            $lng = $request->longitud;
            $radio = $request->input('radio', 10); // Radio en km

            // Fórmula Haversine para calcular distancia
            $query->selectRaw('*, 
                (6371 * acos(cos(radians(?)) 
                * cos(radians(latitud)) 
                * cos(radians(longitud) - radians(?)) 
                + sin(radians(?)) 
                * sin(radians(latitud)))) AS distancia',
                [$lat, $lng, $lat]
            )
                ->having('distancia', '<=', $radio)
                ->orderBy('distancia');
        } else {
            // Ordenar por más recientes si no hay filtro geográfico
            $query->latest('created_at');
        }

        $perPage = min($request->input('per_page', 15), 50);

        return ReporteResource::collection(
            $query->paginate($perPage)
        );
    }

    /**
     * Obtener detalle completo de un reporte específico
     */
    public function show(string $id): ReporteResource|JsonResponse
    {
        $reporte = ReportePerdida::with([
            'mascota',
            'fotos',
            'usuario',
            'avistamientos' => function ($query) {
                $query->where('verificado', true)
                    ->latest()
                    ->limit(5);
            },
        ])
            ->where('es_publico', true)
            ->findOrFail($id);

        return new ReporteResource($reporte);
    }
}
