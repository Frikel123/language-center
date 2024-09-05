<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Admin;
use App\Models\Professeur;
use App\Models\Etudiant;
use App\Models\Cours;
use App\Models\Groupe;

class DashboardController extends Controller
{
    public function index()
    {

        return view('admin.dashboard');
    }
}
