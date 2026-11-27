<?php

namespace App\Http\Controllers;

use App\Models\GestorPasswords;
use App\Models\Pedido;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;

class PedidoController extends BaseController
{
    protected $proveedoresArray = [];
    public function __construct()
    {
        $this->proveedoresArray = Cache::remember(
            'proveedores:nombres', 600,
            fn () => GestorPasswords::orderBy('nombre_proveedor')
                    ->pluck('nombre_proveedor')
                    ->all() // mejor que toArray() para pluck
        );
    }

    
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $pedidosData = $this->pedidosPendientes()
            ->orderBy('id', 'desc')
            ->with('user')
            ->get();

        return $this->inertia('Pedidos/Index', [
            'pedidosData' => $pedidosData,
            'proveedores' => $this->proveedoresArray,
            'tiendas' => Pedido::TIENDAS,
            'contadoresPedidos' => $this->contadoresPedidos(['pendientes' => $pedidosData->count()]),
        ], true);
    }

    public function IndexAlmacen()
    {
        $pedidos = $this->pedidosEnAlmacen()
            ->when(Schema::hasColumn('pedidos', 'recibido_almacen_at'),
                fn (Builder $consulta) => $consulta->orderByDesc('recibido_almacen_at'))
            ->orderByDesc('id')
            ->with('user')
            ->get();

        return $this->inertia('Pedidos/ConfirmadosAlmacen', [
            'pedidosData' => $pedidos,
            'tiendas' => Pedido::TIENDAS,
            'contadoresPedidos' => $this->contadoresPedidos(['almacen' => $pedidos->count()]),
        ], true);
    }

    private function pedidosPendientes(): Builder
    {
        return Pedido::where('created_at', '>=', now()->subMonths(3))
            ->where(fn ($query) => $query->where('confirmado', 0)->orWhereNull('confirmado'));
    }

    private function pedidosEnAlmacen(): Builder
    {
        return Pedido::where('confirmado', 1);
    }

    private function pedidosRecibidosRecientes(): Builder
    {
        $desde = now()->subMonths(3);

        $consulta = Pedido::where('confirmado', 2);
        if (! Schema::hasColumn('pedidos', 'recibido_tienda_at')) {
            return $consulta->where('created_at', '>=', $desde);
        }

        return $consulta->orderByDesc('recibido_tienda_at')
            ->where(fn ($query) => $query->where('recibido_tienda_at', '>=', $desde)
                ->orWhere(fn ($historicos) => $historicos->whereNull('recibido_tienda_at')->where('created_at', '>=', $desde)));
    }

    private function contadoresPedidos(array $totales = []): array
    {
        return [
            'pendientes' => $totales['pendientes'] ?? $this->pedidosPendientes()->count(),
            'almacen' => $totales['almacen'] ?? $this->pedidosEnAlmacen()->count(),
            'tienda' => $totales['tienda'] ?? $this->pedidosRecibidosRecientes()->count(),
        ];
    }


    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $datos = $this->validarPedido($request);
        $datos['precio_final'] = $this->calcularPrecioFinal($datos['referencias']);
        $datos['referencias'] = array_values(array_map($this->nuevaLinea(...), $datos['referencias']));
        $datos['usuario_registra'] = $request->user()->email;
        Pedido::create($datos);

        return back()->with('successToast', 'Pedido creado correctamente.');
    }

    public function updateConfirmacion(Request $request, $id)
    {
        $destino = (int) $request->validate(['estado' => 'required|integer|in:0,1,2'])['estado'];

        DB::transaction(function () use ($id, $destino) {
            $pedido = Pedido::lockForUpdate()->findOrFail($id);
            $origen = (int) $pedido->confirmado;
            if ($origen === $destino) {
                return;
            }
            if ($destino !== $origen + 1) {
                throw ValidationException::withMessages(['estado' => 'El cambio de confirmación no está permitido.']);
            }
            if ($destino === 1 && ! $pedido->recepcionCompleta()) {
                throw ValidationException::withMessages(['estado' => 'Todavía existe mercancía pendiente de recibir.']);
            }

            $pedido->confirmado = $destino;
            $campoFecha = $destino === 1 ? 'recibido_almacen_at' : 'recibido_tienda_at';
            $pedido->{$campoFecha} = now();
            $pedido->save();
        }, 3);

        return back()->with('successToast', 'Estado cambiado correctamente.');
    }

    public function reabrir(Request $request, $id)
    {
        abort_unless($request->user()?->tipo_perfil === 'admin', 403);
        $origen = (int) $request->validate(['estado_actual' => 'required|integer|in:1,2'])['estado_actual'];

        DB::transaction(function () use ($id, $origen) {
            $pedido = Pedido::lockForUpdate()->findOrFail($id);
            if ((int) $pedido->confirmado !== $origen) {
                throw ValidationException::withMessages(['estado_actual' => 'El estado del pedido ha cambiado. Actualiza el listado antes de reabrirlo.']);
            }

            $pedido->confirmado = $origen - 1;
            $pedido->recibido_tienda_at = null;
            if ($origen === 1) {
                $pedido->conservarConfirmacionPrevia();
                $pedido->recibido_almacen_at = null;
            }
            $pedido->save();
        }, 3);

        return back()->with('successToast', 'Pedido reabierto correctamente.');
    }

    public function update(Request $request, $id)
    {
        DB::transaction(function () use ($request, $id) {
            $pedido = Pedido::lockForUpdate()->findOrFail($id);
            $datos = $this->validarPedido($request, $pedido);
            $existentes = array_column($pedido->referencias ?? [], null, 'linea_id');
            $lineas = [];

            foreach ($datos['referencias'] as $indice => $entrada) {
                $lineaId = $entrada['linea_id'] ?? null;
                $campo = "referencias.{$indice}";

                if ($lineaId === null) {
                    $lineas[] = $this->nuevaLinea($entrada);
                    continue;
                }
                if (! isset($existentes[$lineaId])) {
                    throw ValidationException::withMessages([$campo => 'La línea ha cambiado. Recarga el pedido antes de editarlo.']);
                }

                $anterior = $existentes[$lineaId];
                unset($existentes[$lineaId]);
                if ((int) $entrada['cantidad'] < ($anterior['cantidad_recibida'] ?? 0)) {
                    throw ValidationException::withMessages(["{$campo}.cantidad" => 'La cantidad solicitada no puede ser menor que la recibida.']);
                }
                if ((! empty($anterior['historial_recepcion']) || (int) $pedido->confirmado !== 0)
                    && ($entrada['nombre'] ?? '') !== ($anterior['nombre'] ?? '')) {
                    throw ValidationException::withMessages([$campo => 'No se puede cambiar el código de una referencia con recepción o confirmación.']);
                }
                if ((int) $pedido->confirmado !== 0 && (int) $entrada['cantidad'] !== (int) $anterior['cantidad']) {
                    throw ValidationException::withMessages(["{$campo}.cantidad" => 'No se pueden cambiar las unidades de un pedido confirmado.']);
                }
                $actualizada = array_replace($anterior, $entrada);
                if ((int) $actualizada['cantidad'] !== (int) $anterior['cantidad']
                    || ($actualizada['nombre'] ?? '') !== ($anterior['nombre'] ?? '')) {
                    $actualizada['version_recepcion'] = Pedido::versionRecepcion($anterior) + 1;
                }
                $lineas[] = $actualizada;
            }

            foreach ($existentes as $linea) {
                if ((int) $pedido->confirmado !== 0 || Pedido::lineaTieneRecepcion($linea)) {
                    throw ValidationException::withMessages(['referencias' => 'No se pueden quitar líneas con historial de recepción o de un pedido confirmado.']);
                }
            }
            if ((int) $pedido->confirmado !== 0 && count($lineas) !== count($pedido->referencias ?? [])) {
                throw ValidationException::withMessages(['referencias' => 'No se pueden añadir líneas a un pedido confirmado.']);
            }

            $datos['referencias'] = $lineas ?: $pedido->referencias;
            $importesPorLinea = fn (array $referencias) => array_column(array_map(
                fn (array $linea) => [
                    'id' => $linea['linea_id'],
                    'importe' => [(int) ($linea['cantidad'] ?? 0), (int) ($linea['precio'] ?? 0)],
                ],
                $referencias
            ), 'importe', 'id');
            if ($lineas === []) {
                unset($datos['precio_final']);
            } elseif ($importesPorLinea($lineas) != $importesPorLinea($pedido->referencias ?? [])) {
                $datos['precio_final'] = $this->calcularPrecioFinal($lineas);
            } else {
                unset($datos['precio_final']);
            }
            $pedido->update($datos);
        }, 3);

        return back()->with('successToast', 'Pedido modificado correctamente.');
    }

    public function registrarRecepcion(Request $request, $pedido, string $linea)
    {
        $datos = $request->validate([
            'accion' => ['required', Rule::in(['recibir', 'corregir'])],
            'cantidad' => 'required|integer|min:0',
            'version' => 'required|integer|min:0',
        ]);

        DB::transaction(function () use ($request, $pedido, $linea, $datos) {
            $registro = Pedido::lockForUpdate()->findOrFail($pedido);
            $lineas = $registro->referencias ?? [];
            $indice = array_search($linea, array_column($lineas, 'linea_id'), true);
            abort_if($indice === false, 404);

            if ((int) $registro->confirmado !== 0) {
                throw ValidationException::withMessages(['cantidad' => 'El pedido está confirmado. Se requiere una reapertura autorizada para modificar su recepción.']);
            }
            $actual = $lineas[$indice];
            $historial = $actual['historial_recepcion'] ?? [];
            $version = Pedido::versionRecepcion($actual);
            if ($version !== (int) $datos['version']) {
                throw ValidationException::withMessages(['cantidad' => 'Otro empleado ha actualizado esta línea. Revisa la recepción actual antes de continuar.']);
            }

            $anterior = (int) ($actual['cantidad_recibida'] ?? 0);
            $cantidad = (int) $datos['cantidad'];
            $solicitada = (int) ($actual['cantidad'] ?? 0);
            if (($datos['accion'] === 'recibir' && ($cantidad < 1 || $cantidad > $solicitada - $anterior))
                || ($datos['accion'] === 'corregir' && ($cantidad === $anterior || $cantidad > $solicitada))) {
                throw ValidationException::withMessages(['cantidad' => 'La cantidad debe respetar las unidades solicitadas y cambiar el total recibido.']);
            }
            $recibida = $datos['accion'] === 'recibir' ? $anterior + $cantidad : $cantidad;

            $fecha = now()->toISOString();
            $usuario = $request->user()->email;
            $historial[] = [
                'accion' => $datos['accion'],
                'cantidad_anterior' => $anterior,
                'cantidad_recibida' => $recibida,
                'fecha' => $fecha,
                'usuario' => $usuario,
            ];
            $lineas[$indice] = array_replace($actual, [
                'cantidad_recibida' => $recibida,
                'fecha_recepcion' => $fecha,
                'usuario_recepcion' => $usuario,
                'historial_recepcion' => $historial,
                'version_recepcion' => $version + 1,
            ]);
            $registro->referencias = $lineas;
            $registro->save();
        }, 3);

        return back()->with('successToast', 'Recepción actualizada.');
    }

    private function validarPedido(Request $request, ?Pedido $pedido = null): array
    {
        $pedidoSinReferencias = $pedido && empty($pedido->referencias);
        $datos = $request->validate([
            'proveedor' => 'required|string|max:255',
            'telefono_cliente' => 'required|string|max:30',
            'nombre_cliente' => 'required|string|max:255',
            'tienda' => [
                ...($pedido ? ['sometimes', $pedido->tienda === null ? 'nullable' : 'required'] : ['required']),
                'string',
                Rule::in(Pedido::TIENDAS),
            ],
            'referencias' => $pedidoSinReferencias ? 'present|array' : 'required|array|min:1',
            'referencias.*.linea_id' => $pedido ? 'nullable|uuid|distinct' : 'exclude',
            'referencias.*.nombre' => 'nullable|string',
            'referencias.*.descripcion' => 'nullable|string',
            'referencias.*.cantidad' => 'required|integer|between:1,2147483647',
            'referencias.*.precio' => 'required|integer|between:1,2147483647',
            'precio_final' => 'sometimes|integer|between:0,2147483647',
            'paga_senial' => ($pedido ? 'sometimes' : 'required').'|integer|between:0,2147483647',
        ], ['referencias.required' => 'Añade al menos una referencia.']);
        $datos['referencias'] = array_map(
            fn (array $linea) => array_intersect_key($linea, array_flip(['linea_id', 'nombre', 'descripcion', 'cantidad', 'precio'])),
            $datos['referencias']
        );

        return $datos;
    }

    private function calcularPrecioFinal(array $lineas): int
    {
        $total = 0;
        foreach ($lineas as $linea) {
            $precio = (int) $linea['precio'];
            $cantidad = (int) $linea['cantidad'];
            if ($cantidad > intdiv(2147483647 - $total, $precio)) {
                throw ValidationException::withMessages(['precio_final' => 'El importe total supera el máximo permitido.']);
            }
            $total += $cantidad * $precio;
        }

        return $total;
    }

    private function nuevaLinea(array $linea): array
    {
        return array_replace($linea, [
            'linea_id' => Str::uuid()->toString(),
            'cantidad_recibida' => 0,
            'fecha_recepcion' => null,
            'usuario_recepcion' => null,
            'historial_recepcion' => [],
            'version_recepcion' => 0,
        ]);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy($id)
    {
        DB::transaction(function () use ($id) {
            $pedido = Pedido::lockForUpdate()->findOrFail($id);
            if (! $pedido->puede_eliminar) {
                throw ValidationException::withMessages(['eliminar' => 'No se puede eliminar un pedido con recepciones o confirmaciones.']);
            }

            $pedido->delete();
        }, 3);

        return back()->with('successToast', 'Pedido eliminado con éxito.');
    }


    /**
     * Show the form for creating a new resource.
    */
    public function rangeSearchIndex()
    {
        $pedidosData = Pedido::where('created_at', '>=', now()->subMonth())
        ->orderBy('id', 'desc')
        ->with('user')
        ->get();

        // return Inertia::render('Pedidos/RangeSearch', ['pedidosData' => $pedidosData, 'proveedores' => $this->proveedoresArray]);
        return $this->inertia('Pedidos/RangeSearch', [
            'pedidosData' => $pedidosData,
            'proveedores' => $this->proveedoresArray,
            'tiendas' => Pedido::TIENDAS,
            'contadoresPedidos' => $this->contadoresPedidos(),
        ], true);

    }

    
    public function rangeSearchPost(Request $request)
    {
        try {

            $validated = $request->validate([
                'desde' => 'required|date',
                'hasta' => 'required|date',
            ]);
            
            if(Auth::user()->tipo_perfil === 'admin'){
                return redirect()
                ->route('admin.pedidos.rangeSearch.result', $validated) // pasa ?desde=...&hasta=...
                ->with('successToast', 'Mostrando resultado.');
            }else{
                return redirect()
                ->route('app.pedidos.rangeSearch.result', $validated) // pasa ?desde=...&hasta=...
                ->with('successToast', 'Mostrando resultado.');
            }
            
            // $pedidosData = Pedido::whereBetween('created_at', [$request->desde, $request->hasta])
            // ->orderBy('id', 'desc')
            // ->get();
            
            // return redirect()->back()->with(['successToast' => 'Mostrando resultado.', 'pedidosData' => $pedidosData]);

        } catch (\Illuminate\Validation\ValidationException $e) {
            throw $e; // deja que Laravel/Inertia lo manejen
        } catch (\Illuminate\Database\QueryException $e) {
            // Captura errores de la base de datos y muestra un mensaje amigable
            throw $e; 
            // return redirect()->back()->with('error', 'Error de base de datos: ' . $e->getMessage());
        } catch (\Exception $e) {
            throw $e; 
            // return redirect()->back()->with('error', 'Error inesperado: ' . $e->getMessage());
        }


    }

    public function rangeSearchResult(Request $request)
    {

        $request->validate([
            'desde' => 'required|date',
            'hasta' => 'required|date',
        ]);

        $pedidosData = Pedido::whereBetween('created_at', [$request->desde, $request->hasta])
        ->orderBy('id', 'desc')
        ->with('user')
        ->get();

       

        return $this->inertia('Pedidos/RangeSearch', [
            'pedidosData'   => $pedidosData,
                'successToast'  => session('successToast'),
                'proveedores' => $this->proveedoresArray, 'tiendas' => Pedido::TIENDAS,
                'contadoresPedidos' => $this->contadoresPedidos(),
        ],true);

    }


       /**
     * Show the form for creating a new resource.
    */
    public function indexConfirmados()
    {
        $pedidos = $this->pedidosRecibidosRecientes()
            ->orderByDesc('id')
            ->with('user')
            ->get();

        return $this->inertia('Pedidos/Confirmados', [
            'pedidosData' => $pedidos,
            'tiendas' => Pedido::TIENDAS,
            'contadoresPedidos' => $this->contadoresPedidos(['tienda' => $pedidos->count()]),
        ], true);
    }

    public function ConfirmadosRangeSearchPost(Request $request)
    {
        $rango = $this->validarRangoConfirmados($request);

        return $this->redirectRole('pedidos.confirmados.rangeSearch.result', $rango);
    }

    public function ConfirmadosRangeSearchResult(Request $request)
    {
        $rango = $this->validarRangoConfirmados($request);
        $desde = Carbon::createFromFormat('Y-m-d', $rango['desde'])->startOfDay();
        $hasta = Carbon::createFromFormat('Y-m-d', $rango['hasta'])->startOfDay()->addDay();
        $pedidos = Pedido::where('confirmado', 2)
            ->where('created_at', '>=', $desde)
            ->where('created_at', '<', $hasta)
            ->orderByDesc('created_at')
            ->orderByDesc('id')
            ->with('user')
            ->get();

        return $this->inertia('Pedidos/Confirmados', [
            'pedidosData' => $pedidos,
            'tiendas' => Pedido::TIENDAS,
            'contadoresPedidos' => $this->contadoresPedidos(['tienda' => $pedidos->count()]),
            'rango' => $rango,
        ], true);
    }

    private function validarRangoConfirmados(Request $request): array
    {
        return $request->validate([
            'desde' => 'required|date_format:Y-m-d',
            'hasta' => 'required|date_format:Y-m-d|after_or_equal:desde',
        ]);
    }
}
