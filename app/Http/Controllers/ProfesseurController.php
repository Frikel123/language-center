<?php

namespace App\Http\Controllers;

use App\Models\Professeur;
use Illuminate\Http\Request;

class ProfesseurController extends Controller
{
    public function index()
    {
        $professeurs = Professeur::all();
        return view('professeurs.index', compact('professeurs'));
    }

    public function create()
    {
        return view('professeurs.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'cin' => 'required|string|unique:professeurs',
            'tel' => 'required|string',
            'email' => 'required|email|unique:professeurs',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
        ]);
    
        $data = $request->all();
    
        if ($request->hasFile('image')) {
            $data['image'] = $request->file('image')->store('images', 'public');
        }
    
        Professeur::create($data);
    
        return redirect()->route('professeurs.index')->with('success', 'Professeur created successfully.');
    }
    

    public function edit(Professeur $professeur)
    {
        return view('professeurs.edit', compact('professeur'));
    }

    public function update(Request $request, Professeur $professeur)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'cin' => 'required|string|unique:professeurs,cin,' . $professeur->id,
            'tel' => 'required|string',
            'email' => 'required|email|unique:professeurs,email,' . $professeur->id,
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
        ]);
    
        $data = $request->all();
    
        if ($request->hasFile('image')) {
            if ($professeur->image) {
                Storage::disk('public')->delete($professeur->image);
            }
            $data['image'] = $request->file('image')->store('images', 'public');
        }
    
        $professeur->update($data);
    
        return redirect()->route('professeurs.index')->with('success', 'Professeur updated successfully.');
    }
    

    public function destroy(Professeur $professeur)
    {
        $professeur->delete();
        return redirect()->route('professeurs.index')->with('success', 'Professeur deleted successfully.');
    }
}
