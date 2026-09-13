<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\CalculadoraPrecios;
class CalculadoraPreciosController extends BaseController
{
    //

    public function index(){
        // $precios = CalculadoraPrecios::all();
        return $this->inertia('CalculadoraPrecios/Index',['precios' => CalculadoraPrecios::orderBy('id', 'desc')->get()],true);
    }

    public function store(Request $request){
        // $precios = CalculadoraPrecios::all();
        try {
            $validated = $request->validate([
                'familia' => 'required|string|max:255',
                'intervalo_1' => 'required|numeric',
                'intervalo_2' => 'required|numeric',
                'intervalo_3' => 'required|numeric',
            ]);

            $data_to_save = [
                'familia' => $validated['familia'],
                'intervalo' => [[(int)$validated['intervalo_1'],(int)$validated['intervalo_2'],(int)$validated['intervalo_3']]]
            ];

            CalculadoraPrecios::create($data_to_save);
            return redirect()->back()->with('successToast', 'Familia de precios creada correctamente.');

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

    public function destroy(Request $request,$id){
        // $precios = CalculadoraPrecios::all();
        try {
            $validated = $request->validate([
                'precio_id' => 'required|numeric',
            ]);

            $precio = CalculadoraPrecios::findOrFail($id);
            $precio->delete();
            return redirect()->back()->with('successToast', 'Familia de precios eliminada correctamente.');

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
