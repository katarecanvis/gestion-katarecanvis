<?php

namespace App\Http\Controllers;

use App\Models\Presupuesto;
use Illuminate\Http\Request;
use Inertia\Inertia;

class PresupuestoController extends BaseController
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        //
        // return Inertia::render('Presupuestos/Index', ['presupuestoData' => Presupuesto::orderBy('id', 'desc')->get()]);
        return $this->inertia('Presupuestos/Index',['presupuestoData' => Presupuesto::orderBy('id', 'desc')->get()],true);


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

            $validated = $request->validate(rules: [
                'telefono' => 'required|numeric|digits_between:9,10',
                'nombre' => 'required|string|max:255',
                'matricula' => 'required|string|max:8',
                'referencias' => 'nullable|array',
            ]);

            $validated['matricula'] = strtoupper($validated['matricula']);
            Presupuesto::create($validated);
            return redirect()->back()->with('successToast', 'Presupuesto creado correctamente.');

        } catch (\Illuminate\Validation\ValidationException $e) {
            throw $e; // deja que Laravel/Inertia lo manejen
        } catch (\Illuminate\Database\QueryException $e) {
            // Captura errores de la base de datos y muestra un mensaje amigable
            throw $e; 
            // return redirect()->back()->with('error', 'Error de base de datos: ' . $e->getMessage());
        } catch (\Exception $e) {
            return redirect()->back()->with('errorToast', 'Error inesperado: ' . $e->getMessage());
            // throw $e; 

        }
    }

    /**
     * Display the specified resource.
     */
    public function show(Presupuesto $presupuesto)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Presupuesto $presupuesto)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, $id)
    {
        //
        try {

            $validated = $request->validate(rules: [
                'telefono' => 'required|numeric|digits_between:9,10',
                'nombre' => 'required|string|max:255',
                'matricula' => 'required|string|max:8',
                'referencias' => 'nullable|array',
            ]);

            $validated['matricula'] = strtoupper($validated['matricula']);
            Presupuesto::where('id',$id)->update($validated);
            return redirect()->back()->with('successToast', 'Presupuesto modificado correctamente.');

        } catch (\Illuminate\Validation\ValidationException $e) {
            throw $e; // deja que Laravel/Inertia lo manejen
        } catch (\Illuminate\Database\QueryException $e) {
            // Captura errores de la base de datos y muestra un mensaje amigable
            throw $e; 
            // return redirect()->back()->with('error', 'Error de base de datos: ' . $e->getMessage());
        } catch (\Exception $e) {
            return redirect()->back()->with('errorToast', 'Error inesperado: ' . $e->getMessage());
            // throw $e; 

        }
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Request $request)
    {
        //
        $ids = $request->all();
        try {

            Presupuesto::whereIn('id', $ids)->delete();
            return redirect()->back()->with('successToast', 'Presupuestos eliminados correctamente.');
        } catch (\Exception $e) {
            return redirect()->back()->with('errorToast', 'Error al eliminar presupuestos: ' . $e->getMessage());
        }

    }
}
