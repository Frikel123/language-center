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
<<<<<<< HEAD
        // Validate incoming request
        $validated = $request->validate([
=======
        $validatedData = $request->validate([
>>>>>>> 8802dc7765726fe7f48e44b714f8e9d7959247e5
            'name' => 'required|string|max:255',
            'cin' => 'required|string|max:255|unique:professeurs',
            'tel' => 'required|string|max:255',
            'email' => 'required|email|max:255|unique:professeurs',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif,svg|max:2048',
        ]);
<<<<<<< HEAD
    
        // Handle file upload if there is an image
        if ($request->hasFile('image')) {
            $imagePath = $request->file('image')->store('images', 'public');
            $validated['image'] = $imagePath;
        } else {
            // Set to null if no image is uploaded
            $validated['image'] = null;
        }
    
        // Create a new Professeur record
        Professeur::create($validated);
    
        // Redirect back with a success message
=======

        if ($request->hasFile('image')) {
            $validatedData['image'] = $request->file('image')->store('images', 'public');
        }

        Professeur::create($validatedData);

>>>>>>> 8802dc7765726fe7f48e44b714f8e9d7959247e5
        return redirect()->route('professeurs.index')->with('success', 'Professeur created successfully.');
    }


    public function show(Professeur $professeur)
    {
        return view('professeurs.show', compact('professeur'));
    }

    public function edit(Professeur $professeur)
    {
        return view('professeurs.edit', compact('professeur'));
    }

    public function update(Request $request, Professeur $professeur)
    {
<<<<<<< HEAD
        $validated = $request->validate([
=======
        $validatedData = $request->validate([
>>>>>>> 8802dc7765726fe7f48e44b714f8e9d7959247e5
            'name' => 'required|string|max:255',
            'cin' => 'required|string|max:255|unique:professeurs,cin,' . $professeur->id,
            'tel' => 'required|string|max:255',
            'email' => 'required|email|max:255|unique:professeurs,email,' . $professeur->id,
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif,svg|max:2048',
        ]);

<<<<<<< HEAD
=======

>>>>>>> 8802dc7765726fe7f48e44b714f8e9d7959247e5
        if ($request->hasFile('image')) {
            if ($professeur->image) {
                Storage::disk('public')->delete($professeur->image);
            }
<<<<<<< HEAD
            $imagePath = $request->file('image')->store('images', 'public');
            $validated['image'] = $imagePath;
        }

        $professeur->update($validated);

        return redirect()->route('professeurs.index')->with('success', 'Professeur updated successfully.');
    }
=======

            $validatedData['image'] = $request->file('image')->store('images', 'public');
        }


        $professeur->update($validatedData);

        return redirect()->route('professeurs.index')->with('success', 'Professeur updated successfully.');
    }

>>>>>>> 8802dc7765726fe7f48e44b714f8e9d7959247e5

    public function destroy(Professeur $professeur)
    {
        if ($professeur->image) {
            Storage::disk('public')->delete($professeur->image);
        }

        $professeur->delete();

        return redirect()->route('professeurs.index')->with('success', 'Professeur deleted successfully.');
    }
}
