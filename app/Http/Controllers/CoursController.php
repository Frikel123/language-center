<?php

namespace App\Http\Controllers;

use App\Models\Cours;
use App\Models\Professeur;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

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
        // Validate incoming request
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'nullable|string',
            'professeur_id' => 'required|exists:professeurs,id',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif,svg|max:2048',
        ]);

        // Handle file upload if there is an image
        // Handle file upload if there is an image
        if ($request->hasFile('image')) {
            $imagePath = $request->file('image')->store('images', 'public');
            $validated['image'] = $imagePath;
        } else {
            // Set to null if no image is uploaded
            $validated['image'] = null;
        }

        // Create a new Cours record
        Cours::create($validated);

        // Redirect back with a success message
        return redirect()->route('cours.index')->with('success', 'Cours created successfully.');
    }

    public function edit($id)
    {
       
        $cours = Cours::findOrFail($id);
        $professeurs = Professeur::all();
        return view('cours.edit', compact('cours', 'professeurs'));
    }

    public function update(Request $request, $id)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'nullable|string',
            'professeur_id' => 'required|exists:professeurs,id',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif,svg|max:2048',
        ]);

        $cours = Cours::findOrFail($id);

        if ($request->hasFile('image')) {
            if ($cours->image) {
                Storage::disk('public')->delete($cours->image);
            }
            $imagePath = $request->file('image')->store('images', 'public');
            $validated['image'] = $imagePath;
        }

        $cours->update($validated);

        return redirect()->route('cours.index')->with('success', 'Cours updated successfully.');
    }

    public function destroy($id)
    {
        $cours = Cours::findOrFail($id);

        // Delete the image file if it exists
        if ($cours->image) {
            Storage::disk('public')->delete($cours->image);
        }

        $cours->delete();

        return redirect()->route('cours.index')->with('success', 'Cours supprimé avec succès.');
    }
}
