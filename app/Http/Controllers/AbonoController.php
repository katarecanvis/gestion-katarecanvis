<?php

namespace App\Http\Controllers;

use App\Models\Abono;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Illuminate\Support\Facades\Auth;
class AbonoController extends Controller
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
        ->get();

        return Inertia::render('Abonos/Index', ['abonosData' => $abonosData,'proveedores' => $this->proovedoresArray]);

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
        dd($request->all());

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
    public function update(Request $request, Abono $abono)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Abono $abono)
    {
        //
    }
}
