<?php
namespace App\Http\Controllers;

use App\Http\Controllers\BaseController;
use Inertia\Inertia;
use App\Models\Abono;
use App\Models\Deuda;
use App\Models\Garantia;
use App\Models\MaterialKata;
use App\Models\Pedido;
use App\Models\Presupuesto;
use App\Models\User;
use App\Models\Vale;

use Illuminate\Support\Facades\DB;

class DashboardController extends BaseController
{

    public function index()
    {

        $counts = Vale::select('estado_vale', DB::raw('COUNT(*) total'))
        ->groupBy('estado_vale')
        ->pluck('total', 'estado_vale');
        $vales = [
            'activos'  => (int) ($counts['activo']  ?? 0),
            'vencidos' => (int) ($counts['vencido'] ?? 0),
            'usados'   => (int) ($counts['usado']   ?? 0),
        ];

      
        $counts = Deuda::select('estado_deuda', DB::raw('COUNT(*) total'))
        ->groupBy('estado_deuda')
        ->pluck('total', 'estado_deuda');
        $deudas = [
            'activas'  => (int) ($counts['activa']  ?? 0),
            'pendientes' => (int) ($counts['pendiente'] ?? 0),
            'vencidas'   => (int) ($counts['vencida']   ?? 0),
        ];

        $presupuestos = Presupuesto::all()->count();
        
        $counts = Garantia::select('estado_garantia', DB::raw('COUNT(*) total'))
        ->groupBy('estado_garantia')
        ->pluck('total', 'estado_garantia');
        $garantias = [
            'completadas'  => (int) ($counts['completada']  ?? 0),
            'pendientes' => (int) ($counts['pendiente'] ?? 0),
            'rechazadas'   => (int) ($counts['rechazada']   ?? 0),
        ];

        $counts = Pedido::select('confirmado', DB::raw('COUNT(*) total'))
        ->groupBy('confirmado')
        ->pluck('total', 'confirmado');
        $pedidos = [
            'confirmados'  => isset($counts['1']) ? (int) $counts['1'] : 0,
            'no_confirmados' => isset($counts['0']) ? (int) $counts['0'] : 0,
        ];

        $counts = Abono::select('estado', DB::raw('COUNT(*) total'))
        ->groupBy('estado')
        ->pluck('total', 'estado');
        $abonos = [
            'confirmados'  => isset($counts['1']) ? (int) $counts['1'] : 0,
            'pendientes' => isset($counts['0']) ? (int) $counts['0'] : 0,
        ];

        $counts = MaterialKata::select('confirmado', DB::raw('COUNT(*) total'))
        ->groupBy('confirmado')
        ->pluck('total', 'confirmado');
        $materiales = [
            'confirmados'  => isset($counts['1']) ? (int) $counts['1'] : 0,
            'no_confirmados' => isset($counts['0']) ? (int) $counts['0'] : 0,
        ];

        $counts = User::select('tipo_perfil', DB::raw('COUNT(*) total'))
        ->groupBy('tipo_perfil')
        ->pluck('total', 'tipo_perfil');
        $usuarios = [
            'users'  => (int) ($counts['user']  ?? 0),
            'admins' => (int) ($counts['admin'] ?? 0),
        ];

        $props_front = [
            'vales' => $vales,
            'deudas' => $deudas,
            'presupuestos' => $presupuestos,
            'garantias' => $garantias,
            'pedidos' => $pedidos,
            'abonos' => $abonos,
            'materiales' => $materiales,
            'usuarios' => $usuarios,
        ];

        ///
        return $this->inertia('Administrador/Dashboard', 
        [
            'stats' => $props_front
        ]);
    }
}
