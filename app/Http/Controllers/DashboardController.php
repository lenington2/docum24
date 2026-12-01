<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Proyecto;
use App\Models\Documento;
use App\Models\Categoria;
use App\Models\Tipologia;
use App\Models\UserConnection;
use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    public function stats(Request $request)
    {
        $user = $request->user();
        $teamId = $user->current_team_id;

        // Proyectos
        $proyectos = Proyecto::where('user_id', $user->id)
            ->when($teamId, fn($q) => $q->where('team_id', $teamId))
            ->get();

        $totalProyectos = $proyectos->count();
        $proyectoIds = $proyectos->pluck('id');

        // Documentos
        $totalDocumentos = Documento::whereIn('proyecto_id', $proyectoIds)->count();
        
        // Documentos por mes (últimos 6 meses)
        $docsPorMes = Documento::whereIn('proyecto_id', $proyectoIds)
            ->where('created_at', '>=', now()->subMonths(6))
            ->selectRaw("DATE_FORMAT(created_at, '%Y-%m') as mes, COUNT(*) as total")
            ->groupBy('mes')
            ->orderBy('mes')
            ->get();

        // Categorías
        $totalCategorias = Categoria::whereIn('proyecto_id', $proyectoIds)->count();

        // Tipologías  
        $totalTipologias = Tipologia::whereIn('proyecto_id', $proyectoIds)->count();

        // Documentos por tipo MIME
        $docsPorTipo = Documento::whereIn('proyecto_id', $proyectoIds)
            ->selectRaw("
                CASE 
                    WHEN mime_type LIKE '%pdf%' THEN 'PDF'
                    WHEN mime_type LIKE '%image%' THEN 'Immagini'
                    WHEN mime_type LIKE '%word%' OR mime_type LIKE '%document%' THEN 'Word'
                    WHEN mime_type LIKE '%excel%' OR mime_type LIKE '%spreadsheet%' THEN 'Excel'
                    ELSE 'Altro'
                END as tipo,
                COUNT(*) as total
            ")
            ->groupBy('tipo')
            ->get();

        // Top 5 proyectos por documentos
        $topProyectos = Proyecto::where('user_id', $user->id)
            ->when($teamId, fn($q) => $q->where('team_id', $teamId))
            ->withCount('documentos')
            ->orderByDesc('documentos_count')
            ->limit(5)
            ->get()
            ->map(fn($p) => ['id' => $p->id, 'nombre' => $p->nombre, 'docs' => $p->documentos_count]);

        // Último proyecto abierto
        $ultimoProyecto = Proyecto::where('user_id', $user->id)
            ->when($teamId, fn($q) => $q->where('team_id', $teamId))
            ->orderByDesc('updated_at')
            ->first();

        // Conexiones activas
        $conexiones = UserConnection::where('user_id', $user->id)
            ->where('active', true)
            ->pluck('provider')
            ->toArray();

        // Scadenze prossime (próximos 30 días)
        $scadenze = Documento::whereIn('proyecto_id', $proyectoIds)
            ->whereNotNull('fecha_scadenza')
            ->where('fecha_scadenza', '>=', now())
            ->where('fecha_scadenza', '<=', now()->addDays(30))
            ->orderBy('fecha_scadenza')
            ->limit(5)
            ->get(['id', 'nombre', 'fecha_scadenza', 'proyecto_id']);

        // Actividad reciente (últimos 7 días)
        $actividadReciente = Documento::whereIn('proyecto_id', $proyectoIds)
            ->where('created_at', '>=', now()->subDays(7))
            ->count();

        // Almacenamiento usado
        $storageUsed = Documento::whereIn('proyecto_id', $proyectoIds)
            ->sum('tamano');

        // Tokens usage
        $tokens = null;
        if ($user->plan_tokens) {
            $tokens = [
                'used' => $user->tokens_used ?? 0,
                'total' => $user->plan_tokens,
                'percent' => $user->plan_tokens > 0 
                    ? round(($user->tokens_used ?? 0) / $user->plan_tokens * 100, 1) 
                    : 0,
            ];
        }

        return response()->json([
            'totalProyectos' => $totalProyectos,
            'totalDocumentos' => $totalDocumentos,
            'totalCategorias' => $totalCategorias,
            'totalTipologias' => $totalTipologias,
            'docsPorMes' => $docsPorMes,
            'docsPorTipo' => $docsPorTipo,
            'topProyectos' => $topProyectos,
            'ultimoProyecto' => $ultimoProyecto ? [
                'id' => $ultimoProyecto->id,
                'nombre' => $ultimoProyecto->nombre,
                'updated_at' => $ultimoProyecto->updated_at,
            ] : null,
            'conexiones' => $conexiones,
            'scadenze' => $scadenze,
            'actividadReciente' => $actividadReciente,
            'storageUsed' => $storageUsed,
            'tokens' => $tokens,
        ]);
    }
}
