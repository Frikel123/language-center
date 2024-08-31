<?php

namespace App\Http\Controllers;

use App\Models\Professeur;
use Illuminate\Http\Request;

class HomeController extends Controller
{
    public function home()
    {
        $professeurs = Professeur::all();
        return view('welcome', compact('professeurs'));
    }
}
