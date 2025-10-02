<?php

namespace App\Http\Controllers;

use App\Models\Pedido;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Illuminate\Support\Facades\Auth;

//proveedores
use Illuminate\Support\Facades\Cache;
use App\Models\GestorPasswords;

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
        $pedidosData = Pedido::where('created_at', '>=', now()->subMonths(3))
            ->where('confirmado',0)
            ->orderBy('id', 'desc')
            ->with('user')
            ->get();
        // return Inertia::render('Pedidos/Index', ['pedidosData' => $pedidosData, 'proveedores' => $this->proveedoresArray]);
        return $this->inertia('Pedidos/Index', ['pedidosData' => $pedidosData, 'proveedores' => $this->proveedoresArray],true);


    }

    public function IndexAlmacen()
    {
        $pedidosData = Pedido::where('created_at', '>=', now()->subMonths(3))
            ->where('confirmado',1)
            ->orderBy('id', 'desc')
            ->with('user')
            ->get();
            // dd('hola');
            return $this->inertia('Pedidos/ConfirmadosAlmacen', ['pedidosData' => $pedidosData, 'proveedores' => $this->proveedoresArray],true);

    }


    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        try {

            $validated = $request->validate([
                'proveedor' => 'required|string|max:255',
                'telefono_cliente' => 'required|numeric|digits_between:9,10',
                'nombre_cliente' => 'required|string|max:255',
                'referencias' => 'nullable|array',
                'precio_final' => 'required|numeric|min:0',
                'paga_senial' => 'required|numeric|min:0',
            ]);
            
            //validar referencias['array'] que no esté vacia, no puede crear un pedido sin referencias
            if(empty($validated['referencias'])){
                throw \Illuminate\Validation\ValidationException::withMessages([
                    'ref_vacias' => 'Las referencias no pueden estar vacias.',
                ]);
            }

            //validar referencias.precio que sea obligatorio
            if (isset($validated['referencias'])) {
                foreach ($validated['referencias'] as $key => $value) {
                    if (!isset($value['precio']) || !is_numeric($value['precio']) || $value['precio'] <= 0) {
                        throw \Illuminate\Validation\ValidationException::withMessages([
                            'referencias.' . $key . '.precio' => 'El precio debe ser un número positivo mayor que cero.',
                        ]);
                    }
                }
            }
            
            $validated['usuario_registra'] = Auth::user()->email;
            Pedido::create($validated);
            return redirect()->back()->with('successToast', 'Pedido creado correctamente.');

        } catch (\Illuminate\Validation\ValidationException $e) {
            throw $e; // deja que Laravel/Inertia lo manejen
        } catch (\Illuminate\Database\QueryException $e) {
            // Captura errores de la base de datos y muestra un mensaje amigable
            throw $e; 
            // return redirect()->back()->with('error', 'Error de base de datos: ' . $e->getMessage());
        } catch (\Exception $e) {
            return redirect()->back()->with('error', 'Error inesperado: ' . $e->getMessage());
        }

    }

   

     /**
     * Update the specified confirmation status in storage.
     */
    public function updateConfirmacion(Request $request, $id)
    {
        //
        try {

            $validated = $request->validate([
                'id' => 'required',
                'estado' => 'required'
            ]);
            
            $pedidoNew = [
                'confirmado' => $validated['estado'],
            ];

            Pedido::where('id', $validated['id'])->update($pedidoNew);
            return redirect()->back()->with('successToast', 'Estado cambiado correctamente.');

        } catch (\Illuminate\Validation\ValidationException $e) {
            throw $e; // deja que Laravel/Inertia lo manejen
        } catch (\Illuminate\Database\QueryException $e) {
            // Captura errores de la base de datos y muestra un mensaje amigable
            throw $e; 
            // return redirect()->back()->with('error', 'Error de base de datos: ' . $e->getMessage());
        } catch (\Exception $e) {
            return redirect()->back()->with('error', 'Error inesperado: ' . $e->getMessage());
        }
    }

   
    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request,$id)
    {
        //
        try {
            $validated = $request->validate([
                'id' => 'required',
                'proveedor' => 'required|string|max:255',
                'telefono_cliente' => 'required|numeric|digits_between:9,10',
                'nombre_cliente' => 'required|string|max:255',
                'referencias' => 'nullable|array',
                'precio_final' => 'required|numeric|min:0',
                'paga_senial' => 'required|numeric|min:0',
            ]);

            //validar referencias['array'] que no esté vacia, no puede crear un pedido sin referencias
            if(empty($validated['referencias'])){
                throw \Illuminate\Validation\ValidationException::withMessages([
                    'ref_vacias' => 'Las referencias no pueden estar vacias.',
                ]);
            }

            //validar referencias.precio que sea obligatorio
            if (isset($validated['referencias'])) {
                foreach ($validated['referencias'] as $key => $value) {
                    if (!isset($value['precio']) || !is_numeric($value['precio']) || $value['precio'] <= 0) {
                        throw \Illuminate\Validation\ValidationException::withMessages([
                            'referencias.' . $key . '.precio' => 'El precio debe ser un número positivo mayor que cero.',
                        ]);
                    }
                }
            }

            // dd($validated);
            Pedido::where('id', $validated['id'])->update($validated);
            return redirect()->back()->with('successToast', 'Pedido modificado correctamente.');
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

    /**
     * Remove the specified resource from storage.
     */
    public function destroy($id)
    {
        try {
            Pedido::destroy($id);
            return redirect()->back()->with('successToast', 'Pedido eliminado con éxito.');
        } catch (\Illuminate\Validation\ValidationException $e) {
            throw $e; // deja que Laravel/Inertia lo manejen
        } catch (\Illuminate\Database\QueryException $e) {
            // Captura errores de la base de datos y muestra un mensaje amigable
            throw $e; 
            // return redirect()->back()->with('error', 'Error de base de datos: ' . $e->getMessage());
        } catch (\Exception $e) {
            return redirect()->back()->with('error', 'Error inesperado: ' . $e->getMessage());
        }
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
        return $this->inertia('Pedidos/RangeSearch', ['pedidosData' => $pedidosData, 'proveedores' => $this->proveedoresArray],true);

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
                'proveedores' => $this->proveedoresArray
        ],true);

    }


       /**
     * Show the form for creating a new resource.
    */
    public function indexConfirmados()
    {
        $pedidosData = Pedido::where('created_at', '>=', now()->subMonths(3))
        ->where('confirmado',2)
        ->orderBy('id', 'desc')
        ->with('user')
        ->get();

        // return Inertia::render('Pedidos/Confirmados', ['pedidosData' => $pedidosData, 'proveedores' => $this->proveedoresArray]);
        return $this->inertia('Pedidos/Confirmados', ['pedidosData' => $pedidosData, 'proveedores' => $this->proveedoresArray],true);

    }


    
    public function ConfirmadosRangeSearchPost(Request $request)
    {
        try {

            $validated = $request->validate([
                'desde' => 'required|date',
                'hasta' => 'required|date',
            ]);
            
            if(Auth::user()->tipo_perfil === 'admin'){
                return redirect()
                ->route('admin.pedidos.confirmados.rangeSearch.result', $validated) // pasa ?desde=...&hasta=...
                ->with('successToast', 'Mostrando resultado.');
            }else{
                return redirect()
                ->route('app.pedidos.confirmados.rangeSearch.result', $validated) // pasa ?desde=...&hasta=...
                ->with('successToast', 'Mostrando resultado.');
            }
           
            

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

    public function ConfirmadosRangeSearchResult(Request $request)
    {
        $request->validate([
            'desde' => 'required|date',
            'hasta' => 'required|date',
        ]);

        $pedidosData = Pedido::whereBetween('created_at', [$request->desde, $request->hasta])
        ->orderBy('id', 'desc')
        ->where('confirmado',1)
        ->get();
 
        // return Inertia::render('Pedidos/Confirmados', [
        //     'pedidosData'   => $pedidosData,
        //     'successToast'  => session('successToast'),
        //     'proveedores' => $this->proveedoresArray
        // ]);

        return $this->inertia('Pedidos/Confirmados', [
            'pedidosData'   => $pedidosData,
            'successToast'  => session('successToast'),
            'proveedores' => $this->proveedoresArray
        ],true);


    }






}
