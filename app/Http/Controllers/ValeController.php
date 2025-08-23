<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Queue\RedisQueue;
use Inertia\Inertia;
use Illuminate\Support\Str;
use App\Models\Vale;
class ValeController extends Controller
{
    /**
     * Display a listing of the resource.
     * Muestra un listado de los vales.
     *
     * @return \Illuminate\Http\Response
     */
    public function Index()
    {
        //

        return Inertia::render('Vales/Index', ['valesData' => Vale::orderBy('id', 'desc')->get()]);
    }

   

    /**
     * Store a newly created resource in storage.
     * Guarda un nuevo vale creado en el almacenamiento.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {
        // dd($request->all());
        try {
            $validated = $request->validate([
                'nombre_cliente' => 'required|string|max:255',
                'cantidad_inicial' => 'required|numeric|min:0',
                'cantidad_actual' => 'required|numeric|min:0',
                'telefono' => 'required|numeric|digits_between:9,10',
                'fecha_creacion' => 'required|date',
                'fecha_vencimiento' => 'required|date|after:fecha_creacion',
                'estado_vale' => 'required|string|in:activo,inactivo,vencido,usado',
                'descripcion' => 'nullable|string',
                //'codigo_vale' => 'required|string|unique:vales,codigo_vale',
            ]);

            //remplaza cantidades a centimos para trabajar con ellos mejor
            $validated['cantidad_inicial'] = (int) round(floatval(str_replace(',', '.', $validated['cantidad_inicial'])) * 100);
            $validated['cantidad_actual'] = (int) round(floatval(str_replace(',', '.', $validated['cantidad_actual'])) * 100);
            //Genera y, si existe en BD, reintenta con do{while}
            do {
                $codigo = strtoupper(base_convert((int)(microtime(true)*1000), 10, 36)) . Str::upper(Str::random(5));
            } while (Vale::where('codigo_vale', $codigo)->exists());
            $validated['codigo_vale'] = $codigo;

            Vale::create($validated);

            return redirect()->back()->with('successToast', 'Vale creado correctamente.');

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
     * Cambia el estado del vale especificado.
     * Modifica el estado de un vale (activo, inactivo, vencido, usado).
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function editEstado(Request $request, $id)
    {
        //
        try {
            $validated = $request->validate([
                'estado_vale' => 'required|string|in:activo,inactivo,vencido,usado',
            ]);

            Vale::where('id', $id)->update($validated);
            return redirect()->back()->with('successToast', 'Vale editado con exito.');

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
     * Actualiza el vale especificado en el almacenamiento.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, $id)
    {
        //
        try {
            $validated = $request->validate([
                'nombre_cliente' => 'required|string|max:255',
                'cantidad_inicial' => 'required|numeric|min:0',
                'cantidad_actual' => 'required|numeric|min:0',
                'telefono' => 'required|numeric|digits_between:9,10',
                'fecha_creacion' => 'required|date',
                'fecha_vencimiento' => 'required|date|after:fecha_creacion',
                'estado_vale' => 'required|string|in:activo,inactivo,vencido,usado',
                'descripcion' => 'nullable|string',
            ]);

            //remplaza cantidades a centimos para trabajar con ellos mejor
            $validated['cantidad_inicial'] = (int) round(floatval(str_replace(',', '.', $validated['cantidad_inicial'])) * 100);
            $validated['cantidad_actual'] = (int) round(floatval(str_replace(',', '.', $validated['cantidad_actual'])) * 100);
            
            Vale::where('id', $id)->update($validated);

            return redirect()->back()->with('successToast', 'Vale editado con exito.');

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
     * Elimina el vale especificado del almacenamiento.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function destroy($id)
    {
        try {
           
            Vale::destroy($id);
            return redirect()->back()->with('successToast', 'Vale eliminado con éxito.');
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
     * Display the specified resource.
     * Muestra el vale especificado.
     *
     * @param  int  $id
    */
    public function show($id)
    {
        //

        $vale = Vale::findOrFail($id);
        return Inertia::render('Vales/Print',['valeData' => $vale]);
    }
}
