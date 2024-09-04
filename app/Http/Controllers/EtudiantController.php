<?php

namespace App\Http\Controllers;

use App\Models\Groupe;
use App\Models\Etudiant;
use App\Models\Groupe;
use App\Models\Etudiant;
use Illuminate\Http\Request;

class EtudiantController extends Controller
{
    public function index()
    {

        $etudiants = Etudiant::with('groupe')->paginate(4);
        return view('etudiants.index', compact('etudiants'));

        $etudiants = Etudiant::with('groupe')->paginate(4);
        return view('etudiants.index', compact('etudiants'));
    }

    public function create()
    {
        $groups = Groupe::all();
        return view('etudiants.create',compact('groups'));
        $groups = Groupe::all();
        return view('etudiants.create',compact('groups'));
    }

    public function store(Request $request)
    {
        // Validate incoming request
        $validated = $request->validate([
            'name' => 'required',
            'date_naissance' => 'required|date',
            'cin' => 'required|unique:etudiants,cin',
            'email' => 'required|email|unique:etudiants,email',
            'date_ins' => 'required|date',
            'tel' => 'required',
            'groupe_id' => 'required|exists:groupes,id',
            
        ]);
    
      
    
        Etudiant::create($validated);
    
        return redirect()->route('etudiants.index')->with('success', 'Etudiant created successfully.');
    }


    public function show(Etudiant $etudiants)
    {
        return view('etudiants.show', compact('etudiants'));
    }

    public function edit(Etudiant $etudiant)
        // Validate incoming request
        $validated = $request->validate([
            'name' => 'required',
            'date_naissance' => 'required|date',
            'cin' => 'required|unique:etudiants,cin',
            'email' => 'required|email|unique:etudiants,email',
            'date_ins' => 'required|date',
            'tel' => 'required',
            'groupe_id' => 'required|exists:groupes,id',
            
        ]);
    
      
    
        Etudiant::create($validated);
    
        return redirect()->route('etudiants.index')->with('success', 'Etudiant created successfully.');
    }


    public function show(Etudiant $etudiants)
    {
        return view('etudiants.show', compact('etudiants'));
    }

    public function edit(Etudiant $etudiant)
    {
        
        $groups = Groupe::all();
        return view('etudiants.edit', compact('etudiant', 'groups'));
    }

    public function update(Request $request, Etudiant $etudiant)
        
        $groups = Groupe::all();
        return view('etudiants.edit', compact('etudiant', 'groups'));
    }

    public function update(Request $request, Etudiant $etudiant)
    {
        $validated = $request->validate([
            'name' => 'required',
            'date_naissance' => 'required|date',
            'cin' => 'required|unique:etudiants,cin,' . $etudiant->id,
            'email' => 'required|email|unique:etudiants,email,' . $etudiant->id,
            'date_ins' => 'required|date',
            'tel' => 'required',
            'groupe_id' => 'required|exists:groupes,id',
        ]);


        $etudiant->update($validated);

        return redirect()->route('etudiants.index')->with('success', 'Etudiant updated successfully.');
    }

   
    public function destroy(Etudiant $etudiant)  // Use singular
{
    $etudiant->delete();

    return redirect()->route('etudiants.index')->with('success', 'Etudiant deleted successfully.');
}

}