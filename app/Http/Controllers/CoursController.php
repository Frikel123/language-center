<?php

namespace App\Http\Controllers;

use App\Models\Cours;
use App\Models\Professeur;
use Illuminate\Http\Request;

class CoursController extends Controller
{
    public function index()
    {
        $cours = Cours::all();
        return view('cours.index', compact('cours'));
    }

    public function create()
    {
        $professeurs = Professeur::all();
        return view('cours.create', compact('professeurs'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'nullable|string',
            'professeur_id' => 'required|exists:professeurs,id',
        ]);

        Cours::create($request->all());

        return redirect()->route('cours.index')->with('success', 'Cours créé avec succès.');
    }

    public function edit($id)
    {
       
        $cours = Cours::findOrFail($id);
        $professeurs = Professeur::all();
        return view('cours.edit', compact('cours', 'professeurs'));
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'nullable|string',
            'professeur_id' => 'required|exists:professeurs,id',
        ]);

        $cours = Cours::findOrFail($id);
        $cours->update($request->all());

        return redirect()->route('cours.index')->with('success', 'Cours mis à jour avec succès.');
    }

    public function destroy($id)
    {
        $cours = Cours::findOrFail($id);
        $cours->delete();

        return redirect()->route('cours.index')->with('success', 'Cours supprimé avec succès.');
    }
}
