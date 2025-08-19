<?php

namespace App\Http\Controllers;

use App\Models\Pedido;
use Illuminate\Http\Request;
use Inertia\Inertia;

class PedidoController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        //
        $proovedoresArray = [
            "Docnet",
            "Partslink24",
            "Recambio Fácil",
            "Recalvi",
            "Davasa",
            "AJS Parts",
            "Motul",
            "Taros Trade",
            "Autostar",
            "Redd",
            "Top Recambios",
            "Comercial Rojas",
            "RealOEM",
            "Pool Line",
            "Fare-auto",
            "Infiniauto",
            "Ütsch",
            "Indecoauto",
            "Ainde",
            "Tyre24",
            "Febest Ibérica",
            "Grupo Soledad",
            "MSMC",
            "EA Alliance",
        ];
        
        return Inertia::render('Pedidos/Index', ['pedidosData' => Pedido::orderBy('id', 'desc')->get(),'proveedores' => $proovedoresArray]);

    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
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
                'precio_producto' => 'required|numeric|min:0',
                'paga_senial' => 'required|numeric|min:0',
            ]);

            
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
     * Display the specified resource.
     */
    public function show(Pedido $pedido)
    {
        //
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
                'confirmado' => $validated['estado'] == 0 ? 1 : 0,
            ];

            Pedido::where('id', $validated['id'])->update($pedidoNew);
            return redirect()->back()->with('successConfirmacion', 'Estado cambiado correctamente.');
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
                'precio_producto' => 'required|numeric|min:0',
                'paga_senial' => 'required|numeric|min:0',
            ]);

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
}
