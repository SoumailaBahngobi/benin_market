<?php

namespace App\Http\Controllers;

use App\Models\Marche;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;
use Illuminate\Http\RedirectResponse;

class MarcheController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $marches = Marche::all();
        return  view("marche.index", compact("marches"));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view ('marche.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $chemin_image = Storage::disk('public')->put('marches', $request->image);

        $marche = new Marche();
        $marche->nomMarche = $request->nomMarche;
        $marche->description = $request->description;
        $marche->capacite = $request->capacite;
        $marche->adresse = $request->adresse;
        $marche->telephone = $request->telephone;
        $marche->image = $chemin_image;
        $status = $marche->save();

        if( $status ) $parametre = ['status'=>true, 'msg'=>'Marche Enrégistré avec succès'];
        else $parametre = ['status'=>false, 'msg'=>'Erreur lors de l\'enregistrement'];
        return redirect()->route('marche.index')->with($parametre);

    }

    /**
     * Display the specified resource.
     */
    public function show(Marche $marche)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Marche $marche)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Marche $marche)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Marche $marche)
    {
        //
    }
}
