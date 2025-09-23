<?php

namespace App\Http\Controllers;

use App\Models\GestorPasswords;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class GestorPasswordsController extends BaseController
{
   
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        //
        $gestorPasswords = GestorPasswords::all();
        return $this->inertia('GestorPasswords/Index', ['gestorPasswords' => $gestorPasswords],true);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        //
        try {

            $validated = $request->validate([
                'nombre_usuario' => 'required|string|max:255',
                'nombre_proveedor' => 'required|string|max:255',
                'password' => 'required|string|max:255',
                'enlace_proveedor' => 'required|string|max:255',
                'imagen_proveedor' => 'nullable|image|mimes:jpeg,png,jpg',
            ]);
            
            //ruta guardado proveedores img.
            // Imagen
            if ($request->hasFile('imagen_proveedor')) {
                $img = $request->file('imagen_proveedor');
                $imgName = (string) Str::uuid().'.'.strtolower($img->getClientOriginalExtension());
                $path = public_path('images/proveedores-imgs');
                $img->move($path, $imgName);
                $validated['imagen_proveedor'] = $imgName;
            }


            GestorPasswords::create($validated);
            //almacenamos en cache again
            Cache::forget('proveedores:nombres');
            Cache::remember(
                'proveedores:nombres', 600,
                fn () => GestorPasswords::orderBy('nombre_proveedor')
                    ->pluck('nombre_proveedor')
                    ->all()
            );

            return redirect()->back()->with('successToast', 'Proveedor registrado correctamente.');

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
    public function update(Request $request, $id)
    {
        try {

            $validated = $request->validate([
                'nombre_usuario' => 'required|string|max:255',
                'nombre_proveedor' => 'required|string|max:255',
                'enlace_proveedor' => 'required|string|max:255',
            ]);
            
            GestorPasswords::findOrFail($id)->update($validated);
            return redirect()->back()->with('successToast', 'Proveedor actualizado correctamente.');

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
    public function updatePassword(Request $request, $id){
        try {

            $validated = $request->validate([
                'password' => 'required|string|max:255',
            ]);
            
            GestorPasswords::findOrFail($id)->update($validated);
            return redirect()->back()->with('successToast', 'Contraseña actualizada correctamente.');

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
    public function updateImagen(Request $request, $id){
        try {

            $validated = $request->validate([
                'imagen_proveedor' => 'required|image|mimes:jpeg,png,jpg',
            ]);
            
            //ruta guardado proveedores img.
            // Imagen
            if ($request->hasFile('imagen_proveedor')) {
                $img = $request->file('imagen_proveedor');
                $imgName = (string) Str::uuid().'.'.strtolower($img->getClientOriginalExtension());
                $path = public_path('images/proveedores-imgs');
                $img->move($path, $imgName);
                $validated['imagen_proveedor'] = $imgName;
            }

            $gestorPassword = GestorPasswords::findOrFail($id);
            // Eliminar la imagen anterior si existe
            if ($gestorPassword->imagen_proveedor) {
                $oldImagePath = public_path('images/proveedores-imgs/' . $gestorPassword->imagen_proveedor);
                if (file_exists($oldImagePath)) {
                    unlink($oldImagePath);
                }
            }

            GestorPasswords::findOrFail($id)->update($validated);
            return redirect()->back()->with('successToast', 'Contraseña actualizada correctamente.');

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
            
            GestorPasswords::destroy($id);
            
            //eliminar el proveedor de la cache:
            Cache::forget('proveedores:nombres');
            Cache::remember(
                'proveedores:nombres', 600,
                fn () => GestorPasswords::orderBy('nombre_proveedor')
                    ->pluck('nombre_proveedor')
                    ->all()
            );
            return redirect()->back()->with('successToast', 'Proveedor eliminado correctamente.');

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

    public function show(string $filename)
    {
        $filename = basename($filename);
        $path = public_path("images/proveedores-imgs/{$filename}");
        return response()->file($path, [
            'Content-Disposition' => 'inline; filename="'.$filename.'"',
            'Cache-Control'       => 'public, max-age=86400',
        ]);
    }
}
