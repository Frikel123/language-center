<?php

namespace App\Http\Controllers;

use App\Jobs\SendEtudiantMail;
use App\Mail\EtudiantMail;
use App\Models\Etudiant;
use App\Models\Professeur;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Storage;

class ProfesseurController extends Controller
{
    public function index()
    {
        $professeurs = Professeur::paginate(config('app.max_number_of_pagination'));
        return view('professeurs.index', compact('professeurs'));
    }

    public function create()
    {
        return view('professeurs.create');
    }

    public function store(Request $request)
    {
        // Validate incoming request
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'cin' => 'required|string|max:255|unique:professeurs',
            'tel' => 'required|string|max:255',
            'email' => 'required|email|max:255|unique:professeurs',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif,svg|max:2048',
        ]);

        if ($request->hasFile('image')) {
            $imagePath = $request->file('image')->store('images', 'public');
            $validated['image'] = $imagePath;
        } else {
            $validated['image'] = null;
        }

        Professeur::create($validated);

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
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'cin' => 'required|string|max:255|unique:professeurs,cin,' . $professeur->id,
            'tel' => 'required|string|max:255',
            'email' => 'required|email|max:255|unique:professeurs,email,' . $professeur->id,
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif,svg|max:2048',
        ]);

        if ($request->hasFile('image')) {
            if ($professeur->image) {
                Storage::disk('public')->delete($professeur->image);
            }
            $imagePath = $request->file('image')->store('images', 'public');
            $validated['image'] = $imagePath;
        }

        $professeur->update($validated);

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


    public function listEtudiants($group)
    {
        $etudiants = Etudiant::getEtudiantsByAGivenGroup($group);
        return response()->json($etudiants, 201);
    }


    public function sendMailToEtudiants(Request $request)
    {
        $validatedData = $request->validate([
            'subject' => 'required|string',
            'message' => 'required|string',
            'groupId' => 'required'
        ]);


        $etudiants = Etudiant::getEtudiantsByAGivenGroup($validatedData['groupId']);
        if (count($etudiants) <= 0) {
            return response()->json([
                "message" => "there is no etudiants on this group",
            ], 404);
        }

        foreach ($etudiants as $etudiant) {
            SendEtudiantMail::dispatch($validatedData['subject'], $validatedData['message'], $etudiant->email, $etudiant->name);
        }

        return response()->json([
            'message' => "emails are being sent",
        ], 201);
    }
}
