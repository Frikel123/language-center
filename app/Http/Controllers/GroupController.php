<?php

namespace App\Http\Controllers;

use App\Mail\SendProfMail;
use App\Models\Groupe;
use App\Models\Professeur;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;

class GroupController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $groupes = Groupe::with('professeur')->orderBy('created_at', 'desc')->paginate(config('app.max_number_of_pagination'));
        return view('groupes.index', compact('groupes'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $professeurs = Professeur::all();
        return view('groupes.create', compact('professeurs'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        // Validation des données
        $validatedData = $request->validate([
            'name' => 'required|string|max:255',
            'capacite' => 'required|integer|min:1',
            'date_debut' => 'required|date',
            'date_fin' => 'required|date|after:date_debut',
            'professeur_id' => 'required|exists:professeurs,id',
        ]);

        // Création du groupe
        $groupe = Groupe::create($validatedData);

        // Recherche du professeur et envoi de l'email
        $pro = Professeur::find($request->professeur_id);
        if ($pro) {
            Mail::to($pro->email)->send(new SendProfMail($pro, $request->name));
        }

        // Redirection avec un message de succès
        return redirect()->route('groups.index')->with('success', 'Group created successfully.');
    }


    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(String $id)
    {
        $professeurs = Professeur::all();
        $group = Groupe::findOrFail($id);
        return view('groupes.edit', compact('group', 'professeurs'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $validatedData = $request->validate([
            'name' => 'required|string|max:255',
            'capacite' => 'required|integer|min:1',
            'date_debut' => 'required|date',
            'date_fin' => 'required|date',
            'professeur_id' => 'required|exists:professeurs,id',
        ]);

        $group = Groupe::findOrFail($id);
        $group->update($validatedData);
        return redirect()->route('groups.index')->with('success', 'Group updated successfully.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $group = Groupe::findOrFail($id);
        $group->delete();
        return redirect()->route('groups.index')->with('success', 'Group deleted successfully.');
    }
}
