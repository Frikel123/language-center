<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index(){
        $table = 'dashboard'; // Définir la variable $table pour indiquer la section active
        return view('admin.dashboard', compact('table'));
    }

}
