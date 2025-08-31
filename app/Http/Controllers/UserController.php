<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use Illuminate\Support\Facades\Auth;
class UserController extends BaseController
{
    //
    /*    
    protected $fillable = [
        'name',
        'email',
        'password',
        'tipo_perfil',
    ];
     */
    public function index(){
        $usuarios = User::all();
        return $this->inertia('Usuarios/Index', ['usuarios' => $usuarios],true);
    }

    public function store(Request $request){
        try {

            $validated = $request->validate([
                'name' => 'required|string|max:255',
                'email' => 'required|string|email|max:255|unique:users',
                'password' => 'required|string|min:6',
                'tipo_perfil' => 'required|in:user,admin',
            ]);
            
            User::create($validated);
            return redirect()->back()->with('successToast', 'Usuario creado correctamente.');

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
    public function update(Request $request, $id){
        try {

            $validated = $request->validate([
                'name' => 'required|string|max:255',
                'email' => 'required|string|email|max:255|unique:users,email,'.$id,
                'tipo_perfil' => 'required|in:user,admin',
            ]);
            
            User::findOrFail($id)->update($validated);
            return redirect()->back()->with('successToast', 'Usuario actualizado correctamente.');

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

    public function updatePassword(Request $request, $id){
        try {

            $validated = $request->validate([
                'password' => 'required|string|min:6',
            ]);
            
            User::findOrFail($id)->update($validated);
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


    public function destroy(Request $request, $id){
        try {
            if($id == Auth::user()->id){
                return redirect()->back()->with('errorToast', 'No es posible eliminar tu propio usuario.');
            }else{
                User::destroy($id);
                return redirect()->back()->with('successToast', 'Usuario eliminado correctamente.');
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
}
