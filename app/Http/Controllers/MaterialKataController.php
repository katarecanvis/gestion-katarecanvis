<?php

namespace App\Http\Controllers;

use App\Models\MaterialKata;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Illuminate\Support\Facades\Auth;

class MaterialKataController extends BaseController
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
        //
        // const pedidosData = computed(() => page.props?.pedidosData ?? []);
        $MaterialKataData = MaterialKata::where('created_at', '>=', now()->subYears( 2))
            ->where('confirmado' , 0)
            ->orderBy('id', 'desc')
            ->with('user')
            ->get();

        // return Inertia::render('MaterialKata/Index', ['MaterialKataData' => $MaterialKataData]);
        return $this->inertia('MaterialKata/Index', ['MaterialKataData' => $MaterialKataData],true);



    }

    /**
     * Display a listing of the resource.
     */
    public function indexConfirmados()
    {
        //
        // const pedidosData = computed(() => page.props?.pedidosData ?? []);
        $MaterialKataData = MaterialKata::where('created_at', '>=', now()->subMonths(12))
            ->where('confirmado' , 1)
            ->orderBy('id', 'desc')
            ->with('user')
            ->get();

        // return Inertia::render('MaterialKata/Confirmados', ['MaterialKataData' => $MaterialKataData]);
        return $this->inertia('MaterialKata/Confirmados', ['MaterialKataData' => $MaterialKataData],true);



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
                'articulo' => 'required|string|max:255',
                'descripcion' => 'required|string',
                'cantidad_aproximada' => 'required|integer|min:0',
                'confirmado' => 'required|integer'
            ]);
            
            $validated['usuario_registra'] = Auth::user()->email;
            MaterialKata::create($validated);
            return redirect()->back()->with('successToast', 'Material creado correctamente.');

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
    public function show(MaterialKata $materialKata)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(MaterialKata $materialKata)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, MaterialKata $materialKata)
    {
        //
        try {
            $validated = $request->validate([
                'articulo' => 'required|string|max:255',
                'descripcion' => 'required|string',
                'cantidad_aproximada' => 'required|integer|min:0',
                'confirmado' => 'required|integer'
            ]);

            MaterialKata::findOrFail($request->id)->update($validated);
            return redirect()->back()->with('successToast', 'Material modificado correctamente.');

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
     * Update the specified resource in storage.
     */
    public function updateConfirmacion(Request $request, MaterialKata $materialKata)
    {
        //
        try {
            $validated = $request->validate([
                'confirmado' => 'required|integer',
                'id' => 'required|integer'
            ]);

            $pedidoNew = [
                'confirmado' => $validated['confirmado'] == 0 ? 1 : 0,
            ];

            MaterialKata::findOrFail($validated['id'])->update($pedidoNew);

            return redirect()->back()->with('successToast', 'Estado actualizado correctamente.');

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
    public function destroy(Request $request, $id)
    {
        //
        try {
            MaterialKata::destroy($id);
            return redirect()->back()->with('successToast', 'Material eliminado correctamente.');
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
