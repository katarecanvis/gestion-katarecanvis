<?php

namespace App\Http\Controllers;

use App\Models\GestorPasswords;
use Illuminate\Http\Request;

class GestorPasswordsController extends BaseController
{
    /* 
        protected $fillable = [
            'nombre_usuario',
            'nombre_proveedor',
            'password',
            'enlace_proveedor',
        ];
    */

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
    }
  
    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, GestorPasswords $gestorPasswords)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function updatePassword(Request $request, GestorPasswords $gestorPasswords)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(GestorPasswords $gestorPasswords)
    {
        //
    }
}
