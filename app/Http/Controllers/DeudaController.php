<?php

namespace App\Http\Controllers;

use App\Models\Deuda;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Auth;

class DeudaController extends BaseController
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        //
        // return Inertia::render('Deudas/Index', ['deudasData' => Deuda::orderBy('id', 'desc')->get()]);
        return $this->inertia('Deudas/Index', ['deudasData' => Deuda::orderBy('id', 'desc')->with('user')->get()],true);

    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
        // dd($request->all());
    }

    /**
     * Store a newly created resource in storage.
     */
    // public function store(Request $request)
    // {
        //
        //remplaza cantidades a centimos para trabajar con ellos mejor
        // $validated['cantidad_inicial'] = (int) round(floatval(str_replace(',', '.', $validated['cantidad_inicial'])) * 100);
        // $validated['cantidad_actual'] = (int) round(floatval(str_replace(',', '.', $validated['cantidad_actual'])) * 100);
        //Genera y, si existe en BD, reintenta con do{while}
        // remplaza cantidades a centimos para trabajar con ellos mejor
        // $cantidad_inicial = (int) round(floatval(str_replace(',', '.', $request->cantidad_inicial)) * 100);
        // $cantidad_actual = (int) round(floatval(str_replace(',', '.', $request->cantidad_actual)) * 100);
        //Genera y, si existe en BD, reintenta con do{while}

        // dd($request->all());
    // }
    public function store(Request $request)
    {
        try {

            $validated = $request->validate([
                'nombre_cliente' => 'required|string|max:255',
                'cantidad_inicial' => 'required|numeric|min:0',
                'cantidad_actual' => 'required|numeric|min:0',
                'telefono' => 'required|numeric|digits_between:9,10',
                'estado_deuda' => 'required|string|in:activa,pendiente,vencida,saldada',
                'productos' => 'nullable|array',
                'descripcion' => 'nullable|string',
            ]);

            
            $validated['fecha_creacion'] = date('Y-m-d');
            $validated['usuario_registra'] = Auth::user()->email;
            
            Deuda::create($validated);

            return redirect()->back()->with('successToast', 'Deuda registrada correctamente.');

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
    public function show(Deuda $deuda)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Deuda $deuda)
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

            $validated = $request->validate([
                'id'=> 'required',
                'nombre_cliente' => 'required|string|max:255',
                'cantidad_inicial' => 'required|numeric|min:0',
                'cantidad_actual' => 'required|numeric|min:0',
                'telefono' => 'required|numeric|digits_between:9,10',
                'estado_deuda' => 'required|string|in:activa,pendiente,vencida,saldada',
                'productos' => 'nullable|array',
                'descripcion' => 'nullable|string',
            ]);


            Deuda::where('id', $validated['id'])->update($validated);
            return redirect()->back()->with('successToast', 'Deuda modificada correctamente.');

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
     * Remove the specified resource from storage.
     */
    public function destroy(Deuda $deuda)
    {
        //
    }
}
