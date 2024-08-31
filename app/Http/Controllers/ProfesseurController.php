<?php

namespace App\Http\Controllers;

use App\Models\Professeur;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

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
        $validatedData = $request->validate([
            'name' => 'required|string|max:255',
            'cin' => 'required|string|unique:professeurs',
            'tel' => 'required|string',
            'email' => 'required|email|unique:professeurs',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
        ]);

        if ($request->hasFile('image')) {
            $validatedData['image'] = $request->file('image')->store('images', 'public');
        }

        Professeur::create($validatedData);

        return redirect()->route('professeurs.index')->with('success', 'Professeur created successfully.');
    }


    public function edit(Professeur $professeur)
    {
        return view('professeurs.edit', compact('professeur'));
    }

    public function update(Request $request, Professeur $professeur)
    {
        $validatedData = $request->validate([
            'name' => 'required|string|max:255',
            'cin' => 'required|string|unique:professeurs,cin,' . $professeur->id,
            'tel' => 'required|string',
            'email' => 'required|email|unique:professeurs,email,' . $professeur->id,
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
        ]);


        if ($request->hasFile('image')) {
            if ($professeur->image) {
                Storage::disk('public')->delete($professeur->image);
            }

            $validatedData['image'] = $request->file('image')->store('images', 'public');
        }


        $professeur->update($validatedData);

        return redirect()->route('professeurs.index')->with('success', 'Professeur updated successfully.');
    }


    public function destroy(Professeur $professeur)
    {
        if ($professeur->image) {
            Storage::disk('public')->delete($professeur->image);
        }

        $professeur->delete();
        return redirect()->route('professeurs.index')->with('success', 'Professeur deleted successfully.');
    }
}
