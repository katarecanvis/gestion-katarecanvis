<?php

namespace App\Http\Controllers;

use App\Models\Abono;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Illuminate\Support\Facades\Auth;

class AbonoController extends BaseController
{
    protected $proovedoresArray = [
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

    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $abonosData = Abono::orderBy('id', 'desc')
        ->with('user')
        ->get();
        // return Inertia::render('Abonos/Index', ['abonosData' => $abonosData, 'proveedores' => $this->proovedoresArray]);
        return $this->inertia('Abonos/Index', ['abonosData' => $abonosData,'proveedores' => $this->proovedoresArray],true);
        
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
        //

        try {

            $validated = $request->validate([
                'referencia' => 'required|string|max:255',
                'proveedor' => 'required|string',
                'cantidad' => 'required|numeric',
                'estado' => 'required|numeric',
                'valor_casco' => 'required|numeric|min:0',
            ]);

            $validated['usuario_registra'] = Auth::user()->email;
            Abono::create($validated);
            return redirect()->back()->with('successToast', 'Abono creado correctamente.');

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

        // dd($request->all());
    }

    /**
     * Display the specified resource.
     */
    public function show(Abono $abono)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Abono $abono)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, $id)
    {
        try {

            $validated = $request->validate([
                'referencia' => 'required|string|max:255',
                'proveedor' => 'required|string',
                'cantidad' => 'required|numeric',
                'estado' => 'required|numeric',
                'valor_casco' => 'required|numeric|min:0',
            ]);

            $abono = Abono::findOrFail($id);
            $abono->update($validated);

            return redirect()->back()->with('successToast', 'Abono modificado correctamente.');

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
     * Update estado in the specified resource in storage.
     */
    public function updateEstado(Request $request,$id)
    {
        try {
            
            $validated = $request->validate([
                'estado' => 'required|numeric',
            ]);

            $abono = Abono::findOrFail($id);
            $abono->update($validated);

            return redirect()->back()->with('successToast', 'Estado modificado correctamente.');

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
        //
        try {
            
            $abono = Abono::findOrFail($id);
            $abono->delete();
            return redirect()->back()->with('successToast', 'Abono eliminado correctamente.');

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
}
