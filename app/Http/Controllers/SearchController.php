<?php

namespace App\Http\Controllers;

use App\Models\Admin;
use App\Models\Cours;
use App\Models\Etudiant;
use App\Models\Groupe;
use App\Models\Professeur;
use Illuminate\Http\Request;

class SearchController extends Controller
{
    public function __invoke(Request $request)
    {



        $category = $request->category;
        $searchValue = $request->search;

        $data = [];

        switch ($category) {
            case 'professeurs':
                $data = Professeur::where('name', 'like', '%' . $searchValue . '%')->get();
                break;
            case 'etudiants':
                $data = Etudiant::with('groupe')->where('name', 'like', '%' . $searchValue . '%')->get();
                break;
            case 'cours':
                $data = Cours::with('professeur')->where('title', 'like', '%' . $searchValue . '%')->get();
                break;
            case 'admins':
                $data = Admin::where('name', 'like', '%' . $searchValue . '%')->get();
                break;
            case 'groups':
                $data = Groupe::with('professeur')->where('name', 'like', '%' . $searchValue . '%')->get();
                break;
            default:
                return response()->json([
                    'message' => "Invalid category",
                    'data' => []
                ], 400);
        }

        return response()->json([
            'message' => "Search results for $category",
            'data' => $data
        ], 200);
    }
}
